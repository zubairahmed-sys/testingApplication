@props(['href', 'active' => false])

@php
    $iconClass = $active ? 'text-navy' : 'text-white';
    $textClass = $active ? 'font-bold text-navy' : 'text-white';
    $bgClass = $active ? 'bg-[#FAF9F7]' : '';
    $hoverClass = $active ? 'hover:bg-[#FAF9F7]' : 'hover:bg-white/10';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => "sidebar-nav-link relative flex items-center gap-3 rounded-xl py-2.5 pl-3 pr-5 transition-colors {$bgClass} {$hoverClass} {$textClass}"]) }}
>
    @if(isset($icon))
        <span class="shrink-0 {{ $iconClass }}" aria-hidden="true">{!! $icon !!}</span>
    @endif
    <span class="min-w-0 truncate">{{ $slot }}</span>
    @if ($active)
        <span class="absolute right-0 top-1/2 h-8 w-1.5 -translate-y-1/2 rounded-full bg-primary" aria-hidden="true"></span>
    @endif
</a>
