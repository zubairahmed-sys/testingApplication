@extends('layouts.app', ['roleKey' => $roleKey ?? 'employee', 'roleLabel' => $roleLabel ?? 'Employee', 'pageTitle' => $pageTitle ?? 'View My Enrollment', 'user' => $user ?? null])

@section('title', 'View My Enrollment')

@section('content')
    @php
        $profile = $employee->employeeProfile;
    @endphp

    <div class="max-w-5xl space-y-6">
        @if (!empty($enrollmentWindow))
            <x-enrollment-window-callout :window="$enrollmentWindow" />
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold text-slate-900">My Enrollment</h2>
            <a href="{{ route('employee.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Dashboard</a>
        </div>

        @if ($client)
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <h3 class="text-sm font-medium text-slate-500">Company (client)</h3>
                <p class="mt-1 font-medium text-slate-900">{{ $client->name }}</p>
                @if ($client->email)
                    <p class="text-sm text-slate-600">{{ $client->email }}</p>
                @endif
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="text-sm font-medium text-slate-500">Form status</h3>
            <div class="mt-1">
                @if ($formStatus)
                    <x-status-badge :label="$formStatus->label" :badge-class="$formStatus->badge_class ?? 'bg-slate-200 text-slate-700'" />
                @else
                    <span class="text-slate-600">—</span>
                @endif
            </div>
            @if ($enrollment?->submitted_at)
                <p class="mt-2 text-xs text-slate-500">Submitted on {{ $enrollment->submitted_at->format('M j, Y g:i A') }}</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Section 1: Employee Information</h3>
            <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Name</dt><dd class="font-medium">{{ $employee->name }}</dd></div>
                <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $employee->email }}</dd></div>
                <div><dt class="text-slate-500">Phone</dt><dd>{{ $profile?->phone ?? $profile?->home_phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Date of birth</dt><dd>{{ $profile?->date_of_birth ? $profile->date_of_birth->format('Y-m-d') : '—' }}</dd></div>
                <div><dt class="text-slate-500">Marital status</dt><dd>{{ $profile?->marital_status ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Mailing address</dt><dd>{{ $profile?->mailing_address ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Work location</dt><dd>{{ $profile?->work_location ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Hire date</dt><dd>{{ $profile?->hire_date ? $profile->hire_date->format('Y-m-d') : '—' }}</dd></div>
                <div><dt class="text-slate-500">Job title</dt><dd>{{ $profile?->job_title ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">City, State, ZIP</dt><dd>{{ trim(implode(', ', array_filter([$employee->city ?? $profile?->city, $employee->state ?? $profile?->state, $employee->zip]))) ?: '—' }}</dd></div>
                <div><dt class="text-slate-500">Gender</dt><dd>{{ $employee->gender ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Smoker status</dt><dd>{{ $profile?->smoker_status ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Section 2: Plan Elections and Premiums</h3>
            @if ($client)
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
            @if ($enrollment && $enrollment->elections->isNotEmpty())
                <div class="mt-3 space-y-3">
                    @foreach ($enrollment->elections as $election)
                        <div class="rounded-lg border border-slate-100 p-3">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <p class="font-medium">{{ $election->plan?->name }}</p>
                                    <p class="text-sm text-slate-600">{{ $election->plan?->benefitCategory?->name ?? $election->plan?->category ?? '—' }} · {{ $election->plan?->provider ?? '—' }}</p>
                                </div>
                                @if ($election->plan?->plan_document_path)
                                    <a
                                        href="{{ asset($election->plan->plan_document_path) }}"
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
                            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                                @if ($election->status?->code === 'declined')
                                    <span class="font-medium text-rose-700">Declined</span>
                                    @if ($election->decline_reason)
                                        <span class="text-slate-600">Reason: {{ $election->decline_reason }}</span>
                                    @endif
                                @else
                                    <span class="font-medium text-emerald-700">Elected</span>
                                    @if ($election->coverageTier)
                                        <span>{{ $election->coverageTier->name }}</span>
                                    @endif
                                    <span>Monthly: ${{ number_format((float) $election->monthly_cost_snapshot, 2) }}</span>
                                    @if ($election->pay_period_deduction_snapshot !== null && $election->pay_period_deduction_snapshot > 0)
                                        <span>Per pay: ${{ number_format((float) $election->pay_period_deduction_snapshot, 2) }}</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm text-slate-500">No plan elections recorded.</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Section 3: Dependents and Beneficiaries</h3>
            <h4 class="mt-3 text-sm font-medium text-slate-700">Dependents</h4>
            @if ($employee->dependents->isNotEmpty())
                <ul class="mt-1 space-y-2 text-sm">
                    @foreach ($employee->dependents as $d)
                        <li class="rounded border border-slate-100 p-2">
                            {{ $d->full_name }}
                            @if ($d->relationship) · {{ $d->relationship }} @endif
                            @if ($d->date_of_birth) · DOB: {{ $d->date_of_birth->format('Y-m-d') }} @endif
                            @if ($d->medical_plan || $d->dental_plan || $d->vision_plan)
                                <span class="text-slate-500">· Plans: {{ implode(', ', array_filter([$d->medical_plan, $d->dental_plan, $d->vision_plan])) }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-1 text-sm text-slate-500">None listed.</p>
            @endif
            <h4 class="mt-4 text-sm font-medium text-slate-700">Beneficiaries</h4>
            @if ($employee->beneficiaries->isNotEmpty())
                <ul class="mt-1 space-y-2 text-sm">
                    @foreach ($employee->beneficiaries as $b)
                        <li class="rounded border border-slate-100 p-2">
                            {{ $b->full_name }}
                            @if ($b->relationship) · {{ $b->relationship }} @endif
                            · {{ $b->allocation_percent }}%
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-1 text-sm text-slate-500">None listed.</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Section 4: Authorization</h3>
            <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Signature (name)</dt><dd>{{ $enrollment?->signature_name ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Email</dt><dd>{{ $enrollment?->signature_email ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Date</dt><dd>{{ $enrollment?->signature_date ? $enrollment->signature_date->format('Y-m-d') : '—' }}</dd></div>
            </dl>
        </div>
    </div>
@endsection
