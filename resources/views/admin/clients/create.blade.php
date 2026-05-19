@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Create Client', 'user' => $user ?? null])

@section('title', 'Create Client')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">New Client Account</h2>
        <p class="mt-1 text-sm text-slate-600">Create a client login.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.clients.store') }}">
            @csrf
            <x-form-field name="name" label="Client Name" :value="old('name')" required />
            <x-form-field name="email" label="Email" type="email" :value="old('email')" required />
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Password (optional)</label>
                <input type="password" name="password" id="password" class="w-full rounded-lg border border-slate-300 px-3 py-2" autocomplete="new-password">
                <p class="mt-1 text-xs text-slate-500">A random password is generated and sent, if left empty.</p>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <h3 class="text-sm font-semibold text-slate-800">Open enrollment (optional)</h3>
                <p class="mt-1 text-xs text-slate-600">When both start and end dates are set, employees may submit the enrollment form only during this period. Leave both empty to use status-based rules only.</p>
                <div class="mt-3 grid gap-3 md:grid-cols-3">
                    <x-form-field name="enrollment_opens_on" label="Opens on" type="date" :value="old('enrollment_opens_on')" />
                    <x-form-field name="enrollment_closes_on" label="Closes on" type="date" :value="old('enrollment_closes_on')" />
                    <x-form-field name="coverage_effective_date" label="Coverage effective" type="date" :value="old('coverage_effective_date')" />
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Save Client
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.clients.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
