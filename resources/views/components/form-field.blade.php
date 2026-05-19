@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'required' => false,
])

<div>
    <label class="mb-1 block text-sm font-medium text-navy" for="{{ $name }}">{{ $label }}</label>
    <input
        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-navy placeholder-muted focus:border-primary focus:ring-2 focus:ring-primary/20"
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if($required) required @endif
    >
</div>
