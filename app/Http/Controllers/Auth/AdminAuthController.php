<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmployeeForm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.auth.login', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'actionRoute' => route('admin.login.submit'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::guard('admin')->attempt([...$credentials, 'role' => 'admin', 'is_active' => true], $remember)) {
            return back()->withErrors([
                'email' => 'Invalid credentials or your account has been deactivated.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function dashboard(): View
    {
        $totalClients = User::where('role', 'client')->count();
        $totalEmployees = User::where('role', 'employee')->count();
        $submittedForms = EmployeeForm::query()
            ->where(function ($query) {
                $query->where('status', 'submitted')
                    ->orWhere('status', 'approved');
            })
            ->count();

        return view('admin.admin', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'user' => Auth::guard('admin')->user(),
            'metrics' => [
                'total_clients' => $totalClients,
                'total_employees' => $totalEmployees,
                'submitted_forms' => $submittedForms,
            ],
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
