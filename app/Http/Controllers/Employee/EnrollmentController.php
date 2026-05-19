<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeBeneficiary;
use App\Models\EmployeeDependent;
use App\Models\EmployeeEnrollment;
use App\Models\EnrollmentElection;
use App\Models\EnrollmentStatus;
use App\Models\User;
use App\Mail\EnrollmentSubmittedMail;
use App\Services\ClientEnrollmentWindow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function form(): View|RedirectResponse
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load([
            'employeeProfile.client.assignedPlans.coverages.coverageTier',
            'employeeEnrollment.elections.status',
            'employeeForm.enrollmentStatus',
            'dependents',
            'beneficiaries',
        ]);

        $formStatus = $employee->employeeForm?->enrollmentStatus;
        $canEditByStatus = !$formStatus || $formStatus->code === 'not_started';
        $client = $employee->employeeProfile?->client;
        $enrollmentWindow = ClientEnrollmentWindow::forClient($client);

        if (!$canEditByStatus) {
            $employee->load([
                'employeeEnrollment.elections.plan.benefitCategory',
                'employeeEnrollment.elections.coverageTier',
                'employeeEnrollment.elections.status',
            ]);
            return view('employee.enrollment.view', [
                'roleKey' => 'employee',
                'roleLabel' => 'Employee',
                'pageTitle' => 'My Enrollment',
                'user' => $employee,
                'employee' => $employee,
                'enrollment' => $employee->employeeEnrollment,
                'client' => $client,
                'formStatus' => $formStatus,
                'enrollmentWindow' => $enrollmentWindow,
            ]);
        }

        if (!$enrollmentWindow->allowsEmployeeSubmission()) {
            return view('employee.enrollment.period-notice', [
                'roleKey' => 'employee',
                'roleLabel' => 'Employee',
                'pageTitle' => $enrollmentWindow->phase === 'before' ? 'Enrollment not yet open' : 'Enrollment closed',
                'user' => $employee,
                'employee' => $employee,
                'client' => $client,
                'enrollmentWindow' => $enrollmentWindow,
            ]);
        }

        $assignedPlans = $employee->employeeProfile?->client?->assignedPlans
            ?->where('is_active', true);

        if ($assignedPlans) {
            $assignedPlans->load('benefitCategory', 'coverages.coverageTier');
        } else {
            $assignedPlans = collect();
        }

        $currentEnrollment = $employee->employeeEnrollment;

        return view('employee.enrollment.form', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'pageTitle' => 'Enrollment Form',
            'user' => $employee,
            'employee' => $employee,
            'assignedPlans' => $assignedPlans,
            'currentEnrollment' => $currentEnrollment,
            'enrollmentWindow' => $enrollmentWindow,
            'client' => $client,
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load('employeeProfile.client.assignedPlans.coverages.coverageTier', 'employeeForm.enrollmentStatus');

        $formStatus = $employee->employeeForm?->enrollmentStatus;
        $canEditByStatus = !$formStatus || $formStatus->code === 'not_started';
        if (!$canEditByStatus) {
            return redirect()->route('employee.enrollment.form')
                ->with('status', 'This enrollment can no longer be edited.');
        }

        $enrollmentWindow = ClientEnrollmentWindow::forClient($employee->employeeProfile?->client);
        if (!$enrollmentWindow->allowsEmployeeSubmission()) {
            $message = $enrollmentWindow->phase === 'before'
                ? 'Open enrollment has not started yet.'
                : 'The open enrollment period has ended.';

            return redirect()->route('employee.enrollment.form')->with('status', $message);
        }

        $assignedPlans = $employee->employeeProfile?->client?->assignedPlans
            ?->where('is_active', true)
            ->load('coverages.coverageTier') ?? collect();

        $planIds = $assignedPlans->pluck('id')->all();
        $planCoverageMap = [];
        foreach ($assignedPlans as $plan) {
            $planCoverageMap[$plan->id] = $plan->coverages->pluck('coverage_tier_id')->all();
        }

        $rules = [
            'employee_name' => ['required', 'string', 'max:255'],
            'employee_email' => ['required', 'email', 'max:255', 'unique:users,email,' . $employee->id],
            'social_security' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'marital_status' => ['nullable', 'string', 'max:50'],
            'mailing_address' => ['nullable', 'string', 'max:255'],
            'home_phone' => ['nullable', 'string', 'max:50'],
            'work_location' => ['nullable', 'string', 'max:255'],
            'hire_date' => ['nullable', 'date'],
            'work_phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'zip' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'string', 'max:30'],
            'smoker_status' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'authorization_accepted' => ['required', 'accepted'],
            'signature_name' => ['required', 'string', 'max:255'],
            'signature_email' => ['required', 'email', 'max:255'],
            'signature_date' => ['required', 'date'],
            'elections' => [!empty($planIds) ? 'required' : 'nullable', 'array'],
            'dependents' => ['nullable', 'array'],
            'dependents.*.full_name' => ['nullable', 'string', 'max:255'],
            'dependents.*.relationship' => ['nullable', 'string', 'max:100'],
            'dependents.*.ssn' => ['nullable', 'string', 'max:30'],
            'dependents.*.date_of_birth' => ['nullable', 'date'],
            'dependents.*.gender' => ['nullable', 'string', 'max:30'],
            'dependents.*.medical_plan' => ['nullable', 'string', 'max:255'],
            'dependents.*.dental_plan' => ['nullable', 'string', 'max:255'],
            'dependents.*.vision_plan' => ['nullable', 'string', 'max:255'],
            'beneficiaries' => ['nullable', 'array'],
            'beneficiaries.*.full_name' => ['nullable', 'string', 'max:255'],
            'beneficiaries.*.relationship' => ['nullable', 'string', 'max:100'],
            'beneficiaries.*.allocation_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];

        foreach ($planIds as $planId) {
            $rules['elections.' . $planId . '.status'] = ['required', 'in:elected,declined'];
            $rules['elections.' . $planId . '.coverage_tier_id'] = ['nullable', 'integer'];
            $rules['elections.' . $planId . '.decline_reason'] = ['nullable', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        $employee->update([
            'name' => $validated['employee_name'],
            'email' => $validated['employee_email'],
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'zip' => $validated['zip'] ?? null,
            'gender' => $validated['gender'] ?? null,
        ]);

        $existingProfile = $employee->employeeProfile;
        $employee->employeeProfile()->updateOrCreate(
            ['employee_user_id' => $employee->id],
            [
                'client_user_id' => $existingProfile?->client_user_id,
                'phone' => $validated['home_phone'] ?? null,
                'home_phone' => $validated['home_phone'] ?? null,
                'work_phone' => $validated['work_phone'] ?? null,
                'social_security' => $validated['social_security'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'mailing_address' => $validated['mailing_address'] ?? null,
                'work_location' => $validated['work_location'] ?? null,
                'smoker_status' => $validated['smoker_status'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'job_title' => $validated['job_title'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
            ]
        );

        $submittedStatus = EnrollmentStatus::where('code', 'submitted')->first();
        $declinedStatus = EnrollmentStatus::where('code', 'declined')->first();

        $enrollment = EmployeeEnrollment::updateOrCreate(
            ['employee_user_id' => $employee->id],
            [
                'enrollment_status_id' => $submittedStatus?->id,
                'submitted_at' => now(),
                'authorization_accepted_at' => now(),
                'signature_name' => $validated['signature_name'],
                'signature_email' => $validated['signature_email'],
                'signature_date' => $validated['signature_date'],
            ]
        );

        $payload = $validated['elections'] ?? [];
        foreach ($payload as $planId => $selection) {
            if (!in_array((int) $planId, $planIds, true)) {
                continue;
            }

            $plan = $assignedPlans->firstWhere('id', (int) $planId);
            if (!$plan) {
                continue;
            }

            $statusCode = $selection['status'] ?? 'declined';
            $coverageTierId = !empty($selection['coverage_tier_id'])
                ? (int) $selection['coverage_tier_id']
                : null;
            $allowedCoverageTierIds = $planCoverageMap[$plan->id] ?? [];

            if ($statusCode === 'elected' && !empty($allowedCoverageTierIds) && !$coverageTierId) {
                throw ValidationException::withMessages([
                    'elections.' . $plan->id . '.coverage_tier_id' => 'Please select a coverage tier for ' . $plan->name . '.',
                ]);
            }

            if (
                $statusCode === 'elected'
                && $coverageTierId
                && !in_array($coverageTierId, $allowedCoverageTierIds, true)
            ) {
                throw ValidationException::withMessages([
                    'elections.' . $plan->id . '.coverage_tier_id' => 'Selected coverage tier is invalid for ' . $plan->name . '.',
                ]);
            }

            $coverage = $plan->coverages->firstWhere('coverage_tier_id', (int) $coverageTierId);

            EnrollmentElection::updateOrCreate(
                [
                    'employee_enrollment_id' => $enrollment->id,
                    'plan_id' => $plan->id,
                ],
                [
                    'coverage_tier_id' => $statusCode === 'elected' ? $coverageTierId : null,
                    'enrollment_status_id' => $statusCode === 'declined' ? $declinedStatus?->id : $submittedStatus?->id,
                    'monthly_cost_snapshot' => $statusCode === 'elected'
                        ? ($coverage?->monthly_cost ?? $plan->monthly_cost)
                        : 0,
                    'renewal_monthly_cost_snapshot' => $statusCode === 'elected'
                        ? $coverage?->renewal_monthly_cost
                        : null,
                    'pay_period_deduction_snapshot' => $statusCode === 'elected'
                        ? ($coverage?->pay_period_deduction ?? 0)
                        : 0,
                    'renewal_pay_period_deduction_snapshot' => $statusCode === 'elected'
                        ? $coverage?->renewal_pay_period_deduction
                        : null,
                    'decline_reason' => $statusCode === 'declined' ? ($selection['decline_reason'] ?? null) : null,
                ]
            );
        }

        $dependentRows = collect($validated['dependents'] ?? [])
            ->filter(function (array $row): bool {
                return !empty(trim((string) ($row['full_name'] ?? '')));
            })
            ->values();

        EmployeeDependent::query()->where('employee_user_id', $employee->id)->delete();
        foreach ($dependentRows as $row) {
            EmployeeDependent::create([
                'employee_user_id' => $employee->id,
                'full_name' => $row['full_name'] ?? '',
                'relationship' => $row['relationship'] ?? null,
                'ssn' => $row['ssn'] ?? null,
                'date_of_birth' => $row['date_of_birth'] ?? null,
                'gender' => $row['gender'] ?? null,
                'medical_plan' => $row['medical_plan'] ?? null,
                'dental_plan' => $row['dental_plan'] ?? null,
                'vision_plan' => $row['vision_plan'] ?? null,
            ]);
        }

        $beneficiaryRows = collect($validated['beneficiaries'] ?? [])
            ->filter(function (array $row): bool {
                return !empty(trim((string) ($row['full_name'] ?? '')));
            })
            ->values();

        EmployeeBeneficiary::query()->where('employee_user_id', $employee->id)->delete();
        foreach ($beneficiaryRows as $row) {
            EmployeeBeneficiary::create([
                'employee_user_id' => $employee->id,
                'full_name' => $row['full_name'] ?? '',
                'relationship' => $row['relationship'] ?? null,
                'allocation_percent' => $row['allocation_percent'] ?? 100,
            ]);
        }

        $employee->employeeForm()->updateOrCreate(
            ['employee_user_id' => $employee->id],
            [
                'enrollment_status_id' => $submittedStatus?->id,
                'status' => $submittedStatus?->code ?? 'submitted',
                'submitted_at' => now(),
            ]
        );

        $client = $employee->employeeProfile?->client;
        $submittedWindow = ClientEnrollmentWindow::forClient($client);
        $submittedLabels = $submittedWindow->labelsForDisplay();

        try {
            Mail::to($employee->email)->send(new EnrollmentSubmittedMail(
                employeeName: $employee->name,
                employerName: $client?->name ?? 'your employer',
                enrollmentViewUrl: URL::route('employee.enrollment.form'),
                coverageEffectiveLabel: $submittedLabels['coverage_effective'] ?? null,
            ));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('employee.enrollment.confirmation')
            ->with('status', 'Enrollment form submitted successfully.');
    }

    public function confirmation(): View|RedirectResponse
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load([
            'employeeEnrollment.elections.status',
            'employeeForm.enrollmentStatus',
            'dependents',
            'beneficiaries',
        ]);

        $enrollment = $employee->employeeEnrollment;
        if (!$enrollment) {
            return redirect()->route('employee.enrollment.form');
        }

        $formStatus = $employee->employeeForm?->enrollmentStatus;
        $statusLabel = $formStatus?->label ?? 'Not Started';

        $electedCount = $enrollment
            ? $enrollment->elections->filter(fn ($e) => $e->status?->code !== 'declined')->count()
            : 0;
        $dependentsCount = $employee->dependents->count();
        $beneficiariesCount = $employee->beneficiaries->count();

        return view('employee.enrollment.confirmation', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'pageTitle' => 'Enrollment Submitted',
            'user' => $employee,
            'employee' => $employee,
            'statusLabel' => $statusLabel,
            'statusBadgeClass' => $this->statusBadgeClass($formStatus?->badge_class),
            'electedCount' => $electedCount,
            'dependentsCount' => $dependentsCount,
            'beneficiariesCount' => $beneficiariesCount,
        ]);
    }

    public function view(): RedirectResponse
    {
        return redirect()->route('employee.enrollment.form');
    }

    private function statusBadgeClass(?string $class): string
    {
        return $class ?? 'bg-slate-200 text-slate-700';
    }
}
