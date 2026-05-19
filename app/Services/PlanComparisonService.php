<?php

namespace App\Services;

use App\Models\BenefitNetworkFieldDefinition;
use App\Models\CoverageTier;
use App\Models\Plan;
use App\Models\PlanCoverage;
use Illuminate\Support\Collection;

class PlanComparisonService
{
    /**
     * Build merged rows for side-by-side display (one benefit category group).
     *
     * @param  Collection<int, Plan>  $plans
     * @return array{
     *   plan_headers: list<array{id: int, name: string, provider: ?string, effective_from: ?string, effective_to: ?string, plan_document_path: ?string}>,
     *   rows: list<array{key: string, label: string, cells: list<string>, cells_in_out: ?list<array{in: ?string, out: ?string}>, is_premium: bool}>
     * }
     */
    public function buildComparisonTable(Collection $plans): array
    {
        $plans = $plans->values();

        $planHeaders = $plans->map(function (Plan $p) {
            return [
                'id'                 => $p->id,
                'name'               => $p->name,
                'provider'           => $p->provider,
                'effective_from'     => $p->effective_from?->format('Y-m-d'),
                'effective_to'       => $p->effective_to?->format('Y-m-d'),
                'plan_document_path' => $p->plan_document_path,
            ];
        })->all();

        $benefitRows = $this->mergeBenefitRows($plans);
        $premiumRows = $this->buildPremiumRows($plans);

        return [
            'plan_headers' => $planHeaders,
            'rows'         => array_merge($benefitRows, $premiumRows),
        ];
    }

    /**
     * Merge benefit rows across all plans. Supports:
     * - Plan-specific definitions (plan_id set) — used when admin defines benefits dynamically.
     * - Category-wide seeded definitions (plan_id null) — legacy fallback when no plan has
     *   its own definitions yet.
     *
     * When plans have different benefit rows, all unique labels are surfaced and plans that
     * don't define a given benefit show "—".
     *
     * @param  Collection<int, Plan>  $plans
     * @return list<array{key: string, label: string, cells: list<string>, is_premium: bool}>
     */
    private function mergeBenefitRows(Collection $plans): array
    {
        if ($plans->isEmpty()) {
            return [];
        }

        $categoryId = $plans->first()->benefit_category_id;

        // Collect all unique benefit labels across all plans (plan-specific definitions).
        // normalised_label => ['label', 'code', 'sort_order']
        $allLabels      = [];
        // plan_id => [normalised_label => ['in' => ..., 'out' => ...]]
        $planBenefitsMap = [];

        foreach ($plans as $plan) {
            $defs = BenefitNetworkFieldDefinition::query()
                ->where('plan_id', $plan->id)
                ->orderBy('sort_order')
                ->get();

            foreach ($defs as $def) {
                $normKey = mb_strtolower(trim($def->label));
                if (! isset($allLabels[$normKey])) {
                    $allLabels[$normKey] = [
                        'label'      => $def->label,
                        'code'       => $def->code,
                        'sort_order' => $def->sort_order,
                    ];
                }
                $nb = $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id);
                $planBenefitsMap[$plan->id][$normKey] = [
                    'in'  => $nb?->in_network_value,
                    'out' => $nb?->out_of_network_value,
                ];
            }
        }

        // Fall back to category-wide seeded definitions when no plan has its own rows.
        if (empty($allLabels) && $categoryId) {
            $seededDefs = BenefitNetworkFieldDefinition::query()
                ->where('benefit_category_id', $categoryId)
                ->whereNull('plan_id')
                ->orderBy('sort_order')
                ->get();

            foreach ($seededDefs as $def) {
                $normKey = mb_strtolower(trim($def->label));
                $allLabels[$normKey] = [
                    'label'      => $def->label,
                    'code'       => $def->code,
                    'sort_order' => $def->sort_order,
                ];
                foreach ($plans as $plan) {
                    $nb = $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id);
                    $planBenefitsMap[$plan->id][$normKey] = [
                        'in'  => $nb?->in_network_value,
                        'out' => $nb?->out_of_network_value,
                    ];
                }
            }
        }

        if (empty($allLabels)) {
            return [];
        }

        uasort($allLabels, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        $out = [];
        foreach ($allLabels as $normKey => $meta) {
            $cells      = [];
            $cellsInOut = [];
            foreach ($plans as $plan) {
                $inVal  = $planBenefitsMap[$plan->id][$normKey]['in']  ?? null;
                $outVal = $planBenefitsMap[$plan->id][$normKey]['out'] ?? null;
                $cells[]      = $this->formatInOutCell($inVal, $outVal);
                $cellsInOut[] = [
                    'in'  => ($inVal  !== null && $inVal  !== '') ? $inVal  : null,
                    'out' => ($outVal !== null && $outVal !== '') ? $outVal : null,
                ];
            }
            $out[] = [
                'key'          => $meta['code'],
                'label'        => $meta['label'],
                'cells'        => $cells,
                'cells_in_out' => $cellsInOut,
                'is_premium'   => false,
            ];
        }

        return $out;
    }

    private function formatInOutCell(?string $in, ?string $out): string
    {
        $in  = ($in  !== null && $in  !== '') ? $in  : '—';
        $out = ($out !== null && $out !== '') ? $out : '—';

        return 'In: ' . $in . ' · Out: ' . $out;
    }

    /**
     * @param  Collection<int, Plan>  $plans
     * @return list<array{key: string, label: string, cells: list<string>, cells_in_out: list<array{in: string, out: string}>, is_premium: bool}>
     */
    private function buildPremiumRows(Collection $plans): array
    {
        $tierIdSet = [];
        foreach ($plans as $plan) {
            foreach ($plan->coverages as $coverage) {
                if ($coverage->is_active) {
                    $tierIdSet[$coverage->coverage_tier_id] = true;
                }
            }
        }

        if ($tierIdSet === []) {
            return [];
        }

        $tiers = CoverageTier::query()
            ->whereIn('id', array_keys($tierIdSet))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $rows = [];
        foreach ($tiers as $tier) {
            $tierId   = $tier->id;
            $tierName = $tier->name;
            $key      = '__premium_tier_' . $tierId;
            $cells      = [];
            $cellsInOut = [];
            foreach ($plans as $plan) {
                $coverage    = $plan->coverages->firstWhere('coverage_tier_id', (int) $tierId);
                $currentLine = $this->formatPremiumLine($coverage, false);
                $renewalLine = $this->formatPremiumLine($coverage, true);
                $cells[]      = $currentLine;
                $cellsInOut[] = [
                    'in'  => $currentLine,
                    'out' => $renewalLine,
                ];
            }
            $rows[] = [
                'key'          => $key,
                'label'        => 'Premium — ' . $tierName,
                'cells'        => $cells,
                'cells_in_out' => $cellsInOut,
                'is_premium'   => true,
            ];
        }

        return $rows;
    }

    /**
     * @param  bool  $useRenewalFields  When true, format renewal_monthly_cost / renewal_pay_period_deduction.
     */
    private function formatPremiumLine(?PlanCoverage $coverage, bool $useRenewalFields): string
    {
        if (! $coverage || ! $coverage->is_active) {
            return '—';
        }

        if ($useRenewalFields) {
            if ($coverage->renewal_monthly_cost === null) {
                return '—';
            }
            $line = '$' . number_format((float) $coverage->renewal_monthly_cost, 2) . ' / mo';
            if ($coverage->renewal_pay_period_deduction !== null && (float) $coverage->renewal_pay_period_deduction > 0) {
                $line .= ' · per pay $' . number_format((float) $coverage->renewal_pay_period_deduction, 2);
            }

            return $line;
        }

        $line = '$' . number_format((float) $coverage->monthly_cost, 2) . ' / mo';
        if ($coverage->pay_period_deduction !== null && (float) $coverage->pay_period_deduction > 0) {
            $line .= ' · per pay $' . number_format((float) $coverage->pay_period_deduction, 2);
        }

        return $line;
    }
}
