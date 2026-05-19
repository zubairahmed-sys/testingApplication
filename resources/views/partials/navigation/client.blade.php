<nav class="space-y-1" aria-label="Client menu">
    <x-nav-link href="{{ route('client.dashboard') }}" :active="request()->routeIs('client.dashboard')">
        <x-slot:icon>@include('partials.icons.dashboard')</x-slot>
        Dashboard
    </x-nav-link>
    <x-nav-link href="{{ route('client.profile.edit') }}" :active="request()->routeIs('client.profile.*')">
        <x-slot:icon>@include('partials.icons.user')</x-slot>
        My Profile
    </x-nav-link>
    <x-nav-link href="{{ route('client.employees.index') }}" :active="request()->routeIs('client.employees.*')">
        <x-slot:icon>@include('partials.icons.users')</x-slot>
        Employees
    </x-nav-link>
    <x-nav-link href="{{ route('client.plans.index') }}" :active="request()->routeIs('client.plans.*')">
        <x-slot:icon>@include('partials.icons.briefcase')</x-slot>
        Assigned Plans
    </x-nav-link>
    <x-nav-link href="{{ route('client.forms.status') }}" :active="request()->routeIs('client.forms.*')">
        <x-slot:icon>@include('partials.icons.clipboard')</x-slot>
        Form Status
    </x-nav-link>
    <form method="POST" action="{{ route('client.logout') }}" class="pt-2">
        @csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-xl bg-[#FAF9F7] px-3 py-2.5 text-left font-medium text-navy transition-colors hover:bg-[#FAF9F7] hover:text-red-600">
            @include('partials.icons.logout')
            Logout
        </button>
    </form>
</nav>
