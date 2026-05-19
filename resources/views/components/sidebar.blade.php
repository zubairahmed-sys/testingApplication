@props(['role' => 'admin'])

@php
    $dashboardRoute = match($role) {
        'admin' => route('admin.dashboard'),
        'client' => route('client.dashboard'),
        'employee' => route('employee.dashboard'),
        default => route('admin.dashboard'),
    };
@endphp

{{-- Backdrop for mobile sidebar --}}
<div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-navy/30 opacity-0 backdrop-blur-sm transition-opacity duration-200 pointer-events-none md:hidden" aria-hidden="true"></div>

{{-- Sidebar: dark primary background, white text --}}
<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-primary p-5 shadow-[4px_0_24px_rgba(0,0,0,0.08)] transition-transform duration-200 ease-out -translate-x-full md:translate-x-0 md:static md:block" aria-label="Main navigation">
    <div class="flex items-center justify-between md:block">
        <a class="block outline-none ring-white/40 focus-visible:rounded-lg focus-visible:ring-2" href="{{ $dashboardRoute }}">
            <x-app-logo variant="sidebar" />
        </a>
        <button type="button" id="sidebar-close" class="rounded-xl p-2 text-white/80 hover:bg-white/10 hover:text-white md:hidden" aria-label="Close menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <p class="mt-1 text-xs font-medium uppercase tracking-wider text-white/70">{{ ucfirst($role) }}</p>

    <div class="mt-6 space-y-1 sidebar-nav">
        @includeIf('partials.navigation.' . $role)
    </div>
</aside>
