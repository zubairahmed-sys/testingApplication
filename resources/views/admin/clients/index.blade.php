@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Manage Clients', 'user' => $user ?? null])

@section('title', 'Manage Clients')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <p class="text-sm text-slate-600">Create and manage client login accounts.</p>
        <a class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" href="{{ route('admin.clients.create') }}">
            Add Client
        </a>
    </div>

    <x-table :headers="['Name', 'Email', 'Role', 'Actions']">
        @forelse ($clients as $client)
            <tr>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        @if ($client->profile_image)
                            <img
                                src="{{ asset($client->profile_image) }}"
                                alt="Client image"
                                class="h-8 w-8 rounded-full border border-slate-200 object-cover"
                            >
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600">
                                {{ strtoupper(substr((string) $client->name, 0, 1)) }}
                            </div>
                        @endif
                        <span>{{ $client->name }}</span>
                    </div>
                </td>
                <td class="px-4 py-3">{{ $client->email }}</td>
                <td class="px-4 py-3"><x-status-badge status="{{ $client->role }}" /></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                            href="{{ route('admin.clients.show', $client) }}">
                            View
                        </a>
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                            href="{{ route('admin.clients.edit', $client) }}">
                            Edit
                        </a>
                        <a class="rounded border border-indigo-300 px-3 py-1 text-xs text-indigo-700 hover:bg-indigo-50"
                            href="{{ route('admin.clients.assign-plans.edit', $client) }}">
                            Assign Plans
                        </a>
                        <form
                            method="POST"
                            action="{{ route('admin.clients.destroy', $client) }}"
                            class="js-confirm-action"
                            data-confirm-title="Delete client?"
                            data-confirm-message="This will permanently remove {{ $client->name }} and related records."
                            data-confirm-button="Delete Client"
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
                <td class="px-4 py-3 text-slate-500" colspan="4">No clients found.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $clients->links() }}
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
