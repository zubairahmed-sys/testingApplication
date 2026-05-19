@php
    $raw = $definitionsByCategory ?? collect();
    $panels = $raw instanceof \Illuminate\Support\Collection ? $raw : collect($raw);
    $selectedCategoryId = $selectedCategoryId ?? null;
@endphp

<div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
    <h3 class="text-sm font-medium text-slate-800">Network benefits (In / Out)</h3>
    <p class="mt-1 text-xs text-slate-600">Values shown on the employee plan comparison. Fields depend on the benefit category.</p>

    <div id="network-benefits-panels" class="mt-4 space-y-4">
        @forelse ($panels as $categoryId => $definitions)
            @php
                $definitions = $definitions instanceof \Illuminate\Support\Collection ? $definitions : collect($definitions);
                $isVisible = (string) $selectedCategoryId === (string) $categoryId;
            @endphp
            <div
                class="network-panel rounded-lg border border-slate-200 bg-white p-3 {{ $isVisible ? '' : 'hidden' }}"
                data-category-id="{{ $categoryId }}"
                role="region"
                aria-label="Network benefits for category {{ $categoryId }}"
            >
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[32rem] border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left">
                                <th class="py-2 pr-3 font-medium text-slate-700">Benefit</th>
                                <th class="py-2 px-2 font-medium text-slate-700">In-network</th>
                                <th class="py-2 px-2 font-medium text-slate-700">Out-of-network</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($definitions as $def)
                                @php
                                    $nb = $plan ? $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id) : null;
                                    $inKey = 'network_benefits.' . $def->id . '.in';
                                    $outKey = 'network_benefits.' . $def->id . '.out';
                                    $inVal = old($inKey, $nb?->in_network_value);
                                    $outVal = old($outKey, $nb?->out_of_network_value);
                                @endphp
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-3 align-top text-slate-800">{{ $def->label }}</td>
                                    <td class="py-1 px-2">
                                        <input
                                            type="text"
                                            name="network_benefits[{{ $def->id }}][in]"
                                            value="{{ $inVal }}"
                                            class="w-full min-w-[8rem] rounded border border-slate-300 px-2 py-1.5 text-sm"
                                            maxlength="500"
                                            autocomplete="off"
                                        >
                                    </td>
                                    <td class="py-1 px-2">
                                        <input
                                            type="text"
                                            name="network_benefits[{{ $def->id }}][out]"
                                            value="{{ $outVal }}"
                                            class="w-full min-w-[8rem] rounded border border-slate-300 px-2 py-1.5 text-sm"
                                            maxlength="500"
                                            autocomplete="off"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">No network benefit fields are configured for any category.</p>
        @endforelse
    </div>
</div>

<script>
    (function () {
        const categorySelect = document.getElementById('benefit_category_id');
        const panels = document.querySelectorAll('.network-panel');
        if (!categorySelect || !panels.length) return;

        function syncPanels() {
            const v = categorySelect.value;
            panels.forEach(function (el) {
                el.classList.toggle('hidden', el.dataset.categoryId !== v);
            });
        }

        categorySelect.addEventListener('change', syncPanels);
        syncPanels();
    })();
</script>
