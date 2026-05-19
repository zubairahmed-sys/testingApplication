<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ClientPasswordResetMail;
use App\Models\User;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ClientPasswordResetController extends Controller
{
    public function showLinkRequestForm(): View
    {
        return view('client.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $client = User::query()
            ->where('role', 'client')
            ->where('email', $data['email'])
            ->first();

        if ($client) {
            /** @var PasswordBroker $passwordBroker */
            $passwordBroker = Password::broker('users');
            $token = $passwordBroker->createToken($client);

            try {
                Mail::to($client->email)->send(new ClientPasswordResetMail(
                    clientName: $client->name,
                    resetUrl: route('client.password.reset', [
                        'token' => $token,
                        'email' => $client->email,
                    ]),
                ));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return back()->with('status', 'If the email exists, a reset link has been sent.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('client.auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'link_email' => ['required', 'email', 'same:email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $client = User::query()
            ->where('role', 'client')
            ->where('email', $data['email'])
            ->first();

        if (!$client) {
            return back()->withErrors([
                'email' => 'Invalid reset credentials.',
            ]);
        }

        $status = Password::broker('users')->reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password'],
                'token' => $data['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors([
                'email' => $this->friendlyResetError($status),
            ]);
        }

        return redirect()
            ->route('client.login')
            ->with('status', 'Password reset successfully. Please login.');
    }

    private function friendlyResetError(string $status): string
    {
        return match ($status) {
            Password::INVALID_TOKEN => 'This reset link is invalid or expired. Please request a new link.',
            Password::INVALID_USER => 'No client account was found for this reset link.',
            Password::RESET_THROTTLED => 'Please wait before requesting another password reset attempt.',
            default => 'Unable to reset password right now. Please request a new reset link and try again.',
        };
    }
}
