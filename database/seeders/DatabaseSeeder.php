<?php

namespace Database\Seeders;

use App\Models\EmployeeForm;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(EnrollmentConfigSeeder::class);

        $users = [
            ['name' => 'Admin User', 'email' => 'admin@yopmail.com', 'role' => 'admin'],
            ['name' => 'Client One', 'email' => 'client1@yopmail.com', 'role' => 'client'],
            ['name' => 'Client Two', 'email' => 'client2@yopmail.com', 'role' => 'client'],
            ['name' => 'Employee One', 'email' => 'employee1@yopmail.com', 'role' => 'employee'],
            ['name' => 'Employee Two', 'email' => 'employee2@yopmail.com', 'role' => 'employee'],
            ['name' => 'Employee Three', 'email' => 'employee3@yopmail.com', 'role' => 'employee'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'role' => $userData['role'],
                    'password' => '12345678',
                ]
            );
        }

        $defaultStatus = EnrollmentStatus::where('code', 'not_started')->first();
        $defaultClient = User::where('role', 'client')->orderBy('id')->first();
        $employees = User::where('role', 'employee')->get();

        foreach ($employees as $employee) {
            EmployeeProfile::updateOrCreate(
                ['employee_user_id' => $employee->id],
                [
                    'client_user_id' => $defaultClient?->id,
                    'job_title' => 'Employee',
                ]
            );

            EmployeeForm::updateOrCreate(
                ['employee_user_id' => $employee->id],
                [
                    'enrollment_status_id' => $defaultStatus?->id,
                    'status' => $defaultStatus?->code ?? 'not_started',
                ]
            );
        }
    }
}
