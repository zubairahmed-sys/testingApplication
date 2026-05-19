<?php

namespace App\Http\Controllers\Admin;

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
        $search = trim((string) $request->string('search'));
        $clientId = $request->input('client_id');
        $formStatus = (string) $request->input('form_status', '');
        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $employees = User::query()
            ->where('role', 'employee')
            ->with(['employeeProfile.client:id,name,email', 'employeeForm.enrollmentStatus'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when(!empty($clientId), function ($query) use ($clientId) {
                if ($clientId === 'unassigned') {
                    $query->where(function ($scope) {
                        $scope->whereDoesntHave('employeeProfile')
                            ->orWhereHas('employeeProfile', function ($subQuery) {
                                $subQuery->whereNull('client_user_id');
                            });
                    });

                    return;
                }

                $query->whereHas('employeeProfile', function ($subQuery) use ($clientId) {
                    $subQuery->where('client_user_id', $clientId);
                });
            })
            ->when($formStatus !== '', function ($query) use ($formStatus) {
                if ($formStatus === 'not_started') {
                    $query->where(function ($scope) {
                        $scope->whereDoesntHave('employeeForm')
                            ->orWhereHas('employeeForm', function ($subQuery) {
                                $subQuery->where('status', 'not_started');
                            });
                    });

                    return;
                }

                $query->whereHas('employeeForm', function ($subQuery) use ($formStatus) {
                    $subQuery->whereHas('enrollmentStatus', function ($statusQuery) use ($formStatus) {
                        $statusQuery->where('code', $formStatus);
                    });
                });
            })
            ->latest()
            ->paginate(10);

        $employees->appends($request->query());

        $clients = User::query()
            ->where('role', 'client')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Manage Employees',
            'user' => auth('admin')->user(),
            'employees' => $employees,
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'client_id' => $clientId,
                'form_status' => $formStatus,
            ],
            'statuses' => $statuses,
        ]);
    }

    public function create(): View
    {
        $clients = User::query()
            ->where('role', 'client')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.create', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Create Employee',
            'user' => auth('admin')->user(),
            'clients' => $clients,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'client_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if (!empty($data['client_user_id'])) {
            $isClient = User::query()
                ->where('id', $data['client_user_id'])
                ->where('role', 'client')
                ->exists();
            if (!$isClient) {
                return back()->withErrors([
                    'client_user_id' => 'Selected account is not a client.',
                ])->withInput();
            }
        }

        $plainPassword = $data['password'] ?? Str::random(12);
        $employee = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $plainPassword,
            'role' => 'employee',
            'is_active' => true,
        ]);

        EmployeeProfile::updateOrCreate(
            ['employee_user_id' => $employee->id],
            ['client_user_id' => $data['client_user_id'] ?? null]
        );

        $defaultStatus = EnrollmentStatus::query()
            ->where('code', 'not_started')
            ->first();
        EmployeeForm::create([
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $defaultStatus?->id,
            'status' => $defaultStatus?->code ?? 'not_started',
        ]);

        $statusMessage = 'Employee created successfully and credentials email sent.';
        try {
            Mail::to($employee->email)->send(
                new EmployeeCredentialsMail(
                    employeeName: $employee->name,
                    employeeEmail: $employee->email,
                    plainPassword: $plainPassword,
                    loginUrl: route('employee.login')
                )
            );
        } catch (Throwable $exception) {
            report($exception);
            $statusMessage = 'Employee created, but credentials email could not be sent.';
        }

        $this->auditLogger->log(
            auth('admin')->user(),
            'admin_employee_created',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('admin.employees.index')
            ->with('status', $statusMessage);
    }

    public function edit(User $employee): View
    {
        abort_if($employee->role !== 'employee', 404);
        $employee->load('employeeProfile');

        $clients = User::query()
            ->where('role', 'client')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.edit', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Edit Employee',
            'user' => auth('admin')->user(),
            'employee' => $employee,
            'clients' => $clients,
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        abort_if($employee->role !== 'employee', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $employee->id],
            'password' => ['nullable', 'string', 'min:8'],
            'client_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if (!empty($data['client_user_id'])) {
            $isClient = User::query()
                ->where('id', $data['client_user_id'])
                ->where('role', 'client')
                ->exists();
            if (!$isClient) {
                return back()->withErrors([
                    'client_user_id' => 'Selected account is not a client.',
                ])->withInput();
            }
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }
        $employee->update($payload);

        $employee->employeeProfile()->updateOrCreate(
            ['employee_user_id' => $employee->id],
            ['client_user_id' => $data['client_user_id'] ?? null]
        );

        $this->auditLogger->log(
            auth('admin')->user(),
            'admin_employee_updated',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('admin.employees.index')
            ->with('status', 'Employee updated successfully.');
    }

    public function toggleActive(User $employee): RedirectResponse
    {
        abort_if($employee->role !== 'employee', 404);

        $employee->update([
            'is_active' => !$employee->is_active,
        ]);

        $this->auditLogger->log(
            auth('admin')->user(),
            $employee->is_active ? 'admin_employee_activated' : 'admin_employee_deactivated',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('admin.employees.index')
            ->with('status', $employee->is_active ? 'Employee activated.' : 'Employee deactivated.');
    }

    public function resendInvite(User $employee): RedirectResponse
    {
        abort_if($employee->role !== 'employee', 404);

        $temporaryPassword = Str::random(12);
        $employee->update(['password' => $temporaryPassword]);

        $statusMessage = 'Employee credentials email sent.';
        try {
            Mail::to($employee->email)->send(
                new EmployeeCredentialsMail(
                    employeeName: $employee->name,
                    employeeEmail: $employee->email,
                    plainPassword: $temporaryPassword,
                    loginUrl: route('employee.login')
                )
            );
        } catch (Throwable $exception) {
            report($exception);
            $statusMessage = 'Unable to send employee credentials email. Please check mail settings.';
        }

        $this->auditLogger->log(
            auth('admin')->user(),
            'admin_employee_invite_resent',
            'user',
            $employee->id,
            ['employee_email' => $employee->email]
        );

        return redirect()
            ->route('admin.employees.index')
            ->with('status', $statusMessage);
    }

    public function show(User $employee): View
    {
        abort_if($employee->role !== 'employee', 404);

        $employee->load([
            'employeeProfile.client:id,name,email',
            'employeeForm.enrollmentStatus',
            'employeeEnrollment.status',
            'employeeEnrollment.elections.plan.benefitCategory',
            'employeeEnrollment.elections.coverageTier',
            'employeeEnrollment.elections.status',
            'dependents',
            'beneficiaries',
        ]);

        return view('admin.employees.show', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Employee Profile',
            'user' => auth('admin')->user(),
            'employee' => $employee,
        ]);
    }
}
