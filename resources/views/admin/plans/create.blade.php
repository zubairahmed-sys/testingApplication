@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Create Plan', 'user' => $user ?? null])

@section('title', 'Create Plan')

@section('content')
    <div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">New Benefit Plan</h2>
        <p class="mt-1 text-sm text-slate-600">Create a master plan. You can add coverage tiers here or on the plan details page after saving.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.plans.store') }}" enctype="multipart/form-data">
            @csrf
            <x-form-field name="name" label="Plan Name" :value="old('name')" required />
            <x-form-field name="provider" label="Provider" :value="old('provider')" />
            <div>
                <label class="mb-1 block text-sm font-medium" for="benefit_category_id">Category</label>
                <select id="benefit_category_id" name="benefit_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('benefit_category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-form-field name="monthly_cost" label="Monthly Cost" type="number" :value="old('monthly_cost', '0')" required />

            <div>
                <label class="mb-1 block text-sm font-medium" for="description">Description</label>
                <textarea class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none ring-blue-200 focus:ring"
                          id="description" name="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form-field name="effective_from" label="Effective from (optional)" type="date" :value="old('effective_from')" />
                <x-form-field name="effective_to" label="Effective to (optional)" type="date" :value="old('effective_to')" />
            </div>

            @include('admin.plans.partials.network-benefits-repeater', [
                'networkBenefitRows' => collect(array_values(old('network_benefits', []))),
            ])

            {{-- Plan document (PDF) --}}
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <h3 class="text-sm font-medium text-slate-800">Plan document (optional)</h3>
                <p class="mt-1 text-xs text-slate-600">Upload a PDF so employees can download and review the full plan details before enrolling.</p>
                <div class="mt-3">
                    <input
                        type="file"
                        id="plan_document"
                        name="plan_document"
                        accept=".pdf,application/pdf"
                        class="block w-full text-sm text-slate-700 file:mr-3 file:rounded file:border file:border-slate-300 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-50"
                    >
                    @error('plan_document')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', 1))>
                Active plan
            </label>

            @if($tiers->isNotEmpty())
                @php
                    $oldCoverages = array_values(old('coverages') ?? []);
                    if (empty($oldCoverages)) {
                        $oldCoverages = [['coverage_tier_id' => '', 'monthly_cost' => '0', 'renewal_monthly_cost' => '', 'pay_period_deduction' => '', 'renewal_pay_period_deduction' => '']];
                    }
                @endphp
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-sm font-medium text-slate-800">Coverage tiers (optional)</h3>
                    <p class="mt-1 text-xs text-slate-600">Add one or more tiers with pricing. Tiers are from the database; you can add more later on the plan details page.</p>
                    <div id="coverages-container" class="mt-3 space-y-3">
                        @foreach ($oldCoverages as $ci => $oldCoverage)
                            <div class="coverage-row flex flex-wrap items-end gap-3 rounded border border-slate-200 bg-white p-3">
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Tier</label>
                                    <select name="coverages[{{ $ci }}][coverage_tier_id]" class="coverage-tier-select w-48 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        <option value="">— Select tier —</option>
                                        @foreach ($tiers as $tier)
                                            <option value="{{ $tier->id }}" @selected((string) ($oldCoverage['coverage_tier_id'] ?? '') === (string) $tier->id)>{{ $tier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Monthly (current)</label>
                                    <input type="number" name="coverages[{{ $ci }}][monthly_cost]" step="0.01" min="0" value="{{ $oldCoverage['monthly_cost'] ?? '0' }}" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Monthly (renewal)</label>
                                    <input type="number" name="coverages[{{ $ci }}][renewal_monthly_cost]" step="0.01" min="0" value="{{ $oldCoverage['renewal_monthly_cost'] ?? '' }}" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Per pay (current)</label>
                                    <input type="number" name="coverages[{{ $ci }}][pay_period_deduction]" step="0.01" min="0" value="{{ $oldCoverage['pay_period_deduction'] ?? '' }}" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Per pay (renewal)</label>
                                    <input type="number" name="coverages[{{ $ci }}][renewal_pay_period_deduction]" step="0.01" min="0" value="{{ $oldCoverage['renewal_pay_period_deduction'] ?? '' }}" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <button type="button" class="js-remove-coverage {{ count($oldCoverages) <= 1 ? 'hidden' : '' }} rounded border border-rose-300 px-2 py-1 text-xs text-rose-600 hover:bg-rose-50">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-coverage-row" class="mt-2 rounded border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Add another tier</button>
                </div>
            @endif

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Save Plan
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    @if($tiers->isNotEmpty())
    <template id="coverage-row-template">
        <div class="coverage-row flex flex-wrap items-end gap-3 rounded border border-slate-200 bg-white p-3">
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Tier</label>
                <select name="coverages[__INDEX__][coverage_tier_id]" class="coverage-tier-select w-48 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">— Select tier —</option>
                    @foreach ($tiers as $tier)
                        <option value="{{ $tier->id }}">{{ $tier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Monthly (current)</label>
                <input type="number" name="coverages[__INDEX__][monthly_cost]" step="0.01" min="0" value="0" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Monthly (renewal)</label>
                <input type="number" name="coverages[__INDEX__][renewal_monthly_cost]" step="0.01" min="0" value="" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Per pay (current)</label>
                <input type="number" name="coverages[__INDEX__][pay_period_deduction]" step="0.01" min="0" value="" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Per pay (renewal)</label>
                <input type="number" name="coverages[__INDEX__][renewal_pay_period_deduction]" step="0.01" min="0" value="" placeholder="—" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="button" class="js-remove-coverage rounded border border-rose-300 px-2 py-1 text-xs text-rose-600 hover:bg-rose-50">Remove</button>
        </div>
    </template>
    <script>
        (function () {
            const container = document.getElementById('coverages-container');
            const addBtn = document.getElementById('add-coverage-row');
            const template = document.getElementById('coverage-row-template');
            if (!container || !addBtn || !template) return;
            let index = container.querySelectorAll('.coverage-row').length;
            addBtn.addEventListener('click', function () {
                const html = template.innerHTML.replace(/__INDEX__/g, index++);
                container.insertAdjacentHTML('beforeend', html);
                container.querySelectorAll('.js-remove-coverage').forEach(function (btn) { btn.classList.remove('hidden'); });
            });
            container.addEventListener('click', function (e) {
                if (e.target.classList.contains('js-remove-coverage')) {
                    const rows = container.querySelectorAll('.coverage-row');
                    if (rows.length > 1) {
                        e.target.closest('.coverage-row').remove();
                        const remaining = container.querySelectorAll('.coverage-row');
                        if (remaining.length === 1) remaining[0].querySelector('.js-remove-coverage')?.classList.add('hidden');
                    }
                }
            });
        })();
    </script>
    @endif
@endsection
