@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Add Admin', 'user' => $user ?? null])

@section('title', 'Add Admin')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold text-slate-900">New Admin Account</h2>
        <p class="mt-1 text-sm text-slate-600">
            The new admin will receive a welcome email with their login credentials.
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.admins.store') }}">
            @csrf

            <x-form-field name="name" label="Full Name" :value="old('name')" required />
            <x-form-field name="email" label="Email Address" type="email" :value="old('email')" required />

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">
                    Password <span class="text-slate-400">(optional)</span>
                </label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500"
                    autocomplete="new-password"
                >
                <p class="mt-1 text-xs text-slate-500">Leave empty to auto-generate a secure password.</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password_confirmation">
                    Confirm Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500"
                    autocomplete="new-password"
                >
            </div>

            <div class="rounded-lg border border-amber-100 bg-amber-50 p-3 text-xs text-amber-700">
                <strong>Note:</strong> This admin will have full access to the platform including
                managing clients, plans, employees, and other admins.
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Create Admin &amp; Send Email
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50"
                   href="{{ route('admin.admins.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
