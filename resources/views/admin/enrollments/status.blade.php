@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Enrollment Status', 'user' => $user ?? null])

@section('title', 'Enrollment Status')

@section('content')
    <form class="mb-6 rounded-card bg-white p-5 shadow-card" method="GET" action="{{ route('admin.enrollments.status') }}">
        <div class="grid gap-3 md:grid-cols-4">
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-navy" for="search">Search Employee</label>
                <input
                    id="search"
                    name="search"
                    type="text"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Name or email"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-navy placeholder-muted focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-navy" for="client_id">Client</label>
                <select id="client_id" name="client_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-navy focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Clients</option>
                    <option value="unassigned" @selected(($filters['client_id'] ?? '') === 'unassigned')>Unassigned</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) ($filters['client_id'] ?? '') === (string) $client->id)>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-navy" for="status">Status</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-navy focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->code }}" @selected(($filters['status'] ?? '') === $status->code)>
                            {{ $status->label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-2">
            <button class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-card transition-all hover:-translate-y-0.5 hover:shadow-card-hover" type="submit">
                Apply Filters
            </button>
            <a class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-muted transition-colors hover:bg-slate-50 hover:text-navy" href="{{ route('admin.enrollments.status') }}">
                Reset
            </a>
        </div>
    </form>

    <x-table :headers="['Client', 'Employee', 'Form Status', 'Submitted At', 'Notes', 'Actions']">
        @forelse ($employees as $employee)
            @php
                $form = $employee->employeeForm;
            @endphp
            <tr>
                <td class="font-medium text-navy">{{ $employee->employeeProfile?->client?->name ?? 'Unassigned' }}</td>
                <td>
                    <div class="font-medium text-navy">{{ $employee->name }}</div>
                    <div class="text-xs text-muted">{{ $employee->email }}</div>
                </td>
                <td>
                    <x-status-badge
                        :status="$form?->status ?? 'not_started'"
                        :label="$form?->enrollmentStatus?->label"
                        :badgeClass="$form?->enrollmentStatus?->badge_class"
                    />
                </td>
                <td class="text-navy">{{ $form?->submitted_at?->format('Y-m-d H:i') ?? '-' }}</td>
                <td class="text-sm text-muted">{{ $form?->notes ? \Illuminate\Support\Str::limit($form->notes, 45) : '-' }}</td>
                <td>
                    <a class="inline-block rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-navy transition-colors hover:bg-slate-50"
                       href="{{ route('admin.enrollments.edit', $employee) }}">
                        Manage Status
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-muted" colspan="6">No enrollment records found for selected filters.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
@endsection
