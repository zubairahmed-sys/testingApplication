<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MEMS Portal')</title>
    @include('partials.head-meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // primary: '#4318FF',
                        // primary: '#3A12B4',
                        primary: '#805b00',
                        navy: '#1B2559',
                        muted: '#A3AED0',
                        'bg-app': '#F4F7FE',
                        'topbar': '#FAF9F7',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        'card': '0px 20px 40px rgba(0, 0, 0, 0.05)',
                        'card-hover': '0px 24px 48px rgba(0, 0, 0, 0.08)',
                    },
                    borderRadius: {
                        'card': '24px',
                    },
                },
            },
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .glass { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
    </style>
</head>
<body class="min-h-screen bg-bg-app font-sans text-navy antialiased">
    @php
        $dashboardUrl = match ($roleKey ?? 'admin') {
            'admin' => route('admin.dashboard'),
            'client' => route('client.dashboard'),
            'employee' => route('employee.dashboard'),
            default => route('admin.dashboard'),
        };
    @endphp
    <div class="flex min-h-screen">
        <x-sidebar :role="$roleKey ?? 'admin'" />

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <x-topbar
                :title="$pageTitle ?? 'Dashboard'"
                :roleLabel="$roleLabel ?? 'User'"
                :user="$user ?? auth()->user()"
                :dashboard-url="$dashboardUrl"
            />

            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/90 p-3 text-sm text-emerald-800 shadow-card">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            var toggle = document.getElementById('sidebar-toggle');
            var closeBtn = document.getElementById('sidebar-close');
            if (!sidebar || !backdrop) return;

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('pointer-events-auto');
                backdrop.setAttribute('aria-hidden', 'false');
            }
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
                backdrop.classList.remove('pointer-events-auto');
                backdrop.setAttribute('aria-hidden', 'true');
            }

            if (toggle) toggle.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            document.querySelectorAll('.sidebar-nav a').forEach(function (link) {
                link.addEventListener('click', closeSidebar);
            });
        })();
    </script>
</body>
</html>
