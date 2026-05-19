<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ClientEnrollmentWindow;
use App\Services\OtpAuthFlow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeAuthController extends Controller
{
    public function __construct(private readonly OtpAuthFlow $otpAuthFlow)
    {
    }

    public function showLoginForm(): View
    {
        return view('employee.auth.login', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'actionRoute' => route('employee.login.submit'),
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
            guard: 'employee',
            role: 'employee',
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
            ->route('employee.otp.form')
            ->with('status', 'OTP has been sent to your email.');
    }

    public function showOtpForm(Request $request): RedirectResponse|View
    {
        if (!$this->otpAuthFlow->hasActiveChallenge($request, 'employee')) {
            return redirect()->route('employee.login')
                ->withErrors(['email' => 'OTP session expired. Please login again.']);
        }

        return view('employee.auth.otp', [
            'roleLabel' => 'Employee',
            'verifyRoute' => route('employee.otp.verify'),
            'resendRoute' => route('employee.otp.resend'),
            'cooldownSeconds' => $this->otpAuthFlow->getResendCooldownSeconds(),
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ]);

        $result = $this->otpAuthFlow->verify($request, 'employee', 'employee', $data['otp_code']);

        if (!$result['ok']) {
            return back()->withErrors([
                'otp_code' => $result['message'],
            ]);
        }

        return redirect()->route('employee.dashboard');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $result = $this->otpAuthFlow->resend($request, 'employee', 'employee');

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
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load([
            'employeeProfile',
            'employeeForm.enrollmentStatus',
            'employeeEnrollment.elections.status',
            'employeeProfile.client.assignedPlans',
        ]);

        $profileScore = 0;
        $profileChecks = [
            !empty($employee->name),
            !empty($employee->email),
            !empty($employee->employeeProfile?->phone),
            !empty($employee->city),
            !empty($employee->state),
            !empty($employee->zip),
            !empty($employee->gender),
        ];
        foreach ($profileChecks as $isComplete) {
            if ($isComplete) {
                $profileScore++;
            }
        }

        $profilePercent = (int) round(($profileScore / count($profileChecks)) * 100);
        $profileStatus = $profilePercent === 100 ? 'Complete' : 'In Progress';
        $profileHint = $profilePercent === 100
            ? 'Your profile is complete.'
            : 'Complete missing details to reach 100%.';

        $statusLabel = $employee->employeeForm?->enrollmentStatus?->label
            ?? 'Not Started';

        $statusCode = $employee->employeeForm?->status ?? 'not_started';
        $enrollmentHint = in_array($statusCode, ['submitted', 'approved'], true)
            ? 'Your latest submission has been recorded.'
            : 'Submission is mandatory.';

        $assignedPlanCount = $employee->employeeProfile?->client?->assignedPlans
            ?->where('is_active', true)
            ->count() ?? 0;
        $electedPlanCount = $employee->employeeEnrollment?->elections
            ?->filter(function ($election) {
                return $election->status?->code !== 'declined';
            })
            ->count() ?? 0;

        $enrollmentWindow = ClientEnrollmentWindow::forClient($employee->employeeProfile?->client);

        return view('employee.employee', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'user' => $employee,
            'enrollmentWindow' => $enrollmentWindow,
            'metrics' => [
                'profile_status' => $profileStatus . ' (' . $profilePercent . '%)',
                'profile_hint' => $profileHint,
                'enrollment_status' => $statusLabel,
                'enrollment_hint' => $enrollmentHint,
                'plan_elections' => $electedPlanCount . '/' . $assignedPlanCount,
                'plan_hint' => 'Selected plans out of assigned active plans.',
            ],
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('employee')->logout();
        $this->otpAuthFlow->clearSession($request, 'employee');

        return redirect()->route('employee.login');
    }
}
