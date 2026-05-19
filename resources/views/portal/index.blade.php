<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome – MEMS Benefits Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.head-meta')
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 text-slate-900">

    <main class="mx-auto flex min-h-screen max-w-5xl flex-col items-center justify-center p-6">

        {{-- Header --}}
        <div class="mb-10 text-center">
            <div class="mb-6 flex justify-center">
                <img src="{{ asset('images/meza-logo.png') }}" alt="MEMS Benefits" class="h-16 w-auto object-contain">
            </div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900">Welcome to MEMS Benefits</h1>
            <p class="mt-3 text-lg font-medium text-slate-600">Your all-in-one employee benefits management platform.</p>
            <p class="mx-auto mt-2 max-w-xl text-sm text-slate-500">
                MEMS streamlines benefits enrollment, plan administration, and employee management —
                giving every stakeholder a dedicated workspace tailored to their role.
                Select your portal below to get started.
            </p>
            <div class="mt-5 flex flex-wrap justify-center gap-4 text-xs text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    Role-based access
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    Benefits enrollment &amp; tracking
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    Real-time plan management
                </span>
            </div>
        </div>

        {{-- Role cards --}}
        <div class="grid w-full gap-5 sm:grid-cols-3">

            {{-- Admin --}}
            <a href="{{ route('admin.login') }}"
               class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-400 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 transition group-hover:bg-indigo-100">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Admin</h2>
                <p class="mt-1 flex-1 text-sm text-slate-500">Manage clients, plans, benefit categories, and platform-wide settings.</p>
                <span class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 group-hover:underline">
                    Sign in &rarr;
                </span>
            </a>

            {{-- Client --}}
            <a href="{{ route('client.login') }}"
               class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-400 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 transition group-hover:bg-emerald-100">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Client</h2>
                <p class="mt-1 flex-1 text-sm text-slate-500">Oversee employees, review enrollment status, and manage company benefit plans.</p>
                <span class="mt-4 inline-flex items-center text-sm font-medium text-emerald-600 group-hover:underline">
                    Sign in &rarr;
                </span>
            </a>

            {{-- Employee --}}
            <a href="{{ route('employee.login') }}"
               class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-sky-400 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 transition group-hover:bg-sky-100">
                    <svg class="h-5 w-5 text-sky-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Employee</h2>
                <p class="mt-1 flex-1 text-sm text-slate-500">Enroll in benefits, compare plans, and manage your personal coverage details.</p>
                <span class="mt-4 inline-flex items-center text-sm font-medium text-sky-600 group-hover:underline">
                    Sign in &rarr;
                </span>
            </a>

        </div>

        <p class="mt-10 text-xs text-slate-400">&copy; {{ date('Y') }} MEMS Benefits. All rights reserved.</p>
    </main>

</body>
</html>
