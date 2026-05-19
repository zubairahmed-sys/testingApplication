<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.head-meta')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center justify-center p-6">
        <section class="w-full rounded-2xl bg-white p-8 shadow-sm">
            @include('partials.auth-brand')
            <a class="text-sm text-slate-600 hover:text-slate-900" href="{{ route('employee.login') }}">← Back to login</a>
            <h1 class="mt-4 text-2xl font-bold">Forgot Password</h1>
            <p class="mt-1 text-sm text-slate-600">Enter your employee email to receive a reset link.</p>

            @if (session('status'))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('employee.password.email') }}" class="mt-6 space-y-4">
                @csrf
                <x-form-field name="email" label="Employee Email" type="email" :value="old('email')" required />
                <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-700" type="submit">
                    Send Reset Link
                </button>
            </form>
        </section>
    </main>
</body>
</html>
