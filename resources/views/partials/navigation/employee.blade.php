<nav class="space-y-1" aria-label="Employee menu">
    <x-nav-link href="{{ route('employee.dashboard') }}" :active="request()->routeIs('employee.dashboard')">
        <x-slot:icon>@include('partials.icons.dashboard')</x-slot>
        Dashboard
    </x-nav-link>
    <x-nav-link href="{{ route('employee.profile.index') }}" :active="request()->routeIs('employee.profile.*')">
        <x-slot:icon>@include('partials.icons.user')</x-slot>
        My Profile
    </x-nav-link>
    <x-nav-link href="{{ route('employee.enrollment.form') }}" :active="request()->routeIs('employee.enrollment.*') || request()->routeIs('employee.plans.compare')">
        <x-slot:icon>@include('partials.icons.document')</x-slot>
        Enrollment
    </x-nav-link>
    <form method="POST" action="{{ route('employee.logout') }}" class="pt-2">
        @csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-xl bg-[#FAF9F7] px-3 py-2.5 text-left font-medium text-navy transition-colors hover:bg-[#FAF9F7] hover:text-red-600">
            @include('partials.icons.logout')
            Logout
        </button>
    </form>
</nav>
