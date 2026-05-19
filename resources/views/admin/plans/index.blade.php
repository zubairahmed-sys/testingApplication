@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Manage Plans', 'user' => $user ?? null])

@section('title', 'Manage Plans')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <p class="text-sm text-slate-600">Create and manage master benefit plans.</p>
        <div class="flex flex-wrap items-center gap-2">
            <a class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.benefit-categories.index') }}">Categories</a>
            <a class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.coverage-tiers.index') }}">Coverage Tiers</a>
            <a class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" href="{{ route('admin.plans.create') }}">
                Add Plan
            </a>
        </div>
    </div>

    <x-table :headers="['Name', 'Provider', 'Category', 'Monthly Cost', 'Status', 'Actions']">
        @forelse ($plans as $plan)
            <tr>
                <td class="px-4 py-3">{{ $plan->name }}</td>
                <td class="px-4 py-3">{{ $plan->provider ?? '-' }}</td>
                <td class="px-4 py-3">{{ $plan->benefitCategory?->name ?? $plan->category }}</td>
                <td class="px-4 py-3">${{ number_format((float) $plan->monthly_cost, 2) }}</td>
                <td class="px-4 py-3">
                    <x-status-badge :label="$plan->is_active ? 'Active' : 'Inactive'" :badgeClass="$plan->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'" />
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.plans.show', $plan) }}">
                            View
                        </a>
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.plans.edit', $plan) }}">
                            Edit
                        </a>
                        <form
                            method="POST"
                            action="{{ route('admin.plans.destroy', $plan) }}"
                            class="js-confirm-action"
                            data-confirm-title="Delete plan?"
                            data-confirm-message="This will permanently remove {{ $plan->name }}."
                            data-confirm-button="Delete Plan"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-600 hover:bg-rose-50" type="submit">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="px-4 py-3 text-slate-500" colspan="6">No plans found.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $plans->links() }}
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
                    class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-2 text-sm text-rose-700 hover:bg-rose-100"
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
