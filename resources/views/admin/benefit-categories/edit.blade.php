@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Edit Benefit Category', 'user' => $user ?? null])

@section('title', 'Edit Benefit Category')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Edit Benefit Category</h2>
        <p class="mt-1 text-sm text-slate-600">Update code, name, and status.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.benefit-categories.update', $category) }}">
            @csrf
            @method('PUT')
            <x-form-field name="code" label="Code (unique)" :value="old('code', $category->code)" required />
            <x-form-field name="name" label="Display name" :value="old('name', $category->name)" required />
            <div>
                <label class="mb-1 block text-sm font-medium" for="description">Description (optional)</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $category->description) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
                Active
            </label>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Update Category</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.benefit-categories.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
