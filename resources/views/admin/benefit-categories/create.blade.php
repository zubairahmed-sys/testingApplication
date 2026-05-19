@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'New Benefit Category', 'user' => $user ?? null])

@section('title', 'New Benefit Category')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">New Benefit Category</h2>
        <p class="mt-1 text-sm text-slate-600">Add a category that will appear in the plan create/edit form (e.g. Medical, Dental, 401K).</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.benefit-categories.store') }}">
            @csrf
            <x-form-field name="code" label="Code (unique, e.g. medical)" :value="old('code')" required />
            <x-form-field name="name" label="Display name" :value="old('name')" required />
            <div>
                <label class="mb-1 block text-sm font-medium" for="description">Description (optional)</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Active
            </label>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Save Category</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.benefit-categories.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
