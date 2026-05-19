@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'New Coverage Tier', 'user' => $user ?? null])

@section('title', 'New Coverage Tier')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">New Coverage Tier</h2>
        <p class="mt-1 text-sm text-slate-600">Add a tier that will appear when adding coverage to plans (e.g. Employee Only, EE + Family).</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.coverage-tiers.store') }}">
            @csrf
            <x-form-field name="code" label="Code (unique, e.g. employee_only)" :value="old('code')" required />
            <x-form-field name="name" label="Display name" :value="old('name')" required />
            <x-form-field name="sort_order" label="Sort order (0 = first)" type="number" :value="old('sort_order', '0')" />
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Active
            </label>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Save Tier</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.coverage-tiers.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
