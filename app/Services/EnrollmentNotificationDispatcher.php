<?php

namespace App\Services;

use App\Mail\OpenEnrollmentReminderMail;
use App\Mail\OpenEnrollmentWelcomeMail;
use App\Models\EnrollmentEmailSend;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

final class EnrollmentNotificationDispatcher
{
    public function dispatchWindowEmails(): array
    {
        $welcomeSent = 0;
        $remindersSent = 0;
        $today = Carbon::today();

        $clients = User::query()
            ->where('role', 'client')
            ->whereNotNull('enrollment_opens_on')
            ->whereNotNull('enrollment_closes_on')
            ->get();

        foreach ($clients as $client) {
            $window = ClientEnrollmentWindow::forClient($client);
            if (!$window->configured) {
                continue;
            }

            $periodKey = self::periodKey($client);

            if ($today->isSameDay($client->enrollment_opens_on)) {
                $welcomeSent += $this->sendWelcomeForClient($client, $periodKey, $window);
            }

            if ($window->phase === 'open' && !$today->isSameDay($client->enrollment_opens_on)) {
                $closes = $window->closesOn->copy()->startOfDay();
                $daysLeft = (int) $today->diffInDays($closes);
                $reminderDays = config('enrollment.reminder_days_before_close', [7, 3, 1, 0]);
                if (in_array($daysLeft, $reminderDays, true)) {
                    $remindersSent += $this->sendRemindersForClient($client, $periodKey, $window, $daysLeft);
                }
            }
        }

        return [
            'welcome_sent' => $welcomeSent,
            'reminders_sent' => $remindersSent,
        ];
    }

    public static function periodKey(User $client): string
    {
        return sprintf(
            '%d_%s_%s',
            $client->id,
            $client->enrollment_opens_on->format('Y-m-d'),
            $client->enrollment_closes_on->format('Y-m-d')
        );
    }

    private function sendWelcomeForClient(User $client, string $periodKey, ClientEnrollmentWindow $window): int
    {
        $sent = 0;
        $closesLabel = $window->closesOn?->format('M j, Y');
        $enrollmentUrl = URL::route('employee.enrollment.form');

        foreach ($this->pendingEmployees($client) as $employee) {
            $type = 'welcome_open';
            if ($this->alreadySent($employee->id, $periodKey, $type)) {
                continue;
            }

            try {
                Mail::to($employee->email)->send(new OpenEnrollmentWelcomeMail(
                    employeeName: $employee->name,
                    employerName: $client->name,
                    enrollmentUrl: $enrollmentUrl,
                    closesOnLabel: $closesLabel,
                ));
                $this->recordSend($employee->id, $client->id, $periodKey, $type);
                $sent++;
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $sent;
    }

    private function sendRemindersForClient(User $client, string $periodKey, ClientEnrollmentWindow $window, int $daysLeft): int
    {
        $sent = 0;
        $closesLabel = $window->closesOn?->format('M j, Y') ?? '';
        $enrollmentUrl = URL::route('employee.enrollment.form');
        $type = 'reminder_' . $daysLeft;

        foreach ($this->pendingEmployees($client) as $employee) {
            if ($this->alreadySent($employee->id, $periodKey, $type)) {
                continue;
            }

            try {
                Mail::to($employee->email)->send(new OpenEnrollmentReminderMail(
                    employeeName: $employee->name,
                    employerName: $client->name,
                    enrollmentUrl: $enrollmentUrl,
                    daysRemaining: $daysLeft,
                    closesOnLabel: $closesLabel,
                ));
                $this->recordSend($employee->id, $client->id, $periodKey, $type);
                $sent++;
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $sent;
    }

    /**
     * @return iterable<int, User>
     */
    private function pendingEmployees(User $client): iterable
    {
        return User::query()
            ->where('role', 'employee')
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereHas('employeeProfile', function ($q) use ($client): void {
                $q->where('client_user_id', $client->id);
            })
            ->with('employeeForm.enrollmentStatus')
            ->get()
            ->filter(fn (User $u) => $this->employeeNeedsEnrollment($u));
    }

    private function employeeNeedsEnrollment(User $employee): bool
    {
        $code = $employee->employeeForm?->enrollmentStatus?->code;

        return !$code || $code === 'not_started';
    }

    private function alreadySent(int $employeeId, string $periodKey, string $type): bool
    {
        return EnrollmentEmailSend::query()
            ->where('employee_user_id', $employeeId)
            ->where('period_key', $periodKey)
            ->where('notification_type', $type)
            ->exists();
    }

    private function recordSend(int $employeeId, int $clientId, string $periodKey, string $type): void
    {
        EnrollmentEmailSend::query()->create([
            'employee_user_id' => $employeeId,
            'client_user_id' => $clientId,
            'period_key' => $periodKey,
            'notification_type' => $type,
            'sent_at' => now(),
        ]);
    }
}
