@extends('layouts.app', ['roleKey' => 'admin', 'roleLabel' => 'Admin', 'pageTitle' => 'Client Details', 'user' => $user])

@section('title', 'Client Details')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            @if ($client->profile_image)
                <img
                    src="{{ asset($client->profile_image) }}"
                    alt="Client image"
                    class="h-14 w-14 rounded-full border border-slate-200 object-cover"
                >
            @else
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold text-slate-600">
                    {{ strtoupper(substr((string) $client->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-lg font-semibold">{{ $client->name }}</h2>
                <p class="text-sm text-slate-600">{{ $client->email }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.clients.edit', $client) }}">
                Edit client
            </a>
            <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.clients.index') }}">
                Back to Clients
            </a>
        </div>
    </div>

    <div class="mb-4 grid gap-4 md:grid-cols-3">
        <x-stat-card label="Assigned Plans" :value="$activeAssignedPlans->count()" hint="Active plans assigned to this client." />
        <x-stat-card label="Employees" :value="$employees->count()" hint="Employees currently linked to this client." />
        <x-stat-card
            label="Submitted/Approved Forms"
            :value="$employees->filter(fn($employee) => in_array($employee->employeeForm?->status, ['submitted', 'approved'], true))->count()"
            hint="Employee forms submitted or approved."
        />
    </div>

    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
        <h3 class="text-base font-semibold">Client Profile</h3>
        <dl class="mt-4 grid gap-2 text-sm md:grid-cols-2">
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Role</dt>
                <dd>{{ ucfirst($client->role) }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Status</dt>
                <dd>{{ $client->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div class="flex justify-between gap-4 md:col-span-2">
                <dt class="text-slate-500">Open enrollment</dt>
                <dd class="text-right">
                    @if ($client->enrollment_opens_on && $client->enrollment_closes_on)
                        {{ $client->enrollment_opens_on->format('M j, Y') }} – {{ $client->enrollment_closes_on->format('M j, Y') }}
                    @else
                        <span class="text-slate-400">Not configured (status-only)</span>
                    @endif
                </dd>
            </div>
            @if ($client->coverage_effective_date)
                <div class="flex justify-between gap-4 md:col-span-2">
                    <dt class="text-slate-500">Coverage effective</dt>
                    <dd>{{ $client->coverage_effective_date->format('M j, Y') }}</dd>
                </div>
            @endif
            {{--
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">City</dt>
                <dd>{{ $client->city ?? '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">State</dt>
                <dd>{{ $client->state ?? '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">ZIP</dt>
                <dd>{{ $client->zip ?? '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Gender</dt>
                <dd>{{ $client->gender ?? '-' }}</dd>
            </div>
            --}}
        </dl>
    </div>

    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-base font-semibold">Assigned Plans</h3>
            <a class="rounded border border-indigo-300 px-3 py-1 text-xs text-indigo-700 hover:bg-indigo-50" href="{{ route('admin.clients.assign-plans.edit', $client) }}">
                Manage Assignments
            </a>
        </div>

        <x-table :headers="['Plan', 'Category', 'Provider', 'Status']">
            @forelse ($client->assignedPlans as $plan)
                <tr>
                    <td class="px-4 py-3">{{ $plan->name }}</td>
                    <td class="px-4 py-3">{{ $plan->benefitCategory?->name ?? $plan->category ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $plan->provider ?? 'N/A' }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge
                            :label="$plan->pivot?->is_active ? 'Active' : 'Inactive'"
                            :badge-class="$plan->pivot?->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">No plans assigned yet.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <h3 class="mb-3 text-base font-semibold">Employees</h3>
        <x-table :headers="['Employee', 'Email', 'Form Status', 'Actions']">
            @forelse ($employees as $employee)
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
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50" href="{{ route('admin.employees.show', $employee) }}">
                            View Employee
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">No employees linked to this client.</td>
                </tr>
            @endforelse
        </x-table>
    </div>
@endsection
