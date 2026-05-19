@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Manage Employees', 'user' => $user ?? null])

@section('title', 'Manage Employees')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-muted">Create and manage employee accounts from admin.</p>
        <a class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-card transition-all hover:-translate-y-0.5 hover:shadow-card-hover" href="{{ route('admin.employees.create') }}">
            Add Employee
        </a>
    </div>

    <form class="mb-6 rounded-card bg-white p-5 shadow-card" method="GET" action="{{ route('admin.employees.index') }}">
        <div class="grid gap-3 md:grid-cols-4">
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-navy" for="search">Search</label>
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
                <label class="mb-1 block text-sm font-medium text-navy" for="form_status">Form Status</label>
                <select id="form_status" name="form_status" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-navy focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->code }}" @selected(($filters['form_status'] ?? '') === $status->code)>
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
            <a class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-muted transition-colors hover:bg-slate-50 hover:text-navy" href="{{ route('admin.employees.index') }}">
                Reset
            </a>
        </div>
    </form>

    <x-table :headers="['Name', 'Email', 'Client', 'Form Status', 'Actions']">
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
                <td class="px-4 py-3">{{ $employee->employeeProfile?->client?->name ?? 'Unassigned' }}</td>
                <td class="px-4 py-3">
                    <x-status-badge
                        :status="$employee->employeeForm?->status ?? 'not_started'"
                        :label="$employee->employeeForm?->enrollmentStatus?->label"
                        :badgeClass="$employee->employeeForm?->enrollmentStatus?->badge_class"
                    />
                </td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-2">
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.employees.show', $employee) }}">
                            View
                        </a>
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.employees.edit', $employee) }}">
                            Edit
                        </a>
                        <form
                            method="POST"
                            action="{{ route('admin.employees.toggle-active', $employee) }}"
                            class="js-confirm-action"
                            data-confirm-title="{{ $employee->is_active ? 'Deactivate employee?' : 'Activate employee?' }}"
                            data-confirm-message="Are you sure you want to {{ $employee->is_active ? 'deactivate' : 'activate' }} {{ $employee->name }}?"
                            data-confirm-button="{{ $employee->is_active ? 'Deactivate' : 'Activate' }}"
                        >
                            @csrf
                            @method('PATCH')
                            <button class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50" type="submit">
                                {{ $employee->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form
                            method="POST"
                            action="{{ route('admin.employees.resend-invite', $employee) }}"
                            class="js-confirm-action"
                            data-confirm-title="Resend invite?"
                            data-confirm-message="A new temporary password will be generated and emailed to {{ $employee->name }}."
                            data-confirm-button="Resend Invite"
                        >
                            @csrf
                            <button class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50" type="submit">
                                Resend Invite
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="px-4 py-3 text-slate-500" colspan="5">No employees found for selected filters.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>

    <div
        id="confirm-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-modal-title"
    >
        <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
            <h3 id="confirm-modal-title" class="text-lg font-semibold text-slate-900">Confirm action</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-slate-600">Are you sure you want to continue?</p>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button
                    id="confirm-cancel"
                    type="button"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50"
                >
                    Cancel
                </button>
                <button
                    id="confirm-submit"
                    type="button"
                    class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-700 hover:bg-amber-100"
                >
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const titleEl = document.getElementById('confirm-modal-title');
            const messageEl = document.getElementById('confirm-modal-message');
            const cancelBtn = document.getElementById('confirm-cancel');
            const submitBtn = document.getElementById('confirm-submit');
            let pendingForm = null;

            document.querySelectorAll('.js-confirm-action').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    pendingForm = form;
                    titleEl.textContent = form.dataset.confirmTitle || 'Confirm action';
                    messageEl.textContent = form.dataset.confirmMessage || 'Are you sure you want to continue?';
                    submitBtn.textContent = form.dataset.confirmButton || 'Confirm';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
            };

            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            submitBtn.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.submit();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
@endsection
