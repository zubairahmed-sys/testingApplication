@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Employee Form Status'])

@section('title', 'Employee Form Status')

@section('content')
    <div class="mb-4 grid gap-4 md:grid-cols-4">
        <x-stat-card label="Total Employees" :value="$summary['total_employees'] ?? 0" hint="Employees under your account." />
        <x-stat-card label="Submitted/Approved" :value="$summary['submitted_employees'] ?? 0" hint="Employees who completed submission." />
        <x-stat-card label="Not Started" :value="$summary['not_started_employees'] ?? 0" hint="Employees yet to begin form." />
        <x-stat-card label="Submission Rate" :value="($summary['submission_rate'] ?? 0) . '%'" hint="Overall completion progress." />
    </div>

    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-4">
        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Progress by Status</h3>
        <div class="space-y-3">
            @forelse ($statusProgress as $item)
                <div>
                    <div class="mb-1 flex items-center justify-between gap-2 text-xs text-slate-600">
                        <a href="{{ route('client.forms.status', array_merge(request()->query(), ['status' => $item['code']])) }}" class="hover:underline">
                            {{ $item['label'] }}
                        </a>
                        <span>{{ $item['count'] }} ({{ $item['percent'] }}%)</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-slate-600" style="width: {{ $item['percent'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">No status configuration found.</p>
            @endforelse
        </div>
    </div>

    <div class="mb-4">
        <form method="GET" action="{{ route('client.forms.status') }}" class="flex flex-wrap gap-2">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Search employee"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->code }}" @selected(($filters['status'] ?? '') === $status->code)>
                        {{ $status->label }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white">
                Filter
            </button>
        </form>
    </div>

    <x-table :headers="['Employee', 'Email', 'Last Update', 'Status', 'Actions']">
        @forelse ($employees as $employee)
            @php
                $statusCode = $employee->employeeForm?->status ?? 'not_started';
                $statusLabel = $employee->employeeForm?->enrollmentStatus?->label ?? 'Not Started';
                $statusBadge = $employee->employeeForm?->enrollmentStatus?->badge_class ?? 'bg-slate-200 text-slate-700';
                $lastUpdate = $employee->employeeForm?->updated_at;
            @endphp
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
                <td class="px-4 py-3">{{ $lastUpdate ? $lastUpdate->format('Y-m-d H:i') : 'N/A' }}</td>
                <td class="px-4 py-3">
                    <x-status-badge :status="$statusCode" :label="$statusLabel" :badge-class="$statusBadge" />
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('client.forms.show', $employee) }}" class="rounded border border-slate-300 px-2 py-1 text-xs">
                        View Detail
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-slate-500">No employee records found.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
@endsection
