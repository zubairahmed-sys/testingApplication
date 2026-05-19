<?php

namespace App\Services;

use App\Models\BenefitNetworkFieldDefinition;
use App\Models\Plan;
use App\Models\PlanNetworkBenefit;
use Illuminate\Support\Str;

class PlanNetworkBenefitSync
{
    /**
     * Fully replace a plan's benefit definitions and in/out values from a dynamic
     * repeater input (label + in + out per row).
     *
     * This replaces both plan-specific definitions AND any legacy category-wide
     * benefit rows previously stored for this plan.
     *
     * @param  array<int, array{label?: string, in?: string, out?: string}>|null  $input
     */
    public function syncDynamic(Plan $plan, ?array $input): void
    {
        // Delete all existing network benefits for this plan first
        PlanNetworkBenefit::query()->where('plan_id', $plan->id)->delete();

        // Delete any plan-specific definitions (plan_id = this plan)
        BenefitNetworkFieldDefinition::query()->where('plan_id', $plan->id)->delete();

        if (empty($input)) {
            return;
        }

        $sortOrder = 1;
        foreach ($input as $row) {
            $label = trim($row['label'] ?? '');
            if ($label === '') {
                continue;
            }

            $in  = trim($row['in']  ?? '');
            $out = trim($row['out'] ?? '');

            $prefix  = 'p' . $plan->id . '_';
            $suffix  = '_' . $sortOrder;
            $maxSlug = max(1, 64 - strlen($prefix) - strlen($suffix));
            $code    = $prefix . Str::substr(Str::slug($label), 0, $maxSlug) . $suffix;

            $def = BenefitNetworkFieldDefinition::create([
                'plan_id'             => $plan->id,
                'benefit_category_id' => $plan->benefit_category_id,
                'code'                => $code,
                'label'               => $label,
                'sort_order'          => $sortOrder,
            ]);

            PlanNetworkBenefit::create([
                'plan_id'                           => $plan->id,
                'benefit_network_field_definition_id' => $def->id,
                'in_network_value'                  => $in  !== '' ? $in  : null,
                'out_of_network_value'              => $out !== '' ? $out : null,
            ]);

            $sortOrder++;
        }
    }

    /**
     * Remove all network benefit data for a plan including plan-specific definitions.
     * Called when a plan is deleted or its category changes.
     */
    public function clearForPlan(Plan $plan): void
    {
        PlanNetworkBenefit::query()->where('plan_id', $plan->id)->delete();
        BenefitNetworkFieldDefinition::query()->where('plan_id', $plan->id)->delete();
    }

    /**
     * Legacy upsert method kept for backward compatibility.
     * New code should use syncDynamic() instead.
     *
     * @param  array<string, array{in?: string, out?: string}>|null  $input  keyed by definition id
     */
    public function sync(Plan $plan, ?array $input): void
    {
        $input = $input ?? [];
        $definitions = BenefitNetworkFieldDefinition::query()
            ->where('benefit_category_id', $plan->benefit_category_id)
            ->whereNull('plan_id')
            ->orderBy('sort_order')
            ->get();

        foreach ($definitions as $def) {
            $key = (string) $def->id;
            $in  = isset($input[$key]['in'])  ? trim((string) $input[$key]['in'])  : '';
            $out = isset($input[$key]['out']) ? trim((string) $input[$key]['out']) : '';

            PlanNetworkBenefit::query()->updateOrCreate(
                [
                    'plan_id'                             => $plan->id,
                    'benefit_network_field_definition_id' => $def->id,
                ],
                [
                    'in_network_value'    => $in  !== '' ? $in  : null,
                    'out_of_network_value' => $out !== '' ? $out : null,
                ]
            );
        }
    }
}
