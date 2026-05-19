<?php

namespace Tests\Unit\Services;

use App\Mail\OpenEnrollmentReminderMail;
use App\Mail\OpenEnrollmentWelcomeMail;
use App\Models\EmployeeForm;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\User;
use App\Services\EnrollmentNotificationDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnrollmentNotificationDispatcherTest extends TestCase
{
    use RefreshDatabase;

    private function seedStatuses(): void
    {
        EnrollmentStatus::query()->create([
            'code' => 'not_started',
            'label' => 'Not Started',
            'sort_order' => 0,
        ]);
        EnrollmentStatus::query()->create([
            'code' => 'submitted',
            'label' => 'Submitted',
            'sort_order' => 1,
        ]);
    }

    public function test_period_key_is_stable(): void
    {
        $this->seedStatuses();
        $client = User::factory()->create([
            'role' => 'client',
            'enrollment_opens_on' => '2026-06-01',
            'enrollment_closes_on' => '2026-06-15',
        ]);

        $key = EnrollmentNotificationDispatcher::periodKey($client);
        $this->assertSame($client->id . '_2026-06-01_2026-06-15', $key);
    }

    public function test_sends_welcome_on_first_day_of_window(): void
    {
        Mail::fake();
        $this->seedStatuses();
        Carbon::setTestNow(Carbon::parse('2026-05-01 10:00:00'));

        $client = User::factory()->create([
            'role' => 'client',
            'name' => 'Acme Co',
            'enrollment_opens_on' => '2026-05-01',
            'enrollment_closes_on' => '2026-05-20',
        ]);

        $employee = User::factory()->create([
            'role' => 'employee',
            'email' => 'emp@example.com',
            'is_active' => true,
        ]);

        EmployeeProfile::query()->create([
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
        ]);

        $notStarted = EnrollmentStatus::where('code', 'not_started')->first();
        EmployeeForm::query()->create([
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $notStarted->id,
            'status' => 'not_started',
        ]);

        $result = app(EnrollmentNotificationDispatcher::class)->dispatchWindowEmails();

        $this->assertSame(1, $result['welcome_sent']);
        $this->assertSame(0, $result['reminders_sent']);
        Mail::assertSent(OpenEnrollmentWelcomeMail::class);

        Carbon::setTestNow();
    }

    public function test_sends_reminder_when_days_match_config(): void
    {
        Mail::fake();
        $this->seedStatuses();
        Carbon::setTestNow(Carbon::parse('2026-05-13 10:00:00'));

        $client = User::factory()->create([
            'role' => 'client',
            'name' => 'Acme Co',
            'enrollment_opens_on' => '2026-05-01',
            'enrollment_closes_on' => '2026-05-20',
        ]);

        $employee = User::factory()->create([
            'role' => 'employee',
            'email' => 'emp@example.com',
            'is_active' => true,
        ]);

        EmployeeProfile::query()->create([
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
        ]);

        $notStarted = EnrollmentStatus::where('code', 'not_started')->first();
        EmployeeForm::query()->create([
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $notStarted->id,
            'status' => 'not_started',
        ]);

        $result = app(EnrollmentNotificationDispatcher::class)->dispatchWindowEmails();

        $this->assertSame(0, $result['welcome_sent']);
        $this->assertSame(1, $result['reminders_sent']);
        Mail::assertSent(OpenEnrollmentReminderMail::class, function (OpenEnrollmentReminderMail $mail) {
            return $mail->daysRemaining === 7;
        });

        Carbon::setTestNow();
    }

    public function test_skips_employees_who_already_submitted(): void
    {
        Mail::fake();
        $this->seedStatuses();
        Carbon::setTestNow(Carbon::parse('2026-05-01 10:00:00'));

        $client = User::factory()->create([
            'role' => 'client',
            'name' => 'Acme Co',
            'enrollment_opens_on' => '2026-05-01',
            'enrollment_closes_on' => '2026-05-20',
        ]);

        $employee = User::factory()->create([
            'role' => 'employee',
            'email' => 'emp@example.com',
            'is_active' => true,
        ]);

        EmployeeProfile::query()->create([
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
        ]);

        $submitted = EnrollmentStatus::where('code', 'submitted')->first();
        EmployeeForm::query()->create([
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $submitted->id,
            'status' => 'submitted',
        ]);

        $result = app(EnrollmentNotificationDispatcher::class)->dispatchWindowEmails();

        $this->assertSame(0, $result['welcome_sent']);
        Mail::assertNothingSent();

        Carbon::setTestNow();
    }
}
