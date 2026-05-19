@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Edit Admin', 'user' => $user ?? null])

@section('title', 'Edit Admin')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <div class="flex items-center gap-3">
            @if ($admin->profile_image)
                <img
                    src="{{ asset($admin->profile_image) }}"
                    alt="Admin image"
                    class="h-14 w-14 rounded-full border border-slate-200 object-cover"
                >
            @else
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-lg font-semibold text-indigo-700">
                    {{ strtoupper(substr((string) $admin->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Edit Admin Account</h2>
                <p class="mt-0.5 text-sm text-slate-500">Leave password empty to keep the current password.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.admins.update', $admin) }}">
            @csrf
            @method('PUT')

            <x-form-field name="name" label="Full Name" :value="old('name', $admin->name)" required />
            <x-form-field name="email" label="Email Address" type="email" :value="old('email', $admin->email)" required />

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">
                    New Password <span class="text-slate-400">(optional)</span>
                </label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500"
                    autocomplete="new-password"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password_confirmation">
                    Confirm New Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500"
                    autocomplete="new-password"
                >
            </div>

            <div class="flex items-center gap-3">
                <label class="text-sm font-medium text-slate-700">Status</label>
                <label class="flex cursor-pointer items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600"
                        {{ old('is_active', $admin->is_active) ? 'checked' : '' }}
                        @if ($admin->id === auth('admin')->id()) disabled @endif
                    >
                    <span class="text-sm text-slate-600">Active</span>
                </label>
                @if ($admin->id === auth('admin')->id())
                    <span class="text-xs text-slate-400">(Cannot deactivate your own account)</span>
                @endif
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Update Admin
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50"
                   href="{{ route('admin.admins.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
