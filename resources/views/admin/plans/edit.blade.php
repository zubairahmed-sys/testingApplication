@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Edit Plan', 'user' => $user ?? null])

@section('title', 'Edit Plan')

@section('content')
    <div class="space-y-6">
        @if (session('error'))
            <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="text-lg font-semibold">Edit Benefit Plan</h2>
            <p class="mt-1 text-sm text-slate-600">Update the master plan details and status.</p>

            @if ($errors->any() && !$editingCoverage)
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.plans.update', $plan) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <x-form-field name="name" label="Plan Name" :value="old('name', $plan->name)" required />
                <x-form-field name="provider" label="Provider" :value="old('provider', $plan->provider)" />
                <div>
                    <label class="mb-1 block text-sm font-medium" for="benefit_category_id">Category</label>
                    <select id="benefit_category_id" name="benefit_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('benefit_category_id', $plan->benefit_category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-form-field name="monthly_cost" label="Monthly Cost" type="number" :value="old('monthly_cost', $plan->monthly_cost)" required />

                <div>
                    <label class="mb-1 block text-sm font-medium" for="description">Description</label>
                    <textarea class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none ring-blue-200 focus:ring"
                              id="description" name="description" rows="4">{{ old('description', $plan->description) }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form-field name="effective_from" label="Effective from (optional)" type="date" :value="old('effective_from', $plan->effective_from?->format('Y-m-d'))" />
                    <x-form-field name="effective_to" label="Effective to (optional)" type="date" :value="old('effective_to', $plan->effective_to?->format('Y-m-d'))" />
                </div>

                @include('admin.plans.partials.network-benefits-repeater', [
                    'networkBenefitRows' => old('network_benefits') !== null
                        ? collect(array_values(old('network_benefits')))
                        : $networkBenefitRows,
                ])

                {{-- Plan document (PDF) --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-sm font-medium text-slate-800">Plan document (optional)</h3>
                    <p class="mt-1 text-xs text-slate-600">Upload a PDF so employees can download and review the full plan details before enrolling.</p>

                    @if ($plan->plan_document_path)
                        <div class="mt-2 flex items-center gap-3">
                            <a
                                href="{{ asset($plan->plan_document_path) }}"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 rounded border border-blue-300 bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100 hover:border-blue-400"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                View current PDF
                            </a>
                            <span class="text-xs text-slate-500">Replace by uploading a new file below</span>
                        </div>
                    @endif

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
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $plan->is_active))>
                    Active plan
                </label>

                <div class="flex items-center gap-2">
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                        Update Plan
                    </button>
                    <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.index') }}">
                        Cancel
                    </a>
                    <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.show', $plan) }}">
                        View plan details
                    </a>
                </div>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="text-base font-semibold text-slate-900">Coverage tiers &amp; pricing</h3>
            <p class="mt-1 text-sm text-slate-600">Add or edit coverage options and their monthly cost and per-pay deduction for this plan.</p>

            @if ($editingCoverage)
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <h4 class="text-sm font-medium text-amber-800">Edit coverage: {{ $editingCoverage->coverageTier?->name }}</h4>
                    <form class="mt-3 flex flex-wrap items-end gap-3" method="POST" action="{{ route('admin.plans.coverages.update', [$plan, $editingCoverage]) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="redirect_to" value="edit">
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
                        <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.plans.edit', $plan) }}">Cancel</a>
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
                                       href="{{ route('admin.plans.edit', ['plan' => $plan, 'edit_coverage' => $coverage->id]) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.plans.coverages.destroy', [$plan, $coverage]) }}" class="js-confirm-action inline"
                                          data-confirm-title="Remove this coverage?"
                                          data-confirm-message="This tier will be removed from the plan. Employees will no longer see it as an option."
                                          data-confirm-button="Remove">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to" value="edit">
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
                        <input type="hidden" name="redirect_to" value="edit">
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
