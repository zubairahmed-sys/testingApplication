@php
    $existingBenefits = $networkBenefitRows ?? collect();
    $rowCount         = $existingBenefits->count();
@endphp

<div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
    <h3 class="text-sm font-medium text-slate-800">Network benefits (In / Out)</h3>
    <p class="mt-1 text-xs text-slate-600">
        Define each benefit row shown on the employee plan comparison. Add as many as needed.
        In-network and out-of-network values can be any text (percentages, dollar amounts, copays, limits, etc.).
        Leave the label blank on any row to skip it.
    </p>

    <div id="network-benefits-container" class="mt-4 space-y-2">
        @if ($rowCount > 0)
            @foreach ($existingBenefits as $i => $benefit)
                <div class="network-benefit-row flex flex-wrap items-end gap-2 rounded border border-slate-200 bg-white p-2 sm:flex-nowrap">
                    <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Benefit</label>
                        <input
                            type="text"
                            name="network_benefits[{{ $i }}][label]"
                            value="{{ old('network_benefits.' . $i . '.label', $benefit['label'] ?? '') }}"
                            placeholder="Benefit name"
                            class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                            maxlength="255"
                            autocomplete="off"
                        >
                    </div>
                    <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                        <label class="mb-1 block text-xs font-medium text-slate-600">In-network</label>
                        <input
                            type="text"
                            name="network_benefits[{{ $i }}][in]"
                            value="{{ old('network_benefits.' . $i . '.in', $benefit['in'] ?? '') }}"
                            placeholder="Any value (%, $, text…)"
                            class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                            maxlength="500"
                            autocomplete="off"
                        >
                    </div>
                    <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Out-of-network</label>
                        <input
                            type="text"
                            name="network_benefits[{{ $i }}][out]"
                            value="{{ old('network_benefits.' . $i . '.out', $benefit['out'] ?? '') }}"
                            placeholder="Any value (%, $, text…)"
                            class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                            maxlength="500"
                            autocomplete="off"
                        >
                    </div>
                    <button
                        type="button"
                        class="js-remove-benefit {{ $rowCount <= 1 ? 'hidden' : '' }} shrink-0 self-end rounded border border-rose-300 px-2 py-1.5 text-xs text-rose-600 hover:bg-rose-50"
                    >Remove</button>
                </div>
            @endforeach
        @else
            {{-- Default first empty row --}}
            <div class="network-benefit-row flex flex-wrap items-end gap-2 rounded border border-slate-200 bg-white p-2 sm:flex-nowrap">
                <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Benefit</label>
                    <input
                        type="text"
                        name="network_benefits[0][label]"
                        value="{{ old('network_benefits.0.label') }}"
                        placeholder="Benefit name"
                        class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                        maxlength="255"
                        autocomplete="off"
                    >
                </div>
                <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                    <label class="mb-1 block text-xs font-medium text-slate-600">In-network</label>
                    <input
                        type="text"
                        name="network_benefits[0][in]"
                        value="{{ old('network_benefits.0.in') }}"
                        placeholder="Any value (%, $, text…)"
                        class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                        maxlength="500"
                        autocomplete="off"
                    >
                </div>
                <div class="w-full sm:flex-1 sm:min-w-[9rem]">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Out-of-network</label>
                    <input
                        type="text"
                        name="network_benefits[0][out]"
                        value="{{ old('network_benefits.0.out') }}"
                        placeholder="Any value (%, $, text…)"
                        class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                        maxlength="500"
                        autocomplete="off"
                    >
                </div>
                <button
                    type="button"
                    class="js-remove-benefit hidden shrink-0 self-end rounded border border-rose-300 px-2 py-1.5 text-xs text-rose-600 hover:bg-rose-50"
                >Remove</button>
            </div>
        @endif
    </div>

    <button
        type="button"
        id="add-benefit-row"
        class="mt-2 rounded border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
    >+ Add benefit row</button>
</div>

<template id="network-benefit-row-template">
    <div class="network-benefit-row flex flex-wrap items-end gap-2 rounded border border-slate-200 bg-white p-2 sm:flex-nowrap">
        <div class="w-full sm:flex-1 sm:min-w-[9rem]">
            <label class="mb-1 block text-xs font-medium text-slate-600">Benefit</label>
            <input
                type="text"
                name="network_benefits[__INDEX__][label]"
                value=""
                placeholder="Benefit name"
                class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                maxlength="255"
                autocomplete="off"
            >
        </div>
        <div class="w-full sm:flex-1 sm:min-w-[9rem]">
            <label class="mb-1 block text-xs font-medium text-slate-600">In-network</label>
            <input
                type="text"
                name="network_benefits[__INDEX__][in]"
                value=""
                placeholder="Any value (%, $, text…)"
                class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                maxlength="500"
                autocomplete="off"
            >
        </div>
        <div class="w-full sm:flex-1 sm:min-w-[9rem]">
            <label class="mb-1 block text-xs font-medium text-slate-600">Out-of-network</label>
            <input
                type="text"
                name="network_benefits[__INDEX__][out]"
                value=""
                placeholder="Any value (%, $, text…)"
                class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm outline-none ring-blue-200 focus:ring"
                maxlength="500"
                autocomplete="off"
            >
        </div>
        <button
            type="button"
            class="js-remove-benefit shrink-0 self-end rounded border border-rose-300 px-2 py-1.5 text-xs text-rose-600 hover:bg-rose-50"
        >Remove</button>
    </div>
</template>

<script>
(function () {
    const container = document.getElementById('network-benefits-container');
    const addBtn    = document.getElementById('add-benefit-row');
    const tmpl      = document.getElementById('network-benefit-row-template');
    if (!container || !addBtn || !tmpl) return;

    let index = container.querySelectorAll('.network-benefit-row').length;

    addBtn.addEventListener('click', function () {
        const html = tmpl.innerHTML.replace(/__INDEX__/g, index++);
        container.insertAdjacentHTML('beforeend', html);
        container.querySelectorAll('.js-remove-benefit').forEach(function (btn) {
            btn.classList.remove('hidden');
        });
    });

    container.addEventListener('click', function (e) {
        if (!e.target.classList.contains('js-remove-benefit')) return;
        const rows = container.querySelectorAll('.network-benefit-row');
        if (rows.length > 1) {
            e.target.closest('.network-benefit-row').remove();
            const remaining = container.querySelectorAll('.network-benefit-row');
            if (remaining.length === 1) {
                remaining[0].querySelector('.js-remove-benefit')?.classList.add('hidden');
            }
        }
    });
})();
</script>
