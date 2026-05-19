@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Plan Details', 'user' => $user ?? null])

@section('title', 'Plan Details')

@section('content')
    <div class="space-y-6">
        @if (session('error'))
            <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a class="text-sm text-slate-600 hover:text-slate-900" href="{{ route('admin.plans.index') }}">&larr; Back to plans</a>
            </div>
            <div class="flex items-center gap-2">
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.edit', $plan) }}">
                    Edit plan
                </a>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="text-lg font-semibold text-slate-900">{{ $plan->name }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                {{ $plan->benefitCategory?->name ?? $plan->category ?? '—' }}
                @if ($plan->provider)
                    · {{ $plan->provider }}
                @endif
            </p>
            <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                <span class="font-medium">Base monthly cost:</span>
                <span>${{ number_format((float) $plan->monthly_cost, 2) }}</span>
                <x-status-badge
                    :label="$plan->is_active ? 'Active' : 'Inactive'"
                    :badge-class="$plan->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                />
            </div>
            @if ($plan->description)
                <div class="mt-4 rounded-lg border border-slate-100 bg-slate-50 p-3 text-sm text-slate-700">
                    {{ $plan->description }}
                </div>
            @endif
            <dl class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2 text-sm">
                <div>
                    <dt class="font-medium text-slate-700">Effective from</dt>
                    <dd class="mt-0.5 text-slate-600">{{ $plan->effective_from?->format('M j, Y') ?? 'Not set' }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-700">Effective to</dt>
                    <dd class="mt-0.5 text-slate-600">{{ $plan->effective_to?->format('M j, Y') ?? 'Not set' }}</dd>
                </div>
            </dl>
        </div>

        @if (isset($networkDefinitions) && $networkDefinitions->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="text-base font-semibold text-slate-900">Network benefits (In / Out)</h3>
                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left">
                                <th class="py-2 pr-3 font-medium text-slate-700">Benefit</th>
                                <th class="py-2 px-2 font-medium text-slate-700">In-network</th>
                                <th class="py-2 px-2 font-medium text-slate-700">Out-of-network</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($networkDefinitions as $def)
                                @php
                                    $nb = $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id);
                                @endphp
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-3 text-slate-800">{{ $def->label }}</td>
                                    <td class="py-2 px-2 text-slate-700">{{ $nb?->in_network_value ?: '—' }}</td>
                                    <td class="py-2 px-2 text-slate-700">{{ $nb?->out_of_network_value ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Coverage tiers &amp; pricing</h3>
            <p class="mt-1 text-sm text-slate-600">Add or edit coverage options and their monthly cost and per-pay deduction for this plan.</p>

            @if ($editingCoverage)
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <h4 class="text-sm font-medium text-amber-800">Edit coverage: {{ $editingCoverage->coverageTier?->name }}</h4>
                    <form class="mt-3 flex flex-wrap items-end gap-3" method="POST" action="{{ route('admin.plans.coverages.update', [$plan, $editingCoverage]) }}">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Monthly cost (current)</label>
                            <input type="number" name="monthly_cost" step="0.01" min="0" value="{{ old('monthly_cost', $editingCoverage->monthly_cost) }}"
                                   class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('monthly_cost')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Monthly cost (renewal, optional)</label>
                            <input type="number" name="renewal_monthly_cost" step="0.01" min="0" value="{{ old('renewal_monthly_cost', $editingCoverage->renewal_monthly_cost) }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('renewal_monthly_cost')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Per pay deduction (current, optional)</label>
                            <input type="number" name="pay_period_deduction" step="0.01" min="0" value="{{ old('pay_period_deduction', $editingCoverage->pay_period_deduction) }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('pay_period_deduction')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Per pay deduction (renewal, optional)</label>
                            <input type="number" name="renewal_pay_period_deduction" step="0.01" min="0" value="{{ old('renewal_pay_period_deduction', $editingCoverage->renewal_pay_period_deduction) }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('renewal_pay_period_deduction')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editingCoverage->is_active))>
                            Active
                        </label>
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Update</button>
                        <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.show', $plan) }}">Cancel</a>
                    </form>
                </div>
            @endif

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[500px] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="px-4 py-2 text-left font-medium text-slate-700">Coverage tier</th>
                            <th class="px-4 py-2 text-right font-medium text-slate-700">Monthly<br><span class="text-[10px] font-normal text-slate-500">current</span></th>
                            <th class="px-4 py-2 text-right font-medium text-slate-700">Monthly<br><span class="text-[10px] font-normal text-slate-500">renewal</span></th>
                            <th class="px-4 py-2 text-right font-medium text-slate-700">Per pay<br><span class="text-[10px] font-normal text-slate-500">current</span></th>
                            <th class="px-4 py-2 text-right font-medium text-slate-700">Per pay<br><span class="text-[10px] font-normal text-slate-500">renewal</span></th>
                            <th class="px-4 py-2 text-center font-medium text-slate-700">Status</th>
                            <th class="px-4 py-2 text-right font-medium text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plan->coverages as $coverage)
                            <tr class="border-b border-slate-100">
                                <td class="px-4 py-3">{{ $coverage->coverageTier?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format((float) $coverage->monthly_cost, 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ $coverage->renewal_monthly_cost !== null ? '$' . number_format((float) $coverage->renewal_monthly_cost, 2) : '—' }}</td>
                                <td class="px-4 py-3 text-right">{{ $coverage->pay_period_deduction !== null ? '$' . number_format((float) $coverage->pay_period_deduction, 2) : '—' }}</td>
                                <td class="px-4 py-3 text-right">{{ $coverage->renewal_pay_period_deduction !== null ? '$' . number_format((float) $coverage->renewal_pay_period_deduction, 2) : '—' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <x-status-badge
                                        :label="$coverage->is_active ? 'Active' : 'Inactive'"
                                        :badge-class="$coverage->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                                    />
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a class="rounded border border-slate-300 px-2 py-1 text-xs hover:bg-slate-50"
                                       href="{{ route('admin.plans.show', ['plan' => $plan, 'edit_coverage' => $coverage->id]) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.plans.coverages.destroy', [$plan, $coverage]) }}" class="js-confirm-action inline"
                                          data-confirm-title="Remove this coverage?"
                                          data-confirm-message="This tier will be removed from the plan. Employees will no longer see it as an option."
                                          data-confirm-button="Remove">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-1 rounded border border-rose-300 px-2 py-1 text-xs text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-slate-500">No coverage tiers yet. Add one below.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @php
                $existingTierIds = $plan->coverages->pluck('coverage_tier_id')->all();
                $tiersAvailable = $tiers->filter(fn ($t) => !in_array($t->id, $existingTierIds, true));
            @endphp
            <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-4">
                <h4 class="text-sm font-medium text-slate-800">Add coverage tier</h4>
                @if ($tiersAvailable->isEmpty())
                    <p class="mt-2 text-sm text-slate-600">All available tiers are already on this plan. Add more tiers in the system if needed.</p>
                @else
                    <form class="mt-3 flex flex-wrap items-end gap-3" method="POST" action="{{ route('admin.plans.coverages.store', $plan) }}">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Tier</label>
                            <select name="coverage_tier_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                                <option value="">Select tier</option>
                                @foreach ($tiersAvailable as $tier)
                                    <option value="{{ $tier->id }}" @selected((int) old('coverage_tier_id') === $tier->id)>{{ $tier->name }}</option>
                                @endforeach
                            </select>
                            @error('coverage_tier_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Monthly cost (current)</label>
                            <input type="number" name="monthly_cost" step="0.01" min="0" value="{{ old('monthly_cost', '0') }}"
                                   class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                            @error('monthly_cost')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Monthly cost (renewal, optional)</label>
                            <input type="number" name="renewal_monthly_cost" step="0.01" min="0" value="{{ old('renewal_monthly_cost') }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('renewal_monthly_cost')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Per pay deduction (current, optional)</label>
                            <input type="number" name="pay_period_deduction" step="0.01" min="0" value="{{ old('pay_period_deduction') }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('pay_period_deduction')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Per pay deduction (renewal, optional)</label>
                            <input type="number" name="renewal_pay_period_deduction" step="0.01" min="0" value="{{ old('renewal_pay_period_deduction') }}"
                                   placeholder="—" class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('renewal_pay_period_deduction')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            Active
                        </label>
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">Add coverage</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
            <h3 id="confirm-modal-title" class="text-lg font-semibold text-slate-900">Confirm action</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-slate-600">Are you sure you want to continue?</p>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button id="confirm-cancel" type="button" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Cancel</button>
                <button id="confirm-submit" type="button" class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-2 text-sm text-rose-700 hover:bg-rose-100">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const titleEl = document.getElementById('confirm-modal-title');
            const messageEl = document.getElementById('confirm-modal-message');
            const cancelBtn = document.getElementById('confirm-cancel');
            const submitBtn = document.getElementById('confirm-submit');
            let pendingForm = null;
            document.querySelectorAll('.js-confirm-action').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    pendingForm = form;
                    titleEl.textContent = form.dataset.confirmTitle || 'Confirm action';
                    messageEl.textContent = form.dataset.confirmMessage || 'Are you sure?';
                    submitBtn.textContent = form.dataset.confirmButton || 'Confirm';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });
            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
            };
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            submitBtn.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
        })();
    </script>
@endsection
