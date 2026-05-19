@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Benefit Categories', 'user' => $user ?? null])

@section('title', 'Benefit Categories')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <p class="text-sm text-slate-600">Categories used when creating or editing plans (e.g. Medical, Dental, Vision).</p>
        <a class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" href="{{ route('admin.benefit-categories.create') }}">
            Add Category
        </a>
    </div>

    @if (session('error'))
        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <x-table :headers="['Code', 'Name', 'Description', 'Plans', 'Status', 'Actions']">
        @forelse ($categories as $category)
            <tr>
                <td class="px-4 py-3 font-mono text-sm">{{ $category->code }}</td>
                <td class="px-4 py-3">{{ $category->name }}</td>
                <td class="px-4 py-3 text-sm text-slate-600">{{ Str::limit($category->description, 40) ?? '—' }}</td>
                <td class="px-4 py-3">{{ $category->plans_count ?? 0 }}</td>
                <td class="px-4 py-3">
                    <x-status-badge
                        :label="$category->is_active ? 'Active' : 'Inactive'"
                        :badge-class="$category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                    />
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-50"
                           href="{{ route('admin.benefit-categories.edit', $category) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.benefit-categories.destroy', $category) }}" class="js-confirm-action inline"
                              data-confirm-title="Delete this category?"
                              data-confirm-message="Plans using this category must be updated first."
                              data-confirm-button="Delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-600 hover:bg-rose-50">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="px-4 py-3 text-slate-500" colspan="6">No categories yet. Add one to use when creating plans.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">{{ $categories->links() }}</div>

    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
            <h3 id="confirm-modal-title" class="text-lg font-semibold text-slate-900">Confirm action</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-slate-600">Are you sure?</p>
            <div class="mt-5 flex justify-end gap-2">
                <button id="confirm-cancel" type="button" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Cancel</button>
                <button id="confirm-submit" type="button" class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-2 text-sm text-rose-700 hover:bg-rose-100">Confirm</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const cancelBtn = document.getElementById('confirm-cancel');
            const submitBtn = document.getElementById('confirm-submit');
            let pendingForm = null;
            document.querySelectorAll('.js-confirm-action').forEach((form) => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    pendingForm = form;
                    modal.querySelector('#confirm-modal-title').textContent = form.dataset.confirmTitle || 'Confirm';
                    modal.querySelector('#confirm-modal-message').textContent = form.dataset.confirmMessage || 'Are you sure?';
                    submitBtn.textContent = form.dataset.confirmButton || 'Confirm';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });
            const closeModal = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); pendingForm = null; };
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            submitBtn.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
        })();
    </script>
@endsection
