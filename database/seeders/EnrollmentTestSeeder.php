<?php

namespace Database\Seeders;

use App\Models\EmployeeForm;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Seed test employees with real email addresses and set the enrollment
 * window on Client One so that enrollment emails fire today.
 *
 * Usage:
 *   php artisan db:seed --class=EnrollmentTestSeeder
 *
 * After seeding, run:
 *   php artisan enrollment:send-window-emails
 * and the welcome email will be sent to every employee address below.
 */
class EnrollmentTestSeeder extends Seeder
{
    /**
     * Employees to create / update.
     * Replace with real addresses you can check.
     */
    private array $testEmployees = [
        ['name' => 'Alice Johnson',  'email' => 'alice@yopmail.com'],
        ['name' => 'Bob Martinez',   'email' => 'bob@yopmail.com'],
        ['name' => 'Carol Williams', 'email' => 'carol@yopmail.com'],
    ];

    public function run(): void
    {
        $today = Carbon::today();

        // ── Client ────────────────────────────────────────────────────────
        // Open enrollment starts today, closes in 14 days.
        $client = User::updateOrCreate(
            ['email' => 'client-acme@yopmail.com'],
            [
                'role'                  => 'client',
                'name'                  => 'Acme Benefits Co.',
                'password'              => Hash::make('12345678'),
                'is_active'             => true,
                'enrollment_opens_on'   => $today->toDateString(),
                'enrollment_closes_on'  => $today->copy()->addDays(14)->toDateString(),
                'coverage_effective_date' => $today->copy()->addDays(30)->toDateString(),
            ]
        );

        $this->command->info(sprintf(
            'Client "%s": window %s → %s, effective %s',
            $client->name,
            $client->enrollment_opens_on->format('M j'),
            $client->enrollment_closes_on->format('M j'),
            $client->coverage_effective_date->format('M j, Y')
        ));

        // ── Enrollment status ─────────────────────────────────────────────
        $notStarted = EnrollmentStatus::where('code', 'not_started')->firstOrFail();

        // ── Employees ─────────────────────────────────────────────────────
        foreach ($this->testEmployees as $data) {
            $employee = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'      => $data['name'],
                    'role'      => 'employee',
                    'password'  => Hash::make('12345678'),
                    'is_active' => true,
                ]
            );

            EmployeeProfile::updateOrCreate(
                ['employee_user_id' => $employee->id],
                [
                    'client_user_id' => $client->id,
                    'job_title'      => 'Staff',
                ]
            );

            // Only reset to not_started if they haven't submitted yet
            EmployeeForm::updateOrCreate(
                ['employee_user_id' => $employee->id],
                [
                    'enrollment_status_id' => $notStarted->id,
                    'status'               => 'not_started',
                    'submitted_at'         => null,
                ]
            );

            $this->command->info('  Employee: ' . $employee->name . ' <' . $employee->email . '>');
        }

        $this->command->newLine();
        $this->command->info('Done. Now run:');
        $this->command->line('  php artisan enrollment:send-window-emails');
        $this->command->info('Each employee above should receive a welcome email.');
    }
}
