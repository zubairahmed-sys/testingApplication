<?php

namespace App\Services;

use App\Mail\LoginOtpMail;
use App\Models\LoginLog;
use App\Models\LoginOtpChallenge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OtpAuthFlow
{
    private const OTP_EXPIRES_MINUTES = 10;
    private const OTP_MAX_ATTEMPTS = 5;
    private const RESEND_COOLDOWN_SECONDS = 30;

    public function start(
        Request $request,
        string $guard,
        string $role,
        string $email,
        string $password,
        bool $remember
    ): array {
        $user = User::query()
            ->where('email', $email)
            ->where('role', $role)
            ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            $this->log($request, $guard, $role, null, $email, 'password_failed', 'Invalid credentials');

            return ['ok' => false, 'message' => 'Invalid credentials.'];
        }

        if (!$user->is_active) {
            $this->log($request, $guard, $role, $user, $user->email, 'password_failed', 'Inactive account');

            return ['ok' => false, 'message' => 'Account is deactivated. Contact administrator.'];
        }

        return $this->issueChallenge($request, $guard, $role, $user, $remember);
    }

    public function verify(Request $request, string $guard, string $role, string $otpCode): array
    {
        $challenge = $this->currentChallenge($request, $guard);
        if (!$challenge) {
            $this->log($request, $guard, $role, null, null, 'otp_missing', 'Missing OTP challenge');

            return ['ok' => false, 'message' => 'OTP session expired. Please login again.'];
        }

        $user = $challenge->user;
        if (!$user || $user->role !== $role) {
            $this->clearSession($request, $guard);

            return ['ok' => false, 'message' => 'Invalid OTP context. Please login again.'];
        }

        if ($challenge->consumed_at || $challenge->expires_at->isPast()) {
            $this->clearSession($request, $guard);
            $this->log($request, $guard, $role, $user, $user->email, 'otp_expired', 'OTP expired/consumed');

            return ['ok' => false, 'message' => 'OTP expired. Please login again.'];
        }

        if ($challenge->attempts >= self::OTP_MAX_ATTEMPTS) {
            $this->clearSession($request, $guard);
            $this->log($request, $guard, $role, $user, $user->email, 'otp_failed', 'OTP max attempts reached');

            return ['ok' => false, 'message' => 'Too many OTP attempts. Please login again.'];
        }

        if (!Hash::check($otpCode, $challenge->otp_hash)) {
            $challenge->increment('attempts');
            $this->log($request, $guard, $role, $user, $user->email, 'otp_failed', 'Invalid OTP code');

            return ['ok' => false, 'message' => 'Invalid OTP code.'];
        }

        $challenge->update([
            'consumed_at' => now(),
        ]);

        $remember = (bool) $request->session()->get($this->rememberSessionKey($guard), false);

        Auth::guard($guard)->loginUsingId($user->id, $remember);
        $request->session()->regenerate();
        $this->clearSession($request, $guard);

        $this->log($request, $guard, $role, $user, $user->email, 'login_success');

        return ['ok' => true];
    }

    public function resend(Request $request, string $guard, string $role): array
    {
        $challenge = $this->currentChallenge($request, $guard);
        if (!$challenge || !$challenge->user || $challenge->user->role !== $role) {
            $this->clearSession($request, $guard);

            return ['ok' => false, 'message' => 'OTP session expired. Please login again.'];
        }

        $remainingSeconds = $this->remainingSecondsFromChallenge($challenge);

        if ($remainingSeconds > 0) {
            $this->log(
                $request,
                $guard,
                $role,
                $challenge->user,
                $challenge->user->email,
                'otp_resend_blocked',
                'Resend cooldown'
            );

            return [
                'ok' => false,
                'message' => 'Please wait ' . $remainingSeconds . 's before requesting a new OTP.',
                'remaining' => $remainingSeconds,
            ];
        }

        $remember = (bool) $request->session()->get($this->rememberSessionKey($guard), false);

        $result = $this->issueChallenge($request, $guard, $role, $challenge->user, $remember);
        $result['remaining'] = self::RESEND_COOLDOWN_SECONDS;

        return $result;
    }

    public function hasActiveChallenge(Request $request, string $guard): bool
    {
        $challenge = $this->currentChallenge($request, $guard);

        return $challenge !== null && !$challenge->consumed_at && !$challenge->expires_at->isPast();
    }

    public function getResendCooldownRemaining(Request $request, string $guard): int
    {
        $challenge = $this->currentChallenge($request, $guard);
        if (!$challenge) {
            return 0;
        }

        return $this->remainingSecondsFromChallenge($challenge);
    }

    public function getResendCooldownSeconds(): int
    {
        return self::RESEND_COOLDOWN_SECONDS;
    }

    public function clearSession(Request $request, string $guard): void
    {
        $request->session()->forget($this->challengeSessionKey($guard));
        $request->session()->forget($this->rememberSessionKey($guard));
    }

    private function issueChallenge(Request $request, string $guard, string $role, User $user, bool $remember): array
    {
        LoginOtpChallenge::query()
            ->where('user_id', $user->id)
            ->where('guard', $guard)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $challenge = LoginOtpChallenge::create([
            'user_id' => $user->id,
            'guard' => $guard,
            'channel' => 'email',
            'otp_hash' => Hash::make($otpCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES),
        ]);

        $request->session()->put($this->challengeSessionKey($guard), $challenge->id);
        $request->session()->put($this->rememberSessionKey($guard), $remember);

        try {
            Mail::to($user->email)->send(new LoginOtpMail(
                recipientName: $user->name,
                otpCode: $otpCode,
                expiresInMinutes: self::OTP_EXPIRES_MINUTES,
                roleLabel: ucfirst($role),
            ));
        } catch (Throwable $exception) {
            report($exception);
            $this->log($request, $guard, $role, $user, $user->email, 'otp_send_failed', 'OTP email send failure');

            return ['ok' => false, 'message' => 'Unable to send OTP email. Please try again.'];
        }

        $this->log($request, $guard, $role, $user, $user->email, 'otp_sent');

        return ['ok' => true];
    }

    private function currentChallenge(Request $request, string $guard): ?LoginOtpChallenge
    {
        $id = $request->session()->get($this->challengeSessionKey($guard));
        if (!$id) {
            return null;
        }

        return LoginOtpChallenge::query()
            ->with('user')
            ->where('id', $id)
            ->where('guard', $guard)
            ->first();
    }

    private function challengeSessionKey(string $guard): string
    {
        return 'otp_challenge_id_' . $guard;
    }

    private function rememberSessionKey(string $guard): string
    {
        return 'otp_remember_' . $guard;
    }

    private function log(
        Request $request,
        string $guard,
        string $role,
        ?User $user,
        ?string $email,
        string $status,
        ?string $reason = null
    ): void {
        LoginLog::create([
            'user_id' => $user?->id,
            'email' => $email ?? $user?->email,
            'role' => $role,
            'guard' => $guard,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => $status,
            'failure_reason' => $reason,
            'attempted_at' => now(),
        ]);
    }

    private function remainingSecondsFromChallenge(LoginOtpChallenge $challenge): int
    {
        $remaining = now()->diffInSeconds($challenge->created_at->addSeconds(self::RESEND_COOLDOWN_SECONDS), false);

        return max(0, $remaining);
    }
}
