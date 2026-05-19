@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Update Enrollment Status', 'user' => $user ?? null])

@section('title', 'Update Enrollment Status')

@section('content')
    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Update Enrollment Status</h2>
        <p class="mt-1 text-sm text-slate-600">
            {{ $employee->name }} ({{ $employee->email }}) ·
            Client: {{ $employee->employeeProfile?->client?->name ?? 'Unassigned' }}
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            class="mt-5 space-y-4 js-confirm-action"
            method="POST"
            action="{{ route('admin.enrollments.update', $employee) }}"
            data-confirm-title="Update enrollment status?"
            data-confirm-message="This will apply the selected status for {{ $employee->name }}."
            data-confirm-button="Save Status"
        >
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-medium" for="status">Form Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->code }}" @selected(old('status', $employee->employeeForm?->status ?? 'not_started') === $status->code)>
                            {{ $status->label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="notes">Notes / Reason (optional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="5"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none ring-blue-200 focus:ring"
                    placeholder="Add optional context for the selected status..."
                >{{ old('notes', $employee->employeeForm?->notes) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Save Status
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.enrollments.status') }}">
                    Back
                </a>
            </div>
        </form>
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
