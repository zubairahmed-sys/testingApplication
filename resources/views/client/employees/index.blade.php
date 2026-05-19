@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Manage Employees'])

@section('title', 'Manage Employees')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('client.employees.index') }}" class="flex flex-wrap gap-2">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Search name or email"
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

    <p class="mb-3 text-xs text-slate-500">Employees are created and managed by Admin. You can view assigned employees and their form progress.</p>

    <x-table :headers="['Employee', 'Email', 'Active', 'Form Status', 'Actions']">
        @forelse ($employees as $employee)
            @php
                $statusCode = $employee->employeeForm?->status;
                $statusLabel = $employee->employeeForm?->enrollmentStatus?->label;
                $statusBadge = $employee->employeeForm?->enrollmentStatus?->badge_class;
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
                <td class="px-4 py-3">
                    <x-status-badge
                        :label="$employee->is_active ? 'Active' : 'Inactive'"
                        :badge-class="$employee->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                    />
                </td>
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
                <td colspan="5" class="px-4 py-6 text-center text-slate-500">No employees found.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
@endsection
