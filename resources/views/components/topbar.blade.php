@props(['title' => 'Dashboard', 'roleLabel' => 'User', 'user' => null, 'dashboardUrl' => null])

<header class="border-b border-slate-200/60 bg-topbar px-4 py-3 shadow-[0_2px_12px_rgba(0,0,0,0.04)] sm:px-6 sm:py-4">
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 flex-1 items-center gap-3">
            <button type="button" id="sidebar-toggle" class="shrink-0 rounded-xl p-2 text-navy transition-colors hover:bg-white/80 hover:text-primary md:hidden" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a
                href="{{ $dashboardUrl ?? url('/') }}"
                class="shrink-0 rounded-lg outline-none ring-primary/25 focus-visible:ring-2 md:hidden"
                aria-label="{{ config('branding.logo_alt') }} — Dashboard"
            >
                <x-app-logo variant="topbar" />
            </a>
            <div class="min-w-0">
                <h1 class="truncate text-lg font-bold text-navy sm:text-xl">{{ $title }}</h1>
                <p class="text-xs text-muted sm:text-sm">{{ $roleLabel }} Panel</p>
            </div>
        </div>

        {{-- <div class="hidden flex-1 max-w-xs lg:block">
            <label for="topbar-search" class="sr-only">Search</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                </span>
                <input type="search" id="topbar-search" name="q" placeholder="Search..." class="w-full rounded-full border-0 bg-white/90 py-2.5 pl-11 pr-4 text-sm text-navy placeholder-muted shadow-sm transition-colors focus:bg-white focus:ring-2 focus:ring-primary/20 focus:ring-offset-0" />
            </div>
        </div> --}}

        <div class="flex shrink-0 items-center gap-2 text-right text-sm sm:gap-3">
            @if ($user?->profile_image)
                <img
                    src="{{ asset($user->profile_image) }}"
                    alt="Profile image"
                    class="h-9 w-9 rounded-full border border-slate-200/80 object-cover shadow-sm sm:h-10 sm:w-10"
                >
            @else
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary sm:h-10 sm:w-10">
                    {{ strtoupper(substr((string) ($user?->name ?? 'U'), 0, 1)) }}
                </div>
            @endif
            <div class="hidden min-w-0 max-w-[120px] sm:block sm:max-w-[180px]">
                <p class="truncate font-semibold text-navy">{{ $user?->name ?? 'User' }}</p>
                <p class="truncate text-xs text-muted">{{ $user?->email ?? '-' }}</p>
            </div>
        </div>
    </div>
</header>
