<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\EmployeeCredentialsMail;
use App\Models\EmployeeForm;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class EmployeeController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(Request $request): View
    {
        /** @var User $client */
        $client = auth('client')->user();
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $employees = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function ($query) use ($client) {
                $query->where('client_user_id', $client->id);
            })
            ->with(['employeeProfile', 'employeeForm.enrollmentStatus'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->whereHas('employeeForm', function ($subQuery) use ($status) {
                    $subQuery->where('status', $status);
                });
            })
            ->orderByDesc('id')
            ->paginate(10);
        $employees->appends($request->query());

        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'code', 'label', 'badge_class']);

        return view('client.employees.index', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Manage Employees',
            'user' => $client,
            'employees' => $employees,
            'statuses' => $statuses,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        /** @var User $client */
        $client = auth('client')->user();

        return view('client.employees.create', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Add Employee',
            'user' => $client,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $client */
        $client = auth('client')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $plainPassword = $data['password'] ?? Str::random(12);

        $employee = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $plainPassword,
            'role' => 'employee',
            'is_active' => true,
        ]);

        EmployeeProfile::create([
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
        ]);

        $defaultStatus = EnrollmentStatus::query()
            ->where('code', 'not_started')
            ->first();

        EmployeeForm::create([
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $defaultStatus?->id,
            'status' => $defaultStatus?->code ?? 'not_started',
        ]);

        $statusMessage = 'Employee created successfully and credentials email sent.';
        $inviteSent = $this->sendCredentialsEmail($employee, $plainPassword);
        if (!$inviteSent) {
            $statusMessage = 'Employee created, but invite email could not be sent.';
        }

        $this->auditLogger->log(
            $client,
            'client_employee_created',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('client.employees.index')
            ->with('status', $statusMessage);
    }

    public function edit(User $employee): View
    {
        /** @var User $client */
        $client = auth('client')->user();
        $this->ensureClientEmployee($employee, $client);
        $employee->load('employeeProfile');

        return view('client.employees.edit', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Edit Employee',
            'user' => $client,
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        /** @var User $client */
        $client = auth('client')->user();
        $this->ensureClientEmployee($employee, $client);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $employee->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $employee->update($payload);

        $this->auditLogger->log(
            $client,
            'client_employee_updated',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('client.employees.index')
            ->with('status', 'Employee updated successfully.');
    }

    public function toggleActive(User $employee): RedirectResponse
    {
        /** @var User $client */
        $client = auth('client')->user();
        $this->ensureClientEmployee($employee, $client);

        $employee->update([
            'is_active' => !$employee->is_active,
        ]);

        $this->auditLogger->log(
            $client,
            $employee->is_active ? 'client_employee_activated' : 'client_employee_deactivated',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('client.employees.index')
            ->with('status', $employee->is_active ? 'Employee activated.' : 'Employee deactivated.');
    }

    public function resendInvite(User $employee): RedirectResponse
    {
        /** @var User $client */
        $client = auth('client')->user();
        $this->ensureClientEmployee($employee, $client);

        $temporaryPassword = Str::random(12);
        $employee->update(['password' => $temporaryPassword]);

        $statusMessage = 'Employee invite email sent.';
        $inviteSent = $this->sendCredentialsEmail($employee, $temporaryPassword);
        if (!$inviteSent) {
            $statusMessage = 'Unable to send invite email. Please check mail settings.';
        }

        $this->auditLogger->log(
            $client,
            'client_employee_invite_resent',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('client.employees.index')
            ->with('status', $statusMessage);
    }

    private function ensureClientEmployee(User $employee, User $client): void
    {
        abort_if($employee->role !== 'employee', 404);

        $isOwnedByClient = EmployeeProfile::query()
            ->where('employee_user_id', $employee->id)
            ->where('client_user_id', $client->id)
            ->exists();

        abort_if(!$isOwnedByClient, 404);
    }

    private function sendCredentialsEmail(User $employee, string $plainPassword): bool
    {
        try {
            Mail::to($employee->email)->send(
                new EmployeeCredentialsMail(
                    employeeName: $employee->name,
                    employeeEmail: $employee->email,
                    plainPassword: $plainPassword,
                    loginUrl: route('employee.login')
                )
            );

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
