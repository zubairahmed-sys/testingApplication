@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Manage Admins', 'user' => $user ?? null])

@section('title', 'Manage Admins')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <p class="text-sm text-slate-600">Create and manage administrator accounts.</p>
        <a class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700"
           href="{{ route('admin.admins.create') }}">
            Add Admin
        </a>
    </div>

    @if (session('error'))
        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <x-table :headers="['Name', 'Email', 'Status', 'Actions']">
        @forelse ($admins as $admin)
            <tr>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        @if ($admin->profile_image)
                            <img
                                src="{{ asset($admin->profile_image) }}"
                                alt="Admin image"
                                class="h-8 w-8 rounded-full border border-slate-200 object-cover"
                            >
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">
                                {{ strtoupper(substr((string) $admin->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="font-medium text-slate-800">{{ $admin->name }}</span>
                        @if ($admin->id === auth('admin')->id())
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-500">You</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3 text-sm text-slate-600">{{ $admin->email }}</td>
                <td class="px-4 py-3">
                    <x-status-badge status="{{ $admin->is_active ? 'active' : 'inactive' }}" />
                </td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.admins.edit', $admin) }}">
                            Edit
                        </a>

                        {{-- Resend credentials --}}
                        <form
                            method="POST"
                            action="{{ route('admin.admins.resend-credentials', $admin) }}"
                            class="js-confirm-action"
                            data-confirm-title="Resend Credentials?"
                            data-confirm-message="This will reset {{ $admin->name }}'s password and send them a new credentials email."
                            data-confirm-button="Resend"
                        >
                            @csrf
                            <button type="submit"
                                class="rounded border border-indigo-300 px-3 py-1 text-xs text-indigo-700 hover:bg-indigo-50">
                                Resend Credentials
                            </button>
                        </form>

                        {{-- Delete (guarded by JS confirm) --}}
                        @if ($admin->id !== auth('admin')->id())
                            <form
                                method="POST"
                                action="{{ route('admin.admins.destroy', $admin) }}"
                                class="js-confirm-action"
                                data-confirm-title="Delete admin?"
                                data-confirm-message="This will permanently delete {{ $admin->name }}'s account. This cannot be undone."
                                data-confirm-button="Delete Admin"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-600 hover:bg-rose-50">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="px-4 py-3 text-slate-500" colspan="4">No admin accounts found.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $admins->links() }}
    </div>

    {{-- Confirm modal (same pattern as clients/index) --}}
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
                <button id="confirm-cancel" type="button"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">
                    Cancel
                </button>
                <button id="confirm-submit" type="button"
                    class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-2 text-sm text-rose-700 hover:bg-rose-100">
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal     = document.getElementById('confirm-modal');
            const titleEl   = document.getElementById('confirm-modal-title');
            const messageEl = document.getElementById('confirm-modal-message');
            const cancelBtn = document.getElementById('confirm-cancel');
            const submitBtn = document.getElementById('confirm-submit');
            let pendingForm = null;

            document.querySelectorAll('.js-confirm-action').forEach((form) => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    pendingForm         = form;
                    titleEl.textContent   = form.dataset.confirmTitle   || 'Confirm action';
                    messageEl.textContent = form.dataset.confirmMessage || 'Are you sure?';
                    submitBtn.textContent = form.dataset.confirmButton  || 'Confirm';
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
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            submitBtn.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>
@endsection
