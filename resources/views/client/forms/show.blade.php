@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Employee Enrollment Detail'])

@section('title', 'Employee Enrollment Detail')

@section('content')
    <div class="mb-4 grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Employee</h3>
            <div class="mb-3">
                @if ($employee->profile_image)
                    <img
                        src="{{ asset($employee->profile_image) }}"
                        alt="Employee image"
                        class="h-14 w-14 rounded-full border border-slate-200 object-cover"
                    >
                @else
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold text-slate-600">
                        {{ strtoupper(substr((string) $employee->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <p class="text-sm"><span class="font-medium">Name:</span> {{ $employee->name }}</p>
            <p class="text-sm"><span class="font-medium">Email:</span> {{ $employee->email }}</p>
            <p class="text-sm"><span class="font-medium">Phone:</span> {{ $employee->employeeProfile?->home_phone ?? $employee->employeeProfile?->phone ?? 'N/A' }}</p>
            <p class="text-sm"><span class="font-medium">Work Phone:</span> {{ $employee->employeeProfile?->work_phone ?? 'N/A' }}</p>
            <p class="text-sm"><span class="font-medium">Job Title:</span> {{ $employee->employeeProfile?->job_title ?? 'N/A' }}</p>
            <p class="text-sm"><span class="font-medium">Date of Birth:</span> {{ optional($employee->employeeProfile?->date_of_birth)->format('Y-m-d') ?? 'N/A' }}</p>
            <p class="text-sm"><span class="font-medium">Date of Hire:</span> {{ optional($employee->employeeProfile?->hire_date)->format('Y-m-d') ?? 'N/A' }}</p>
            <p class="text-sm"><span class="font-medium">City / State / ZIP:</span> {{ $employee->city ?? 'N/A' }} / {{ $employee->state ?? 'N/A' }} / {{ $employee->zip ?? 'N/A' }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Form Summary</h3>
            @php
                $statusCode = $employee->employeeForm?->status ?? 'not_started';
                $statusLabel = $employee->employeeForm?->enrollmentStatus?->label ?? 'Not Started';
                $statusBadge = $employee->employeeForm?->enrollmentStatus?->badge_class ?? 'bg-slate-200 text-slate-700';
            @endphp
            <p class="mb-2 text-sm">
                <span class="font-medium">Current Status:</span>
                <x-status-badge :status="$statusCode" :label="$statusLabel" :badge-class="$statusBadge" />
            </p>
            <p class="text-sm">
                <span class="font-medium">Submitted At:</span>
                {{ $employee->employeeForm?->submitted_at?->format('Y-m-d H:i') ?? 'N/A' }}
            </p>
            <p class="text-sm">
                <span class="font-medium">Notes:</span>
                {{ $employee->employeeForm?->notes ?? 'N/A' }}
            </p>
            <p class="text-sm">
                <span class="font-medium">Signature:</span>
                {{ $employee->employeeEnrollment?->signature_name ?? 'N/A' }}
            </p>
            <p class="text-sm">
                <span class="font-medium">Signature Email:</span>
                {{ $employee->employeeEnrollment?->signature_email ?? 'N/A' }}
            </p>
            <p class="text-sm">
                <span class="font-medium">Signed On:</span>
                {{ optional($employee->employeeEnrollment?->signature_date)->format('Y-m-d') ?? 'N/A' }}
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Plan Elections</h3>

        <x-table :headers="['Plan', 'Category', 'Coverage Tier', 'Monthly Cost', 'Pay Deduction', 'Election Status', 'Decline Reason']">
            @forelse ($employee->employeeEnrollment?->elections ?? [] as $election)
                @php
                    $electionStatusCode = $election->status?->code;
                    $coverageLabel = $election->coverageTier?->name
                        ?? ($electionStatusCode === 'declined' ? 'Declined' : 'Base Plan Rate');
                @endphp
                <tr>
                    <td class="px-4 py-3">{{ $election->plan?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $election->plan?->benefitCategory?->name ?? $election->plan?->category ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $coverageLabel }}</td>
                    <td class="px-4 py-3">${{ number_format((float) $election->monthly_cost_snapshot, 2) }}</td>
                    <td class="px-4 py-3">${{ number_format((float) $election->pay_period_deduction_snapshot, 2) }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge
                            :label="$election->status?->label ?? 'N/A'"
                            :badge-class="$election->status?->badge_class ?? 'bg-slate-200 text-slate-700'"
                        />
                    </td>
                    <td class="px-4 py-3">{{ $election->decline_reason ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-slate-500">No election records submitted yet.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Dependents</h3>
        <x-table :headers="['Name', 'Relationship', 'DOB', 'Gender', 'Medical Plan', 'Dental Plan', 'Vision Plan']">
            @forelse ($employee->dependents as $dependent)
                <tr>
                    <td class="px-4 py-3">{{ $dependent->full_name }}</td>
                    <td class="px-4 py-3">{{ $dependent->relationship ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ optional($dependent->date_of_birth)->format('Y-m-d') ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $dependent->gender ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $dependent->medical_plan ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $dependent->dental_plan ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $dependent->vision_plan ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-slate-500">No dependents added.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Beneficiaries</h3>
        <x-table :headers="['Name', 'Relationship', 'Allocation %']">
            @forelse ($employee->beneficiaries as $beneficiary)
                <tr>
                    <td class="px-4 py-3">{{ $beneficiary->full_name }}</td>
                    <td class="px-4 py-3">{{ $beneficiary->relationship ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ number_format((float) $beneficiary->allocation_percent, 2) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-slate-500">No beneficiaries added.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="mt-4">
        <a href="{{ route('client.forms.status') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            Back to Status List
        </a>
    </div>
@endsection
