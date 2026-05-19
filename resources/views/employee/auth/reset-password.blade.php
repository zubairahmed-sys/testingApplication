<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.head-meta')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center justify-center p-6">
        <section class="w-full rounded-2xl bg-white p-8 shadow-sm">
            @include('partials.auth-brand')
            <a class="text-sm text-slate-600 hover:text-slate-900" href="{{ route('employee.login') }}">← Back to login</a>
            <h1 class="mt-4 text-2xl font-bold">Reset Password</h1>

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('employee.password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="link_email" value="{{ $email }}">

                <div>
                    <label class="mb-1 block text-sm font-medium" for="reset-email-employee">Employee Email</label>
                    <input
                        class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-slate-600"
                        id="reset-email-employee"
                        type="email"
                        value="{{ $email }}"
                        readonly
                    >
                </div>
                <x-form-field name="password" label="New Password" type="password" required />
                <x-form-field name="password_confirmation" label="Confirm Password" type="password" required />

                <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-700" type="submit">
                    Reset Password
                </button>
            </form>
        </section>
    </main>
</body>
</html>
