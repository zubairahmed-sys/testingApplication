@extends('layouts.app', ['roleKey' => 'employee', 'roleLabel' => 'Employee', 'pageTitle' => 'Enrollment Form', 'user' => $user ?? null])

@section('title', 'Enrollment Form')

@section('content')
    <div class="max-w-5xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">GCAC Benefit Enrollment Form</h2>
        <p class="mt-1 text-sm text-slate-600">All plans, categories, coverage tiers, and status handling are loaded from database records.</p>

        @if (!empty($enrollmentWindow))
            <x-enrollment-window-callout class="mt-4" :window="$enrollmentWindow" />
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $currentSelections = $currentEnrollment?->elections?->keyBy('plan_id') ?? collect();
            $profile = $employee->employeeProfile;
            $dependents = old('dependents', $employee->dependents->map(function ($dependent) {
                return [
                    'full_name' => $dependent->full_name,
                    'relationship' => $dependent->relationship,
                    'ssn' => $dependent->ssn,
                    'date_of_birth' => optional($dependent->date_of_birth)->format('Y-m-d'),
                    'gender' => $dependent->gender,
                    'medical_plan' => $dependent->medical_plan,
                    'dental_plan' => $dependent->dental_plan,
                    'vision_plan' => $dependent->vision_plan,
                ];
            })->toArray());
            $beneficiaries = old('beneficiaries', $employee->beneficiaries->map(function ($beneficiary) {
                return [
                    'full_name' => $beneficiary->full_name,
                    'relationship' => $beneficiary->relationship,
                    'allocation_percent' => $beneficiary->allocation_percent,
                ];
            })->toArray());

            if (empty($dependents)) {
                $dependents = [[
                    'full_name' => '',
                    'relationship' => '',
                    'ssn' => '',
                    'date_of_birth' => '',
                    'gender' => '',
                    'medical_plan' => '',
                    'dental_plan' => '',
                    'vision_plan' => '',
                ]];
            }

            if (empty($beneficiaries)) {
                $beneficiaries = [[
                    'full_name' => '',
                    'relationship' => '',
                    'allocation_percent' => '',
                ]];
            }
        @endphp

        <form method="POST" action="{{ route('employee.enrollment.submit') }}" class="mt-5 space-y-6">
            @csrf

            <section class="rounded-lg border border-slate-200 p-4">
                <h3 class="text-base font-semibold">Section 1: Employee Information</h3>
                <div class="mt-3 grid gap-3 md:grid-cols-2">
                    <x-form-field name="employee_name" label="Employee Name" :value="old('employee_name', $employee->name)" required />
                    <x-form-field name="employee_email" label="Employee Email" :value="old('employee_email', $employee->email)" required />
                    <x-form-field name="social_security" label="Social Security #" :value="old('social_security', $profile?->social_security)" />
                    <x-form-field name="date_of_birth" label="Date of Birth" type="date" :value="old('date_of_birth', optional($profile?->date_of_birth)->format('Y-m-d'))" />
                    <x-form-field name="mailing_address" label="Mailing Address" :value="old('mailing_address', $profile?->mailing_address)" />
                    <x-form-field name="home_phone" label="Home Phone" :value="old('home_phone', $profile?->home_phone ?? $profile?->phone)" />
                    <x-form-field name="work_location" label="Work Location" :value="old('work_location', $profile?->work_location)" />
                    <x-form-field name="hire_date" label="Date of Hire" type="date" :value="old('hire_date', optional($profile?->hire_date)->format('Y-m-d'))" />
                    <x-form-field name="work_phone" label="Work Phone" :value="old('work_phone', $profile?->work_phone)" />
                    <x-form-field name="job_title" label="Job Title" :value="old('job_title', $profile?->job_title)" />
                    <x-form-field name="city" label="City" :value="old('city', $employee->city)" />
                    <x-form-field name="state" label="State" :value="old('state', $employee->state)" />
                    <x-form-field name="zip" label="ZIP" :value="old('zip', $employee->zip)" />

                    <div>
                        <label class="mb-1 block text-sm font-medium">Marital Status</label>
                        <select name="marital_status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">Select marital status</option>
                            <option value="single" @selected(old('marital_status', $profile?->marital_status) === 'single')>Single</option>
                            <option value="married" @selected(old('marital_status', $profile?->marital_status) === 'married')>Married</option>
                            <option value="divorced" @selected(old('marital_status', $profile?->marital_status) === 'divorced')>Divorced</option>
                            <option value="widowed" @selected(old('marital_status', $profile?->marital_status) === 'widowed')>Widowed</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Gender</label>
                        <select name="gender" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">Select gender</option>
                            <option value="male" @selected(old('gender', $employee->gender) === 'male')>Male</option>
                            <option value="female" @selected(old('gender', $employee->gender) === 'female')>Female</option>
                            <option value="other" @selected(old('gender', $employee->gender) === 'other')>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Smoker Status</label>
                        <select name="smoker_status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">Select status</option>
                            <option value="yes" @selected(old('smoker_status', $profile?->smoker_status) === 'yes')>Yes</option>
                            <option value="no" @selected(old('smoker_status', $profile?->smoker_status) === 'no')>No</option>
                            <option value="prefer_not_to_say" @selected(old('smoker_status', $profile?->smoker_status) === 'prefer_not_to_say')>Prefer not to say</option>
                        </select>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 p-4">
                <h3 class="text-base font-semibold">Section 2: Plan Elections and Premiums</h3>
                @if ($assignedPlans->isNotEmpty())
                    <p class="mt-2 text-sm">
                        <a
                            href="{{ route('employee.plans.compare') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-primary underline decoration-primary/30 hover:decoration-primary"
                        >
                            Compare all assigned plans
                        </a>
                        <span class="text-slate-500">(opens in new tab)</span>
                    </p>
                @endif
                @forelse ($assignedPlans as $plan)
                    @php
                        $currentElection = $currentSelections->get($plan->id);
                        $currentStatusCode = $currentElection?->status?->code;
                        $defaultStatus = $currentStatusCode === 'declined'
                            ? 'declined'
                            : ($currentElection ? 'elected' : '');
                        $selectedStatus = old('elections.' . $plan->id . '.status', $defaultStatus);
                        $selectedCoverageTier = old(
                            'elections.' . $plan->id . '.coverage_tier_id',
                            $currentElection?->coverage_tier_id
                        );
                        $declineReason = old('elections.' . $plan->id . '.decline_reason', $currentElection?->decline_reason);
                    @endphp
                    <div class="mt-4 rounded-lg border border-slate-200 p-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <p class="font-medium">{{ $plan->name }}</p>
                                <p class="text-sm text-slate-600">
                                    {{ $plan->benefitCategory?->name ?? $plan->category ?? 'Benefit' }} · {{ $plan->provider ?? 'Provider N/A' }}
                                </p>
                                @if ($plan->effective_from || $plan->effective_to)
                                    <p class="mt-1 text-xs text-slate-500">
                                        <span class="font-medium text-slate-600">Plan effective period:</span>
                                        {{ $plan->effective_from?->format('M j, Y') ?? '—' }}
                                        @if ($plan->effective_to)
                                            – {{ $plan->effective_to->format('M j, Y') }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                            @if ($plan->plan_document_path)
                                <a
                                    href="{{ asset($plan->plan_document_path) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 rounded border border-blue-300 bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 hover:border-blue-400"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Plan PDF
                                </a>
                            @endif
                        </div>

                        <div class="mt-3 grid gap-3 md:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-sm font-medium">Election</label>
                                <select name="elections[{{ $plan->id }}][status]" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                                    <option value="">Select election</option>
                                    <option value="elected" @selected($selectedStatus === 'elected')>I Elect</option>
                                    <option value="declined" @selected($selectedStatus === 'declined')>I Decline</option>
                                </select>
                                @error('elections.' . $plan->id . '.status')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium">Coverage Tier</label>
                                <select name="elections[{{ $plan->id }}][coverage_tier_id]" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                                    <option value="">Select coverage</option>
                                    @foreach ($plan->coverages as $coverage)
                                        <option value="{{ $coverage->coverage_tier_id }}" @selected((string) $selectedCoverageTier === (string) $coverage->coverage_tier_id)>
                                            {{ $coverage->coverageTier?->name }} - Monthly: ${{ number_format((float) $coverage->monthly_cost, 2) }} -
                                            Per Pay: {{ $coverage->pay_period_deduction !== null ? '$' . number_format((float) $coverage->pay_period_deduction, 2) : '—' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('elections.' . $plan->id . '.coverage_tier_id')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="mb-1 block text-sm font-medium">Decline Reason (optional)</label>
                            <input
                                class="w-full rounded-lg border border-slate-300 px-3 py-2"
                                name="elections[{{ $plan->id }}][decline_reason]"
                                type="text"
                                placeholder="If declining, provide reason"
                                value="{{ $declineReason }}"
                            >
                        </div>
                    </div>
                @empty
                    <p class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-700">
                        No plans are currently assigned to your company.
                    </p>
                @endforelse
            </section>

            <section class="rounded-lg border border-slate-200 p-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-base font-semibold">Section 3: Dependent and Beneficiary Information</h3>
                    <button
                        type="button"
                        id="add-dependent"
                        class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-medium hover:bg-slate-50"
                    >
                        Add Dependent
                    </button>
                </div>
                <p class="mt-2 text-xs text-slate-500">Add dependents and optional plan notes per dependent.</p>

                <div id="dependents-container" class="mt-3 space-y-3">
                    @foreach ($dependents as $index => $dependent)
                        <div class="dependent-row rounded-lg border border-slate-200 p-3">
                            <div class="mb-2 flex justify-end">
                                <button type="button" class="js-remove-dependent rounded border border-rose-300 px-2 py-1 text-xs text-rose-700 hover:bg-rose-50">Remove</button>
                            </div>
                            <div class="grid gap-3 md:grid-cols-3">
                                <x-form-field name="dependents[{{ $index }}][full_name]" label="Dependent Name" :value="$dependent['full_name']" />
                                <x-form-field name="dependents[{{ $index }}][relationship]" label="Relationship" :value="$dependent['relationship']" />
                                <x-form-field name="dependents[{{ $index }}][ssn]" label="SSN" :value="$dependent['ssn']" />
                                <x-form-field name="dependents[{{ $index }}][date_of_birth]" label="Date of Birth" type="date" :value="$dependent['date_of_birth']" />
                                <x-form-field name="dependents[{{ $index }}][gender]" label="Gender" :value="$dependent['gender']" />
                                <x-form-field name="dependents[{{ $index }}][medical_plan]" label="Medical Plan" :value="$dependent['medical_plan']" />
                                <x-form-field name="dependents[{{ $index }}][dental_plan]" label="Dental Plan" :value="$dependent['dental_plan']" />
                                <x-form-field name="dependents[{{ $index }}][vision_plan]" label="Vision Plan" :value="$dependent['vision_plan']" />
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 flex items-center justify-between gap-2">
                    <h4 class="text-sm font-semibold">Beneficiaries</h4>
                    <button
                        type="button"
                        id="add-beneficiary"
                        class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-medium hover:bg-slate-50"
                    >
                        Add Beneficiary
                    </button>
                </div>

                <div id="beneficiaries-container" class="mt-3 space-y-3">
                    @foreach ($beneficiaries as $index => $beneficiary)
                        <div class="beneficiary-row rounded-lg border border-slate-200 p-3">
                            <div class="mb-2 flex justify-end">
                                <button type="button" class="js-remove-beneficiary rounded border border-rose-300 px-2 py-1 text-xs text-rose-700 hover:bg-rose-50">Remove</button>
                            </div>
                            <div class="grid gap-3 md:grid-cols-3">
                                <x-form-field name="beneficiaries[{{ $index }}][full_name]" label="Beneficiary Name" :value="$beneficiary['full_name']" />
                                <x-form-field name="beneficiaries[{{ $index }}][relationship]" label="Relationship" :value="$beneficiary['relationship']" />
                                <x-form-field name="beneficiaries[{{ $index }}][allocation_percent]" label="Allocation %" :value="$beneficiary['allocation_percent']" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 p-4">
                <h3 class="text-base font-semibold">Section 4: Authorization</h3>
                <div class="mt-3 grid gap-3 md:grid-cols-2">
                    <x-form-field
                        name="signature_name"
                        label="Employee Signature (Type Name)"
                        :value="old('signature_name', $currentEnrollment?->signature_name ?? $employee->name)"
                        required
                    />
                    <x-form-field
                        name="signature_email"
                        type="email"
                        label="Email"
                        :value="old('signature_email', $currentEnrollment?->signature_email ?? $employee->email)"
                        required
                    />
                    <x-form-field
                        name="signature_date"
                        type="date"
                        label="Date"
                        :value="old('signature_date', optional($currentEnrollment?->signature_date)->format('Y-m-d') ?? now()->format('Y-m-d'))"
                        required
                    />
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="authorization_accepted" value="1" required @checked(old('authorization_accepted'))>
                            I confirm the provided information is complete and accurate.
                        </label>
                    </div>
                </div>
            </section>

            <div>
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Submit Enrollment
                </button>
            </div>
        </form>
    </div>

    <template id="dependent-row-template">
        <div class="dependent-row rounded-lg border border-slate-200 p-3">
            <div class="mb-2 flex justify-end">
                <button type="button" class="js-remove-dependent rounded border border-rose-300 px-2 py-1 text-xs text-rose-700 hover:bg-rose-50">Remove</button>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <x-form-field name="dependents[__INDEX__][full_name]" label="Dependent Name" :value="''" />
                <x-form-field name="dependents[__INDEX__][relationship]" label="Relationship" :value="''" />
                <x-form-field name="dependents[__INDEX__][ssn]" label="SSN" :value="''" />
                <x-form-field name="dependents[__INDEX__][date_of_birth]" label="Date of Birth" type="date" :value="''" />
                <x-form-field name="dependents[__INDEX__][gender]" label="Gender" :value="''" />
                <x-form-field name="dependents[__INDEX__][medical_plan]" label="Medical Plan" :value="''" />
                <x-form-field name="dependents[__INDEX__][dental_plan]" label="Dental Plan" :value="''" />
                <x-form-field name="dependents[__INDEX__][vision_plan]" label="Vision Plan" :value="''" />
            </div>
        </div>
    </template>

    <template id="beneficiary-row-template">
        <div class="beneficiary-row rounded-lg border border-slate-200 p-3">
            <div class="mb-2 flex justify-end">
                <button type="button" class="js-remove-beneficiary rounded border border-rose-300 px-2 py-1 text-xs text-rose-700 hover:bg-rose-50">Remove</button>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <x-form-field name="beneficiaries[__INDEX__][full_name]" label="Beneficiary Name" :value="''" />
                <x-form-field name="beneficiaries[__INDEX__][relationship]" label="Relationship" :value="''" />
                <x-form-field name="beneficiaries[__INDEX__][allocation_percent]" label="Allocation %" :value="''" />
            </div>
        </div>
    </template>

    <script>
        (function () {
            const dependentsContainer = document.getElementById('dependents-container');
            const beneficiariesContainer = document.getElementById('beneficiaries-container');
            const dependentTemplate = document.getElementById('dependent-row-template').innerHTML;
            const beneficiaryTemplate = document.getElementById('beneficiary-row-template').innerHTML;

            let dependentIndex = dependentsContainer.querySelectorAll('.dependent-row').length;
            let beneficiaryIndex = beneficiariesContainer.querySelectorAll('.beneficiary-row').length;

            document.getElementById('add-dependent').addEventListener('click', function () {
                const html = dependentTemplate.replace(/__INDEX__/g, dependentIndex++);
                dependentsContainer.insertAdjacentHTML('beforeend', html);
            });

            document.getElementById('add-beneficiary').addEventListener('click', function () {
                const html = beneficiaryTemplate.replace(/__INDEX__/g, beneficiaryIndex++);
                beneficiariesContainer.insertAdjacentHTML('beforeend', html);
            });

            document.addEventListener('click', function (event) {
                if (event.target.classList.contains('js-remove-dependent')) {
                    const rows = dependentsContainer.querySelectorAll('.dependent-row');
                    if (rows.length > 1) {
                        event.target.closest('.dependent-row').remove();
                    }
                }

                if (event.target.classList.contains('js-remove-beneficiary')) {
                    const rows = beneficiariesContainer.querySelectorAll('.beneficiary-row');
                    if (rows.length > 1) {
                        event.target.closest('.beneficiary-row').remove();
                    }
                }
            });
        })();
    </script>
@endsection
