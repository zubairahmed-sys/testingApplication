@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Client Dashboard', 'user' => $user])

@section('title', 'Client Dashboard')

@section('content')
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="My Employees" :value="$metrics['employee_count'] ?? 0" hint="Employees linked to your company." />
        <x-stat-card label="Assigned Plans" :value="$metrics['assigned_plan_count'] ?? 0" hint="Active plans assigned by admin." />
        <x-stat-card label="Form Submission" :value="($metrics['submission_rate'] ?? 0) . '%'" hint="Submitted/approved employee forms." />
    </div>

    <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-base font-semibold">Employee Profiles</h3>
            <a href="{{ route('client.employees.index') }}" class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50">
                View All
            </a>
        </div>

        <x-table :headers="['Employee', 'Email', 'Status', 'Actions']">
            @forelse ($recentEmployees as $employee)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            @if ($employee->profile_image)
                                <img
                                    src="{{ asset($employee->profile_image) }}"
                                    alt="Employee image"
                                    class="h-8 w-8 rounded-full border border-slate-200 object-cover"
                                >
                            @else
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600">
                                    {{ strtoupper(substr((string) $employee->name, 0, 1)) }}
                                </div>
                            @endif
                            <span>{{ $employee->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $employee->email }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge
                            :status="$employee->employeeForm?->status ?? 'not_started'"
                            :label="$employee->employeeForm?->enrollmentStatus?->label"
                            :badgeClass="$employee->employeeForm?->enrollmentStatus?->badge_class"
                        />
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('client.forms.show', $employee) }}" class="rounded border border-slate-300 px-2 py-1 text-xs">
                            View Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">No employees assigned yet.</td>
                </tr>
            @endforelse
        </x-table>
    </div>
@endsection
