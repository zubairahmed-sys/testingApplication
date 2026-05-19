@props(['status' => null, 'label' => null, 'badgeClass' => null])

@php
    $resolvedLabel = $label ?? ($status ? ucwords(str_replace('_', ' ', (string) $status)) : 'N/A');

    $colorMap = [
        'active'     => 'bg-emerald-100 text-emerald-700',
        'inactive'   => 'bg-rose-100 text-rose-600',
        'admin'      => 'bg-indigo-100 text-indigo-700',
        'client'     => 'bg-sky-100 text-sky-700',
        'employee'   => 'bg-amber-100 text-amber-700',
        'pending'    => 'bg-yellow-100 text-yellow-700',
        'submitted'  => 'bg-blue-100 text-blue-700',
        'approved'   => 'bg-emerald-100 text-emerald-700',
        'rejected'   => 'bg-rose-100 text-rose-600',
    ];

    $resolvedClass = $badgeClass ?? $colorMap[$status] ?? 'bg-slate-100 text-slate-600';
@endphp

<span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $resolvedClass }}">
    {{ $resolvedLabel }}
</span>
