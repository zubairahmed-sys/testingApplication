@extends('layouts.app', ['roleKey' => 'client', 'roleLabel' => 'Client', 'pageTitle' => 'Assigned Plans'])

@section('title', 'Assigned Plans')

@section('content')
    <div class="mb-4">
        <form method="GET" action="{{ route('client.plans.index') }}" class="flex flex-wrap gap-2">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Search plan or provider"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
            <select name="category_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <select name="assignment_state" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All assignments</option>
                <option value="active" @selected(($filters['assignment_state'] ?? '') === 'active')>Active only</option>
                <option value="inactive" @selected(($filters['assignment_state'] ?? '') === 'inactive')>Inactive only</option>
            </select>
            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-1/4 min-w-[200px]">Plan</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-32">Category</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-32">Provider</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-24">Base Monthly</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-48">Coverage Tiers</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-700 w-28">Assignment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($plans as $plan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 align-top">
                                <div class="max-w-[250px]">
                                    <p class="font-medium text-slate-800 truncate">{{ $plan->name }}</p>
                                    @if ($plan->description)
                                        <div class="mt-1 text-xs text-slate-500">
                                            <p class="leading-relaxed" 
                                               title="{{ $plan->description }}"
                                               style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word;">
                                                {{ $plan->description }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="text-slate-700">{{ $plan->benefitCategory?->name ?? $plan->category ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="text-slate-700">{{ $plan->provider ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="font-medium text-slate-800">${{ number_format((float) $plan->monthly_cost, 2) }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                @php
                                    $activeCoverages = $plan->coverages->where('is_active', true);
                                @endphp
                                @if ($activeCoverages->isEmpty())
                                    <span class="text-xs text-slate-500">No coverage tiers</span>
                                @else
                                    <div class="space-y-1 max-w-[200px]">
                                        @foreach ($activeCoverages as $coverage)
                                            <div class="text-xs text-slate-700 leading-relaxed">
                                                <span class="font-medium">{{ $coverage->coverageTier?->name ?? 'Tier' }}:</span>
                                                ${{ number_format((float) $coverage->monthly_cost, 2) }}/mo
                                                @if($coverage->pay_period_deduction !== null)
                                                    , ${{ number_format((float) $coverage->pay_period_deduction, 2) }}/pay
                                                @else
                                                    , —
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                <x-status-badge
                                    :label="$plan->pivot?->is_active ? 'Assigned' : 'Unassigned'"
                                    :badge-class="$plan->pivot?->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">No assigned plans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $plans->links() }}
    </div>
@endsection
