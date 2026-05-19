<?php

namespace Database\Seeders;

use App\Models\BenefitCategory;
use App\Models\BenefitNetworkFieldDefinition;
use App\Models\CoverageTier;
use App\Models\EnrollmentStatus;
use App\Models\Plan;
use App\Models\PlanCoverage;
use App\Models\PlanNetworkBenefit;
use App\Models\VendorExportTemplate;
use App\Models\VendorExportTemplateField;
use Illuminate\Database\Seeder;

class EnrollmentConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'medical', 'name' => 'Medical'],
            ['code' => 'dental', 'name' => 'Dental'],
            ['code' => 'vision', 'name' => 'Vision'],
            ['code' => 'gym', 'name' => 'Gym Membership'],
            ['code' => 'ltd', 'name' => 'Long Term Disability'],
            ['code' => 'std', 'name' => 'Short Term Disability'],
            ['code' => 'retirement_401k', 'name' => '401K'],
            ['code' => 'life_insurance', 'name' => 'Life Insurance'],
        ];

        foreach ($categories as $category) {
            BenefitCategory::updateOrCreate(
                ['code' => $category['code']],
                ['name' => $category['name'], 'is_active' => true]
            );
        }

        $tiers = [
            ['code' => 'employee_only', 'name' => 'Employee Only', 'sort_order' => 1],
            ['code' => 'employee_spouse', 'name' => 'EE + Spouse', 'sort_order' => 2],
            ['code' => 'employee_children', 'name' => 'EE + Child(ren)', 'sort_order' => 3],
            ['code' => 'employee_family', 'name' => 'EE + Family', 'sort_order' => 4],
            ['code' => 'level_1', 'name' => 'Level 1', 'sort_order' => 5],
            ['code' => 'level_3', 'name' => 'Level 3', 'sort_order' => 6],
            ['code' => 'level_3m', 'name' => 'Level 3M', 'sort_order' => 7],
        ];

        foreach ($tiers as $tier) {
            CoverageTier::updateOrCreate(
                ['code' => $tier['code']],
                ['name' => $tier['name'], 'sort_order' => $tier['sort_order'], 'is_active' => true]
            );
        }

        $statuses = [
            [
                'code' => 'not_started',
                'label' => 'Not Started',
                'badge_class' => 'bg-slate-200 text-slate-700',
                'sort_order' => 1,
            ],
            [
                'code' => 'draft',
                'label' => 'Draft',
                'badge_class' => 'bg-slate-200 text-slate-700',
                'sort_order' => 2,
            ],
            [
                'code' => 'pending',
                'label' => 'Pending',
                'badge_class' => 'bg-amber-100 text-amber-700',
                'sort_order' => 3,
            ],
            [
                'code' => 'submitted',
                'label' => 'Submitted',
                'badge_class' => 'bg-emerald-100 text-emerald-700',
                'sort_order' => 4,
            ],
            [
                'code' => 'approved',
                'label' => 'Approved',
                'badge_class' => 'bg-emerald-100 text-emerald-700',
                'sort_order' => 5,
            ],
            [
                'code' => 'rejected',
                'label' => 'Rejected',
                'badge_class' => 'bg-rose-100 text-rose-700',
                'sort_order' => 6,
            ],
            [
                'code' => 'declined',
                'label' => 'Declined',
                'badge_class' => 'bg-rose-100 text-rose-700',
                'sort_order' => 7,
            ],
        ];

        foreach ($statuses as $status) {
            EnrollmentStatus::updateOrCreate(
                ['code' => $status['code']],
                $status + ['is_active' => true]
            );
        }

        $planDefinitions = [
            [
                'name' => 'Aetna 2000 PPO',
                'provider' => 'Aetna',
                'category_code' => 'medical',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'employee_spouse', 'monthly_cost' => 1477.10, 'deduction' => 738.55],
                    ['tier' => 'employee_children', 'monthly_cost' => 980.20, 'deduction' => 490.10],
                    ['tier' => 'employee_family', 'monthly_cost' => 2395.10, 'deduction' => 1197.55],
                ],
            ],
            [
                'name' => 'Aetna 3000 HMO',
                'provider' => 'Aetna',
                'category_code' => 'medical',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'employee_spouse', 'monthly_cost' => 1200.00, 'deduction' => 600.00],
                    ['tier' => 'employee_children', 'monthly_cost' => 900.00, 'deduction' => 450.00],
                    ['tier' => 'employee_family', 'monthly_cost' => 2100.00, 'deduction' => 1050.00],
                ],
            ],
            [
                'name' => 'Principal Dental PPO',
                'provider' => 'Principal',
                'category_code' => 'dental',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'employee_spouse', 'monthly_cost' => 29.55, 'deduction' => 14.78],
                    ['tier' => 'employee_children', 'monthly_cost' => 42.65, 'deduction' => 21.33],
                    ['tier' => 'employee_family', 'monthly_cost' => 77.32, 'deduction' => 38.66],
                ],
            ],
            [
                'name' => 'Principal VSP PPO',
                'provider' => 'Principal',
                'category_code' => 'vision',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'employee_spouse', 'monthly_cost' => 7.70, 'deduction' => 3.85],
                    ['tier' => 'employee_children', 'monthly_cost' => 10.95, 'deduction' => 5.48],
                    ['tier' => 'employee_family', 'monthly_cost' => 20.84, 'deduction' => 10.42],
                ],
            ],
            [
                'name' => 'Golds Gym Membership',
                'provider' => 'Golds Gym',
                'category_code' => 'gym',
                'coverages' => [
                    ['tier' => 'level_1', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'level_3', 'monthly_cost' => 0, 'deduction' => 0],
                    ['tier' => 'level_3m', 'monthly_cost' => 25, 'deduction' => 12.50],
                ],
            ],
            [
                'name' => 'Principal LTD',
                'provider' => 'Principal',
                'category_code' => 'ltd',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                ],
            ],
            [
                'name' => 'Principal STD',
                'provider' => 'Principal',
                'category_code' => 'std',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                ],
            ],
            [
                'name' => 'Company 401K Election',
                'provider' => 'Company',
                'category_code' => 'retirement_401k',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                ],
            ],
            [
                'name' => 'Basic Life Insurance',
                'provider' => 'Principal',
                'category_code' => 'life_insurance',
                'coverages' => [
                    ['tier' => 'employee_only', 'monthly_cost' => 0, 'deduction' => 0],
                ],
            ],
        ];

        foreach ($planDefinitions as $definition) {
            $category = BenefitCategory::where('code', $definition['category_code'])->first();

            $plan = Plan::updateOrCreate(
                ['name' => $definition['name']],
                [
                    'provider' => $definition['provider'],
                    'benefit_category_id' => $category?->id,
                    'category' => $category?->name,
                    'is_active' => true,
                ]
            );

            foreach ($definition['coverages'] as $coverageDef) {
                $tier = CoverageTier::where('code', $coverageDef['tier'])->first();
                if (!$tier) {
                    continue;
                }

                PlanCoverage::updateOrCreate(
                    ['plan_id' => $plan->id, 'coverage_tier_id' => $tier->id],
                    [
                        'monthly_cost' => $coverageDef['monthly_cost'],
                        'pay_period_deduction' => $coverageDef['deduction'],
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->seedSampleMedicalNetworkBenefits();

        $template = VendorExportTemplate::updateOrCreate(
            ['name' => 'Default Vendor Export'],
            ['vendor_name' => 'Generic Carrier', 'file_format' => 'csv', 'is_active' => true]
        );

        $fields = [
            ['source_key' => 'employee_name', 'target_column' => 'Employee Name', 'sort_order' => 1],
            ['source_key' => 'employee_email', 'target_column' => 'Employee Email', 'sort_order' => 2],
            ['source_key' => 'benefit_type', 'target_column' => 'Benefit Type', 'sort_order' => 3],
            ['source_key' => 'coverage_tier', 'target_column' => 'Coverage Type', 'sort_order' => 4],
            ['source_key' => 'monthly_cost', 'target_column' => 'Monthly Premium', 'sort_order' => 5],
            ['source_key' => 'pay_period_deduction', 'target_column' => 'Per Pay Deduction', 'sort_order' => 6],
            ['source_key' => 'status', 'target_column' => 'Enrollment Status', 'sort_order' => 7],
        ];

        foreach ($fields as $field) {
            VendorExportTemplateField::updateOrCreate(
                ['vendor_export_template_id' => $template->id, 'source_key' => $field['source_key']],
                ['target_column' => $field['target_column'], 'sort_order' => $field['sort_order']]
            );
        }
    }

    private function seedSampleMedicalNetworkBenefits(): void
    {
        $medicalCategoryId = BenefitCategory::where('code', 'medical')->value('id');
        if (! $medicalCategoryId) {
            return;
        }

        $defs = BenefitNetworkFieldDefinition::where('benefit_category_id', $medicalCategoryId)
            ->get()
            ->keyBy('code');

        $samples = [
            'Aetna 2000 PPO' => [
                'deductible' => ['$2,000', 'N.A.'],
                'family_deductible' => ['$4,000', 'N.A.'],
                'coinsurance' => ['20% after deductible', 'N.A.'],
                'out_of_pocket' => ['$5,000', 'N.A.'],
                'office_visit' => ['$25 copay', 'N.A.'],
            ],
            'Aetna 3000 HMO' => [
                'deductible' => ['$3,000', 'N.A.'],
                'family_deductible' => ['$6,000', 'N.A.'],
                'coinsurance' => ['0% (copays only)', 'N.A.'],
                'out_of_pocket' => ['$4,500', 'N.A.'],
                'office_visit' => ['$40 copay', 'N.A.'],
            ],
        ];

        foreach ($samples as $planName => $rows) {
            $plan = Plan::where('name', $planName)->first();
            if (! $plan) {
                continue;
            }
            foreach ($rows as $code => [$in, $out]) {
                $def = $defs->get($code);
                if (! $def) {
                    continue;
                }
                PlanNetworkBenefit::updateOrCreate(
                    [
                        'plan_id' => $plan->id,
                        'benefit_network_field_definition_id' => $def->id,
                    ],
                    [
                        'in_network_value' => $in,
                        'out_of_network_value' => $out,
                    ]
                );
            }
        }
    }
}
