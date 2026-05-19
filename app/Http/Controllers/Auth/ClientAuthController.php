<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpAuthFlow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClientAuthController extends Controller
{
    public function __construct(private readonly OtpAuthFlow $otpAuthFlow)
    {
    }

    public function showLoginForm(): View
    {
        return view('client.auth.login', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'actionRoute' => route('client.login.submit'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        $result = $this->otpAuthFlow->start(
            request: $request,
            guard: 'client',
            role: 'client',
            email: $credentials['email'],
            password: $credentials['password'],
            remember: $remember,
        );

        if (!$result['ok']) {
            return back()->withErrors([
                'email' => $result['message'],
            ])->onlyInput('email');
        }

        return redirect()
            ->route('client.otp.form')
            ->with('status', 'OTP has been sent to your email.');
    }

    public function showOtpForm(Request $request): RedirectResponse|View
    {
        if (!$this->otpAuthFlow->hasActiveChallenge($request, 'client')) {
            return redirect()->route('client.login')
                ->withErrors(['email' => 'OTP session expired. Please login again.']);
        }

        return view('client.auth.otp', [
            'roleLabel' => 'Client',
            'verifyRoute' => route('client.otp.verify'),
            'resendRoute' => route('client.otp.resend'),
            'cooldownSeconds' => $this->otpAuthFlow->getResendCooldownSeconds(),
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ]);

        $result = $this->otpAuthFlow->verify($request, 'client', 'client', $data['otp_code']);

        if (!$result['ok']) {
            return back()->withErrors([
                'otp_code' => $result['message'],
            ]);
        }

        return redirect()->route('client.dashboard');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $result = $this->otpAuthFlow->resend($request, 'client', 'client');

        if (!$result['ok']) {
            return back()->withErrors([
                'otp_code' => $result['message'],
            ])->with('otp_cooldown_remaining', $result['remaining'] ?? 0);
        }

        return back()
            ->with('status', 'A new OTP has been sent to your email.')
            ->with('otp_cooldown_remaining', $result['remaining'] ?? $this->otpAuthFlow->getResendCooldownSeconds());
    }

    public function dashboard(): View
    {
        /** @var User $client */
        $client = Auth::guard('client')->user();

        $employeeCount = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function ($query) use ($client) {
                $query->where('client_user_id', $client->id);
            })
            ->count();

        $assignedPlanCount = $client->assignedPlans()
            ->wherePivot('is_active', true)
            ->count();

        $submittedFormsCount = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function ($query) use ($client) {
                $query->where('client_user_id', $client->id);
            })
            ->whereHas('employeeForm', function ($query) {
                $query->whereIn('status', ['submitted', 'approved']);
            })
            ->count();

        $submissionRate = $employeeCount > 0
            ? round(($submittedFormsCount / $employeeCount) * 100)
            : 0;

        $recentEmployees = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function ($query) use ($client) {
                $query->where('client_user_id', $client->id);
            })
            ->with(['employeeForm.enrollmentStatus'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('client.client', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'user' => $client,
            'metrics' => [
                'employee_count' => $employeeCount,
                'assigned_plan_count' => $assignedPlanCount,
                'submission_rate' => $submissionRate,
            ],
            'recentEmployees' => $recentEmployees,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('client')->logout();
        $this->otpAuthFlow->clearSession($request, 'client');

        return redirect()->route('client.login');
    }
}
