<nav class="space-y-1" aria-label="Admin menu">
    <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
        <x-slot:icon>@include('partials.icons.dashboard')</x-slot>
        Dashboard
    </x-nav-link>
    <x-nav-link href="{{ route('admin.admins.index') }}" :active="request()->routeIs('admin.admins.*')">
        <x-slot:icon>@include('partials.icons.user')</x-slot>
        Manage Admins
    </x-nav-link>
    <x-nav-link href="{{ route('admin.clients.index') }}" :active="request()->routeIs('admin.clients.*')">
        <x-slot:icon>@include('partials.icons.building')</x-slot>
        Manage Clients
    </x-nav-link>
    <x-nav-link href="{{ route('admin.employees.index') }}" :active="request()->routeIs('admin.employees.*')">
        <x-slot:icon>@include('partials.icons.users')</x-slot>
        Manage Employees
    </x-nav-link>
    @php
        $plansDropdownActive =
            request()->routeIs('admin.plans.*') ||
            request()->routeIs('admin.benefit-categories.*') ||
            request()->routeIs('admin.coverage-tiers.*');
    @endphp
    <details class="group/details" {{ $plansDropdownActive ? 'open' : '' }}>
        <summary
            class="sidebar-nav-link relative flex cursor-pointer list-none items-center gap-3 rounded-xl py-2.5 pl-3 pr-5 transition-colors {{ $plansDropdownActive ? 'bg-[#FAF9F7] text-navy hover:bg-[#FAF9F7]' : 'text-white hover:bg-white/10' }} [&::-webkit-details-marker]:hidden">
            <span class="shrink-0 {{ $plansDropdownActive ? 'text-navy' : 'text-white' }}"
                aria-hidden="true">@include('partials.icons.briefcase')</span>
            <span class="min-w-0 truncate {{ $plansDropdownActive ? 'font-bold text-navy' : 'text-white' }}">Manage
                Plans</span>
            <span
                class="ml-auto shrink-0 {{ $plansDropdownActive ? 'text-navy' : 'text-white/80' }} transition-transform group-open/details:rotate-180"
                aria-hidden="true">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </span>
        </summary>
        <ul class="mt-1 space-y-0.5 pl-3" role="list">
            <li>
                <x-nav-link href="{{ route('admin.plans.index') }}" :active="request()->routeIs('admin.plans.*')" class="pl-3">
                    <x-slot:icon>@include('partials.icons.briefcase')</x-slot>
                    Plans
                </x-nav-link>
            </li>
            <li>
                <x-nav-link href="{{ route('admin.benefit-categories.index') }}" :active="request()->routeIs('admin.benefit-categories.*')" class="pl-3">
                    <x-slot:icon>@include('partials.icons.squares')</x-slot>
                    Benefit Categories
                </x-nav-link>
            </li>
            <li>
                <x-nav-link href="{{ route('admin.coverage-tiers.index') }}" :active="request()->routeIs('admin.coverage-tiers.*')" class="pl-3">
                    <x-slot:icon>@include('partials.icons.layers')</x-slot>
                    Coverage Tiers
                </x-nav-link>
            </li>
        </ul>
    </details>
    <x-nav-link href="{{ route('admin.enrollments.status') }}" :active="request()->routeIs('admin.enrollments.*')">
        <x-slot:icon>@include('partials.icons.clipboard')</x-slot>
        Enrollment Status
    </x-nav-link>
    <x-nav-link href="{{ route('admin.exports.index') }}" :active="request()->routeIs('admin.exports.*')">
        <x-slot:icon>@include('partials.icons.arrow-down-tray')</x-slot>
        Exports
    </x-nav-link>
    <x-nav-link href="{{ route('admin.audit.index') }}" :active="request()->routeIs('admin.audit.*')">
        <x-slot:icon>@include('partials.icons.document-check')</x-slot>
        Audit Logs
    </x-nav-link>
    <x-nav-link href="{{ route('admin.profile.edit') }}" :active="request()->routeIs('admin.profile.*')">
        <x-slot:icon>@include('partials.icons.user')</x-slot>
        My Profile
    </x-nav-link>
    <form method="POST" action="{{ route('admin.logout') }}" class="pt-2">
        @csrf
        <button type="submit"
            class="flex w-full items-center gap-3 rounded-xl bg-[#FAF9F7] px-3 py-2.5 text-left font-medium text-navy transition-colors hover:bg-[#FAF9F7] hover:text-red-600">
            @include('partials.icons.logout')
            Logout
        </button>
    </form>
</nav>
