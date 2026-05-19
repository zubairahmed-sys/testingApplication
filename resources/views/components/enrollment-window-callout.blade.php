@props([
    'window' => null,
])

@php
    /** @var \App\Services\ClientEnrollmentWindow|null $window */
    $labels = $window?->labelsForDisplay() ?? [];
    $hasAnyDate = ($labels['opens_on'] ?? null) || ($labels['closes_on'] ?? null) || ($labels['coverage_effective'] ?? null);
@endphp

@if ($window && $hasAnyDate)
    @php
        $phase = $window->configured ? $window->phase : 'none';
        $wrapperClass = match ($phase) {
            'after' => 'rounded-lg border border-slate-300 bg-slate-100 p-4 text-sm text-slate-800',
            'before' => 'rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950',
            default => 'rounded-lg border border-indigo-200 bg-indigo-50 p-4 text-sm text-indigo-900',
        };
    @endphp

    <div {{ $attributes->merge(['class' => $wrapperClass]) }}>
        @if ($phase === 'after')
            <p class="font-medium text-slate-900">Enrollment closed</p>
            <p class="mt-1 text-slate-700">
                The open enrollment period for your company has ended.
                @if (!empty($labels['closes_on']))
                    Enrollment closed on {{ $labels['closes_on'] }}.
                @endif
            </p>
            @if (!empty($labels['coverage_effective']))
                <p class="mt-2 text-slate-700">
                    Coverage effective date: <span class="font-medium">{{ $labels['coverage_effective'] }}</span>
                </p>
            @endif
        @elseif ($phase === 'before')
            <p class="font-medium text-amber-950">Enrollment not yet open</p>
            <p class="mt-1 text-amber-900">
                @if (!empty($labels['opens_on']) && !empty($labels['closes_on']))
                    Open enrollment runs {{ $labels['opens_on'] }} – {{ $labels['closes_on'] }}.
                @elseif (!empty($labels['opens_on']))
                    Open enrollment begins {{ $labels['opens_on'] }}.
                @endif
                @if (!empty($labels['coverage_effective']))
                    <span class="mt-1 block">Coverage effective: {{ $labels['coverage_effective'] }}.</span>
                @endif
            </p>
        @elseif ($phase === 'open')
            <p class="font-medium">Open enrollment</p>
            <p class="mt-1 text-indigo-800">
                @if (!empty($labels['opens_on']) && !empty($labels['closes_on']))
                    {{ $labels['opens_on'] }} – {{ $labels['closes_on'] }}
                @elseif (!empty($labels['opens_on']))
                    Opens {{ $labels['opens_on'] }}
                @elseif (!empty($labels['closes_on']))
                    Closes {{ $labels['closes_on'] }}
                @endif
                @if (!empty($labels['coverage_effective']))
                    <span class="mt-1 block sm:mt-0 sm:inline">
                        · Coverage effective: {{ $labels['coverage_effective'] }}
                    </span>
                @endif
            </p>
            <p class="mt-1 text-xs text-indigo-700">You may submit your enrollment during this period.</p>
        @else
            {{-- Window not fully configured; optional coverage-only hint --}}
            @if (!empty($labels['coverage_effective']))
                <p class="font-medium text-indigo-900">Coverage</p>
                <p class="mt-1 text-indigo-800">Coverage effective: {{ $labels['coverage_effective'] }}</p>
            @endif
        @endif
    </div>
@endif
