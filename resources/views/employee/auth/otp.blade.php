<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $roleLabel }} OTP Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.head-meta')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center justify-center p-6">
        <section class="w-full rounded-2xl bg-white p-8 shadow-sm">
            <a class="text-sm text-slate-600 hover:text-slate-900" href="{{ route('employee.login') }}">← Back to login</a>
            <h1 class="mt-4 text-2xl font-bold">{{ $roleLabel }} OTP Verification</h1>
            <p class="mt-1 text-sm text-slate-600">Enter the 6-digit OTP sent to your email.</p>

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

            <form method="POST" action="{{ $verifyRoute }}" class="mt-6 space-y-4">
                @csrf
                <x-form-field name="otp_code" label="OTP Code" :value="old('otp_code')" required />

                <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-700" type="submit">
                    Verify OTP
                </button>
            </form>

            <form method="POST" action="{{ $resendRoute }}" class="mt-3">
                @csrf
                <button
                    id="resend-otp-btn"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500"
                    type="submit"
                >
                    Resend OTP
                </button>
            </form>
        </section>
    </main>
    <script>
        (() => {
            const button = document.getElementById('resend-otp-btn');
            if (!button) return;

            let remaining = Number(@json(session('otp_cooldown_remaining', 0))) || 0;
            const defaultText = 'Resend OTP';

            const tick = () => {
                if (remaining > 0) {
                    button.disabled = true;
                    button.textContent = `Resend OTP in ${remaining}s`;
                    remaining -= 1;
                    setTimeout(tick, 1000);
                    return;
                }

                button.disabled = false;
                button.textContent = defaultText;
            };

            tick();
        })();
    </script>
</body>
</html>
