@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Edit Employee'])

@section('title', 'Edit Employee')

@section('content')
    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <form method="POST" action="{{ route('client.employees.update', $employee) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">New Password (optional)</label>
                    <input type="text" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">
                    Update Employee
                </button>
                <a href="{{ route('client.employees.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
