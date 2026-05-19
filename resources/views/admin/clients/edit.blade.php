@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Edit Client', 'user' => $user ?? null])

@section('title', 'Edit Client')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <div class="flex items-center gap-3">
            @if ($client->profile_image)
                <img
                    src="{{ asset($client->profile_image) }}"
                    alt="Client image"
                    class="h-14 w-14 rounded-full border border-slate-200 object-cover"
                >
            @else
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold text-slate-600">
                    {{ strtoupper(substr((string) $client->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-lg font-semibold">Edit Client Account</h2>
                <p class="mt-1 text-sm text-slate-600">Update account details. Leave password empty to keep current password.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.clients.update', $client) }}">
            @csrf
            @method('PUT')
            <x-form-field name="name" label="Client Name" :value="old('name', $client->name)" required />
            <x-form-field name="email" label="Email" type="email" :value="old('email', $client->email)" required />
            <x-form-field name="password" label="New Password (optional)" type="password" />

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <h3 class="text-sm font-semibold text-slate-800">Open enrollment (optional)</h3>
                <p class="mt-1 text-xs text-slate-600">When both start and end dates are set, employees may submit the enrollment form only during this period. Leave both empty to use status-based rules only.</p>
                <div class="mt-3 grid gap-3 md:grid-cols-3">
                    <x-form-field name="enrollment_opens_on" label="Opens on" type="date" :value="old('enrollment_opens_on', $client->enrollment_opens_on?->format('Y-m-d'))" />
                    <x-form-field name="enrollment_closes_on" label="Closes on" type="date" :value="old('enrollment_closes_on', $client->enrollment_closes_on?->format('Y-m-d'))" />
                    <x-form-field name="coverage_effective_date" label="Coverage effective" type="date" :value="old('coverage_effective_date', $client->coverage_effective_date?->format('Y-m-d'))" />
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Update Client
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.clients.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
