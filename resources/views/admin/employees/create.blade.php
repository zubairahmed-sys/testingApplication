@extends('layouts.app', ['roleKey' => 'admin', 'roleLabel' => 'Admin', 'pageTitle' => 'Create Employee', 'user' => $user])

@section('title', 'Create Employee')

@section('content')
    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">New Employee Account</h2>
        <p class="mt-1 text-sm text-slate-600">Create employee access and assign to a client account.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.employees.store') }}">
            @csrf

            <div class="grid gap-4 md:grid-cols-2">
                <x-form-field name="name" label="Employee Name" :value="old('name')" required />
                <x-form-field name="email" label="Email" type="email" :value="old('email')" required />
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Temporary Password (optional)</label>
                    <input type="text" name="password" id="password" value="{{ old('password') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" autocomplete="new-password">
                    <p class="mt-1 text-xs text-slate-500">A random password is generated and sent, if left empty.</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium" for="client_user_id">Assign Client</label>
                    <select id="client_user_id" name="client_user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Unassigned</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected((string) old('client_user_id') === (string) $client->id)>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Save Employee
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.employees.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
