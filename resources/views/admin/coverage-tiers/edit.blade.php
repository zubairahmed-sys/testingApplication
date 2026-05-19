@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Edit Coverage Tier', 'user' => $user ?? null])

@section('title', 'Edit Coverage Tier')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Edit Coverage Tier</h2>
        <p class="mt-1 text-sm text-slate-600">Update code, name, sort order, and status.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.coverage-tiers.update', $tier) }}">
            @csrf
            @method('PUT')
            <x-form-field name="code" label="Code (unique)" :value="old('code', $tier->code)" required />
            <x-form-field name="name" label="Display name" :value="old('name', $tier->name)" required />
            <x-form-field name="sort_order" label="Sort order" type="number" :value="old('sort_order', $tier->sort_order)" />
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tier->is_active))>
                Active
            </label>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Update Tier</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.coverage-tiers.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
