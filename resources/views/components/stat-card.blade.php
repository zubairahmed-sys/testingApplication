@props(['label', 'value', 'hint' => null, 'iconBg' => 'bg-primary/10', 'iconColor' => 'text-primary'])

<div class="rounded-card bg-white p-5 shadow-card transition-all duration-200 hover:-translate-y-0.5 hover:shadow-card-hover {{ $attributes->get('class') }}">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1">
            <p class="text-sm font-medium text-muted">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold text-navy">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-muted">{{ $hint }}</p>
            @endif
        </div>
        @if(isset($icon))
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full [&_svg]:h-6 [&_svg]:w-6 {{ $iconBg }} {{ $iconColor }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>
