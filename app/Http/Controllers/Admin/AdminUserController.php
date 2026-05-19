<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminCredentialsMail;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AdminUserController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        $admins = User::query()
            ->where('role', 'admin')
            ->latest()
            ->paginate(15);

        return view('admin.admins.index', [
            'roleKey'   => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Manage Admins',
            'user'      => auth('admin')->user(),
            'admins'    => $admins,
        ]);
    }

    public function create(): View
    {
        return view('admin.admins.create', [
            'roleKey'   => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Add Admin',
            'user'      => auth('admin')->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $plainPassword = $data['password'] ?? Str::random(14);

        $admin = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => $plainPassword,
            'role'      => 'admin',
            'is_active' => true,
        ]);

        $creator = auth('admin')->user();
        $statusMessage = 'Admin created and credentials email sent.';

        try {
            Mail::to($admin->email)->send(new AdminCredentialsMail(
                adminName:     $admin->name,
                adminEmail:    $admin->email,
                plainPassword: $plainPassword,
                loginUrl:      route('admin.login'),
                createdByName: $creator->name,
            ));
        } catch (Throwable $e) {
            report($e);
            $statusMessage = 'Admin created, but credentials email could not be sent. Please check mail settings.';
        }

        $this->auditLogger->log(
            $creator,
            'admin_created',
            'user',
            $admin->id,
            ['email' => $admin->email]
        );

        return redirect()
            ->route('admin.admins.index')
            ->with('status', $statusMessage);
    }

    public function edit(User $admin): View
    {
        $this->ensureAdminRole($admin);

        return view('admin.admins.edit', [
            'roleKey'   => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Edit Admin',
            'user'      => auth('admin')->user(),
            'admin'     => $admin,
        ]);
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        $this->ensureAdminRole($admin);

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isSelf = $admin->id === auth('admin')->id();

        $payload = [
            'name'      => $data['name'],
            'email'     => $data['email'],
            'is_active' => $isSelf ? $admin->is_active : (bool) ($data['is_active'] ?? $admin->is_active),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $admin->update($payload);

        $this->auditLogger->log(
            auth('admin')->user(),
            'admin_updated',
            'user',
            $admin->id,
            ['email' => $admin->email]
        );

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Admin account updated successfully.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        $this->ensureAdminRole($admin);

        $currentAdmin = auth('admin')->user();

        if ($admin->id === $currentAdmin->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $remainingAdmins = User::where('role', 'admin')->count();
        if ($remainingAdmins <= 1) {
            return back()->with('error', 'Cannot delete the last admin account.');
        }

        $adminId = $admin->id;
        $email   = $admin->email;
        $admin->delete();

        $this->auditLogger->log(
            $currentAdmin,
            'admin_deleted',
            'user',
            $adminId,
            ['email' => $email]
        );

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Admin account deleted.');
    }

    public function resendCredentials(User $admin): RedirectResponse
    {
        $this->ensureAdminRole($admin);

        $plainPassword = Str::random(14);
        $admin->update(['password' => $plainPassword]);

        $creator = auth('admin')->user();
        $statusMessage = 'New credentials generated and email sent.';

        try {
            Mail::to($admin->email)->send(new AdminCredentialsMail(
                adminName:     $admin->name,
                adminEmail:    $admin->email,
                plainPassword: $plainPassword,
                loginUrl:      route('admin.login'),
                createdByName: $creator->name,
            ));
        } catch (Throwable $e) {
            report($e);
            $statusMessage = 'Password reset, but email could not be sent. Please check mail settings.';
        }

        $this->auditLogger->log(
            $creator,
            'admin_credentials_resent',
            'user',
            $admin->id,
            ['email' => $admin->email]
        );

        return back()->with('status', $statusMessage);
    }

    private function ensureAdminRole(User $admin): void
    {
        abort_if($admin->role !== 'admin', 404);
    }
}
