<?php

namespace Tests\Feature\Employee;

use App\Models\BenefitCategory;
use App\Models\CoverageTier;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\Plan;
use App\Models\PlanCoverage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeEnrollmentSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_submit_digital_enrollment_and_persist_all_sections(): void
    {
        $submittedStatus = EnrollmentStatus::create([
            'code' => 'submitted',
            'label' => 'Submitted',
            'badge_class' => 'bg-emerald-100 text-emerald-700',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        EnrollmentStatus::create([
            'code' => 'declined',
            'label' => 'Declined',
            'badge_class' => 'bg-rose-100 text-rose-700',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $category = BenefitCategory::create([
            'code' => 'medical',
            'name' => 'Medical',
            'is_active' => true,
        ]);
        $coverageTier = CoverageTier::create([
            'code' => 'employee_only',
            'name' => 'Employee Only',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $plan = Plan::create([
            'name' => 'Test Medical Plan',
            'provider' => 'CarrierX',
            'benefit_category_id' => $category->id,
            'category' => 'Medical',
            'monthly_cost' => 120.50,
            'is_active' => true,
        ]);
        PlanCoverage::create([
            'plan_id' => $plan->id,
            'coverage_tier_id' => $coverageTier->id,
            'monthly_cost' => 120.50,
            'pay_period_deduction' => 60.25,
            'is_active' => true,
        ]);

        $client = User::factory()->create([
            'role' => 'client',
            'is_active' => true,
        ]);
        $employee = User::factory()->create([
            'role' => 'employee',
            'is_active' => true,
        ]);

        EmployeeProfile::create([
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
        ]);
        $client->assignedPlans()->attach($plan->id, ['is_active' => true]);

        $this->actingAs($employee, 'employee');

        $response = $this->post(route('employee.enrollment.submit'), [
            'employee_name' => 'Employee Updated',
            'employee_email' => $employee->email,
            'social_security' => '123-45-6789',
            'date_of_birth' => '1991-10-10',
            'marital_status' => 'single',
            'mailing_address' => '123 Main Street',
            'home_phone' => '555-111-2222',
            'work_location' => 'HQ',
            'hire_date' => '2026-01-01',
            'work_phone' => '555-333-4444',
            'city' => 'Dallas',
            'state' => 'TX',
            'zip' => '75001',
            'gender' => 'male',
            'smoker_status' => 'no',
            'job_title' => 'Engineer',
            'authorization_accepted' => '1',
            'signature_name' => 'Employee Updated',
            'signature_email' => $employee->email,
            'signature_date' => '2026-03-04',
            'elections' => [
                $plan->id => [
                    'status' => 'elected',
                    'coverage_tier_id' => $coverageTier->id,
                    'decline_reason' => null,
                ],
            ],
            'dependents' => [
                [
                    'full_name' => 'Dependent One',
                    'relationship' => 'Spouse',
                    'ssn' => '987-65-4321',
                    'date_of_birth' => '1992-02-02',
                    'gender' => 'female',
                    'medical_plan' => 'Included',
                    'dental_plan' => 'Included',
                    'vision_plan' => 'Included',
                ],
            ],
            'beneficiaries' => [
                [
                    'full_name' => 'Beneficiary One',
                    'relationship' => 'Spouse',
                    'allocation_percent' => 100,
                ],
            ],
        ]);

        $response->assertRedirect(route('employee.enrollment.form'));

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'name' => 'Employee Updated',
            'city' => 'Dallas',
            'state' => 'TX',
            'zip' => '75001',
            'gender' => 'male',
        ]);
        $this->assertDatabaseHas('employee_profiles', [
            'employee_user_id' => $employee->id,
            'client_user_id' => $client->id,
            'social_security' => '123-45-6789',
            'marital_status' => 'single',
            'mailing_address' => '123 Main Street',
            'home_phone' => '555-111-2222',
            'work_phone' => '555-333-4444',
            'work_location' => 'HQ',
            'smoker_status' => 'no',
            'job_title' => 'Engineer',
            'city' => 'Dallas',
            'state' => 'TX',
        ]);
        $this->assertDatabaseHas('employee_enrollments', [
            'employee_user_id' => $employee->id,
            'enrollment_status_id' => $submittedStatus->id,
            'signature_name' => 'Employee Updated',
            'signature_email' => $employee->email,
            'signature_date' => '2026-03-04 00:00:00',
        ]);
        $this->assertDatabaseHas('enrollment_elections', [
            'plan_id' => $plan->id,
            'coverage_tier_id' => $coverageTier->id,
        ]);
        $this->assertDatabaseHas('employee_dependents', [
            'employee_user_id' => $employee->id,
            'full_name' => 'Dependent One',
            'relationship' => 'Spouse',
        ]);
        $this->assertDatabaseHas('employee_beneficiaries', [
            'employee_user_id' => $employee->id,
            'full_name' => 'Beneficiary One',
            'relationship' => 'Spouse',
        ]);
        $this->assertDatabaseHas('employee_forms', [
            'employee_user_id' => $employee->id,
            'status' => 'submitted',
            'enrollment_status_id' => $submittedStatus->id,
        ]);
    }
}
