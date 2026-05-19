<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ClientCredentialsMail;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ClientController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        $clients = User::query()
            ->where('role', 'client')
            ->latest()
            ->paginate(10);

        return view('admin.clients.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Manage Clients',
            'user' => auth('admin')->user(),
            'clients' => $clients,
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.create', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Create Client',
            'user' => auth('admin')->user(),
        ]);
    }

    public function show(User $client): View
    {
        $this->ensureClientRole($client);

        $client->load([
            'assignedPlans' => function ($query) {
                $query->with('benefitCategory')->orderBy('name');
            },
        ]);

        $employees = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function ($query) use ($client) {
                $query->where('client_user_id', $client->id);
            })
            ->with(['employeeForm.enrollmentStatus'])
            ->orderBy('name')
            ->get();

        return view('admin.clients.show', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Client Details',
            'user' => auth('admin')->user(),
            'client' => $client,
            'employees' => $employees,
            'activeAssignedPlans' => $client->assignedPlans->where('pivot.is_active', true),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'enrollment_opens_on' => ['nullable', 'date'],
            'enrollment_closes_on' => ['nullable', 'date'],
            'coverage_effective_date' => ['nullable', 'date'],
        ]);

        $this->validateEnrollmentWindowPair($data);

        $plainPassword = $data['password'] ?? Str::random(12);

        $client = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => 'client',
            'password' => $plainPassword,
            'enrollment_opens_on' => $data['enrollment_opens_on'] ?? null,
            'enrollment_closes_on' => $data['enrollment_closes_on'] ?? null,
            'coverage_effective_date' => $data['coverage_effective_date'] ?? null,
        ]);

        $statusMessage = 'Client created successfully and credentials email sent.';

        try {
            Mail::to($client->email)->send(
                new ClientCredentialsMail(
                    clientName: $client->name,
                    clientEmail: $client->email,
                    plainPassword: $plainPassword,
                    loginUrl: route('client.login'),
                )
            );
        } catch (Throwable $exception) {
            report($exception);
            $statusMessage = 'Client created, but credentials email could not be sent. Please verify mail settings.';
        }

        $this->auditLogger->log(
            auth('admin')->user(),
            'client_created',
            'user',
            $client->id,
            ['email' => $client->email]
        );

        return redirect()
            ->route('admin.clients.index')
            ->with('status', $statusMessage);
    }

    public function edit(User $client): View
    {
        $this->ensureClientRole($client);

        return view('admin.clients.edit', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Edit Client',
            'user' => auth('admin')->user(),
            'client' => $client,
        ]);
    }

    public function update(Request $request, User $client): RedirectResponse
    {
        $this->ensureClientRole($client);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $client->id],
            'password' => ['nullable', 'string', 'min:8'],
            'enrollment_opens_on' => ['nullable', 'date'],
            'enrollment_closes_on' => ['nullable', 'date'],
            'coverage_effective_date' => ['nullable', 'date'],
        ]);

        $this->validateEnrollmentWindowPair($data);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'enrollment_opens_on' => $data['enrollment_opens_on'] ?? null,
            'enrollment_closes_on' => $data['enrollment_closes_on'] ?? null,
            'coverage_effective_date' => $data['coverage_effective_date'] ?? null,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $client->update($payload);

        $this->auditLogger->log(
            auth('admin')->user(),
            'client_updated',
            'user',
            $client->id,
            ['email' => $client->email]
        );

        return redirect()
            ->route('admin.clients.index')
            ->with('status', 'Client updated successfully.');
    }

    public function destroy(User $client): RedirectResponse
    {
        $this->ensureClientRole($client);
        $clientId = $client->id;
        $email = $client->email;

        $client->delete();

        $this->auditLogger->log(
            auth('admin')->user(),
            'client_deleted',
            'user',
            $clientId,
            ['email' => $email]
        );

        return redirect()
            ->route('admin.clients.index')
            ->with('status', 'Client deleted successfully.');
    }

    private function ensureClientRole(User $client): void
    {
        abort_if($client->role !== 'client', 404);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateEnrollmentWindowPair(array $data): void
    {
        $opens = $data['enrollment_opens_on'] ?? null;
        $closes = $data['enrollment_closes_on'] ?? null;
        if (($opens && !$closes) || (!$opens && $closes)) {
            throw ValidationException::withMessages([
                'enrollment_opens_on' => 'Provide both the open enrollment start and end dates, or leave both empty.',
            ]);
        }
        if ($opens && $closes && strtotime((string) $closes) < strtotime((string) $opens)) {
            throw ValidationException::withMessages([
                'enrollment_closes_on' => 'The enrollment end date must be on or after the start date.',
            ]);
        }
    }
}
