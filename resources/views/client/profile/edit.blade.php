@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'My Profile', 'user' => $user])

@section('title', 'My Profile')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Client Profile</h2>
        <p class="mt-1 text-sm text-slate-600">Update your account details and password.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <x-form-field name="name" label="Full Name" :value="old('name', $user->name)" required />
            <x-form-field name="email" label="Email" type="email" :value="old('email', $user->email)" required />

            <div class="rounded-lg border border-dashed border-slate-300 p-3">
                <p class="text-sm font-medium text-slate-700">Profile Image</p>
                @if ($user->profile_image)
                    <img
                        src="{{ asset($user->profile_image) }}"
                        alt="Client profile image"
                        class="mt-2 h-16 w-16 rounded-full border border-slate-200 object-cover"
                    >
                @endif
                <input class="mt-3 w-full text-sm" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp,.gif">
                <p class="mt-1 text-xs text-slate-500">Stored in `public/uploads/profiles`.</p>
            </div>

            <hr class="my-3 border-slate-200">
            <p class="text-sm font-medium text-slate-700">Change Password (optional)</p>

            <x-form-field name="current_password" label="Current Password" type="password" />
            <x-form-field name="password" label="New Password" type="password" />
            <x-form-field name="password_confirmation" label="Confirm New Password" type="password" />

            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                Save Profile
            </button>
        </form>
    </div>
@endsection
