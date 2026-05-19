@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Employee Profile', 'user' => $user ?? null])

@section('title', 'Employee Profile')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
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
            <div>
            <h2 class="text-lg font-semibold">{{ $employee->name }}</h2>
            <p class="text-sm text-slate-600">{{ $employee->email }}</p>
            </div>
        </div>
        <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.employees.index') }}">
            Back to Employees
        </a>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold">Profile Details</h3>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Client</dt>
                    <dd>{{ $employee->employeeProfile?->client?->name ?? 'Unassigned' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Phone</dt>
                    <dd>{{ $employee->employeeProfile?->phone ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Date of Birth</dt>
                    <dd>{{ $employee->employeeProfile?->date_of_birth?->format('Y-m-d') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Hire Date</dt>
                    <dd>{{ $employee->employeeProfile?->hire_date?->format('Y-m-d') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Job Title</dt>
                    <dd>{{ $employee->employeeProfile?->job_title ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Location</dt>
                    <dd>
                        {{ $employee->city ?? $employee->employeeProfile?->city ?? '-' }}
                        @if ($employee->state || $employee->employeeProfile?->state)
                            , {{ $employee->state ?? $employee->employeeProfile?->state }}
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">ZIP</dt>
                    <dd>{{ $employee->zip ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Gender</dt>
                    <dd>{{ $employee->gender ?? '-' }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold">Form Status</h3>
            <div class="mt-4">
                <x-status-badge
                    :status="$employee->employeeForm?->status ?? 'not_started'"
                    :label="$employee->employeeForm?->enrollmentStatus?->label"
                    :badgeClass="$employee->employeeForm?->enrollmentStatus?->badge_class"
                />
            </div>

            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Submitted At</dt>
                    <dd>{{ $employee->employeeForm?->submitted_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Last Updated</dt>
                    <dd>{{ $employee->employeeForm?->updated_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                <p class="font-medium">Admin Notes</p>
                <p class="mt-1">{{ $employee->employeeForm?->notes ?? 'No notes added.' }}</p>
            </div>
        </section>
    </div>

    <section class="mt-4 rounded-xl border border-slate-200 bg-white p-5">
        <h3 class="text-base font-semibold">Plan Elections</h3>
        <x-table :headers="['Plan', 'Category', 'Coverage', 'Monthly', 'Deduction', 'Status']">
            @forelse ($employee->employeeEnrollment?->elections ?? [] as $election)
                <tr>
                    <td class="px-4 py-3">{{ $election->plan?->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $election->plan?->benefitCategory?->name ?? $election->plan?->category ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $election->coverageTier?->name ?? ($election->status?->code === 'declined' ? 'Declined' : 'Base Plan') }}</td>
                    <td class="px-4 py-3">${{ number_format((float) $election->monthly_cost_snapshot, 2) }}</td>
                    <td class="px-4 py-3">${{ number_format((float) $election->pay_period_deduction_snapshot, 2) }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge
                            :label="$election->status?->label ?? 'N/A'"
                            :badge-class="$election->status?->badge_class ?? 'bg-slate-200 text-slate-700'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">No plan elections submitted.</td>
                </tr>
            @endforelse
        </x-table>
    </section>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold">Dependents</h3>
            <x-table :headers="['Name', 'Relationship', 'DOB', 'Gender']">
                @forelse ($employee->dependents as $dependent)
                    <tr>
                        <td class="px-4 py-3">{{ $dependent->full_name }}</td>
                        <td class="px-4 py-3">{{ $dependent->relationship ?? '-' }}</td>
                        <td class="px-4 py-3">{{ optional($dependent->date_of_birth)->format('Y-m-d') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $dependent->gender ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">No dependents added.</td>
                    </tr>
                @endforelse
            </x-table>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold">Beneficiaries</h3>
            <x-table :headers="['Name', 'Relationship', 'Allocation %']">
                @forelse ($employee->beneficiaries as $beneficiary)
                    <tr>
                        <td class="px-4 py-3">{{ $beneficiary->full_name }}</td>
                        <td class="px-4 py-3">{{ $beneficiary->relationship ?? '-' }}</td>
                        <td class="px-4 py-3">{{ number_format((float) $beneficiary->allocation_percent, 2) }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-slate-500">No beneficiaries added.</td>
                    </tr>
                @endforelse
            </x-table>
        </section>
    </div>
@endsection
