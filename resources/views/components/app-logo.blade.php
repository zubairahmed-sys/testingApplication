@props([
    'variant' => 'sidebar',
])

@php
    $alt = config('branding.logo_alt', 'Meza Benefits');
    $path = match ($variant) {
        'sidebar' => config('branding.logo_on_dark_path') ?: config('branding.logo_path'),
        default => config('branding.logo_path'),
    };
    $path = $path ? ltrim($path, '/') : null;
    $fullPath = $path ? public_path($path) : null;
    $exists = $path && $fullPath && is_file($fullPath);
    $url = $exists ? asset($path) : null;

    $classes = match ($variant) {
        'sidebar' => 'max-h-10 w-auto max-w-[220px] object-contain object-left',
        'topbar' => 'h-8 w-auto max-w-[160px] object-contain object-left',
        'login' => 'mx-auto h-12 w-auto max-w-[280px] object-contain sm:h-14',
        default => 'h-10 w-auto max-w-[220px] object-contain',
    };

    $fallbackClasses = match ($variant) {
        'sidebar', 'topbar' => 'font-bold text-lg tracking-tight text-white',
        'login' => 'text-center text-2xl font-bold tracking-tight text-slate-900',
        default => 'text-lg font-bold text-navy',
    };
@endphp

@if ($url)
    <img
        src="{{ $url }}"
        alt="{{ $alt }}"
        {{ $attributes->merge(['class' => $classes]) }}
        decoding="async"
    />
@else
    <span {{ $attributes->merge(['class' => $fallbackClasses]) }}>MEMS Portal</span>
@endif
