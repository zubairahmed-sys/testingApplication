@extends('layouts.app', ['roleKey' => 'admin', 'roleLabel' => 'Admin', 'pageTitle' => 'Edit Employee', 'user' => $user])

@section('title', 'Edit Employee')

@section('content')
    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Edit Employee Account</h2>
        <p class="mt-1 text-sm text-slate-600">Update employee access details and client assignment.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <x-form-field name="name" label="Employee Name" :value="old('name', $employee->name)" required />
                <x-form-field name="email" label="Email" type="email" :value="old('email', $employee->email)" required />
                <x-form-field name="password" label="New Password (optional)" type="text" />

                <div>
                    <label class="mb-1 block text-sm font-medium" for="client_user_id">Assign Client</label>
                    <select id="client_user_id" name="client_user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Unassigned</option>
                        @foreach ($clients as $client)
                            <option
                                value="{{ $client->id }}"
                                @selected((string) old('client_user_id', $employee->employeeProfile?->client_user_id) === (string) $client->id)
                            >
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Update Employee
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.employees.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
