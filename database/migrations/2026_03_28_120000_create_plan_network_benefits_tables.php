<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benefit_network_field_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('benefit_category_id')->constrained()->cascadeOnDelete();
            $table->string('code', 64);
            $table->string('label');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['benefit_category_id', 'code'], 'bnfd_category_code_unique');
        });

        Schema::create('plan_network_benefits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('benefit_network_field_definition_id');
            $table->string('in_network_value', 500)->nullable();
            $table->string('out_of_network_value', 500)->nullable();
            $table->timestamps();
            $table->unique(['plan_id', 'benefit_network_field_definition_id'], 'plan_network_benefit_unique');
            $table->foreign('benefit_network_field_definition_id', 'pnb_bnfd_fk')
                ->references('id')
                ->on('benefit_network_field_definitions')
                ->cascadeOnDelete();
        });

        $this->seedDefinitions();

        $this->migrateJsonToNetworkBenefits();

        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('benefit_details');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->json('benefit_details')->nullable()->after('description');
        });

        Schema::dropIfExists('plan_network_benefits');
        Schema::dropIfExists('benefit_network_field_definitions');
    }

    private function seedDefinitions(): void
    {
        $cat = fn (string $code) => DB::table('benefit_categories')->where('code', $code)->value('id');

        $medical = $cat('medical');
        if ($medical) {
            $rows = [
                ['deductible', 'Deductible'],
                ['family_deductible', 'Family Deductible'],
                ['coinsurance', 'Coinsurance'],
                ['out_of_pocket', 'Out-Of-Pocket'],
                ['preventative', 'Preventative'],
                ['office_visit', 'Office Visit'],
                ['specialty_office_visit', 'Specialty Doctor Office Visit'],
                ['inpatient_hospital', 'Inpatient Hospital Services'],
                ['lab', 'Lab'],
                ['xray', 'X-Ray'],
                ['urgent_care', 'Urgent Care'],
                ['emergency_room', 'Emergency Room'],
                ['rx', 'RX'],
            ];
            foreach ($rows as $i => [$code, $label]) {
                DB::table('benefit_network_field_definitions')->insert([
                    'benefit_category_id' => $medical,
                    'code' => $code,
                    'label' => $label,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $dentalDefs = [
            ['preventive', 'Preventive'],
            ['basic', 'Basic'],
            ['major', 'Major'],
            ['ortho', 'Orthodontia'],
            ['annual_max', 'Annual maximum'],
        ];
        $dental = $cat('dental');
        if ($dental) {
            foreach ($dentalDefs as $i => [$code, $label]) {
                DB::table('benefit_network_field_definitions')->insert([
                    'benefit_category_id' => $dental,
                    'code' => $code,
                    'label' => $label,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $visionDefs = [
            ['exam', 'Eye exam'],
            ['lenses', 'Lenses'],
            ['frames', 'Frames'],
            ['contacts', 'Contact lenses'],
        ];
        $vision = $cat('vision');
        if ($vision) {
            foreach ($visionDefs as $i => [$code, $label]) {
                DB::table('benefit_network_field_definitions')->insert([
                    'benefit_category_id' => $vision,
                    'code' => $code,
                    'label' => $label,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $simpleTwo = [
            'gym' => [['benefit_summary', 'Benefit summary'], ['notes', 'Notes']],
            'ltd' => [['benefit_summary', 'Benefit summary'], ['elimination_period', 'Elimination period']],
            'std' => [['benefit_summary', 'Benefit summary'], ['elimination_period', 'Elimination period']],
            'retirement_401k' => [['match', 'Employer match'], ['vesting', 'Vesting']],
            'life_insurance' => [['benefit_amount', 'Benefit amount'], ['guarantee_issue', 'Guarantee issue']],
        ];
        foreach ($simpleTwo as $catCode => $defs) {
            $id = $cat($catCode);
            if (! $id) {
                continue;
            }
            foreach ($defs as $i => [$fcode, $label]) {
                DB::table('benefit_network_field_definitions')->insert([
                    'benefit_category_id' => $id,
                    'code' => $fcode,
                    'label' => $label,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function migrateJsonToNetworkBenefits(): void
    {
        $keyToCode = [
            'deductible_individual' => 'deductible',
            'deductible_family' => 'family_deductible',
            'coinsurance' => 'coinsurance',
            'oop_max' => 'out_of_pocket',
            'office_visit' => 'office_visit',
        ];

        $plans = DB::table('plans')->whereNotNull('benefit_details')->get();
        foreach ($plans as $planRow) {
            $details = json_decode($planRow->benefit_details, true);
            if (! is_array($details) || empty($details['rows']) || ! is_array($details['rows'])) {
                continue;
            }
            foreach ($details['rows'] as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $oldKey = $row['key'] ?? '';
                $code = $keyToCode[$oldKey] ?? $oldKey;
                $defId = DB::table('benefit_network_field_definitions')
                    ->where('benefit_category_id', $planRow->benefit_category_id)
                    ->where('code', $code)
                    ->value('id');
                if (! $defId) {
                    continue;
                }
                $value = isset($row['value']) ? (string) $row['value'] : '';
                DB::table('plan_network_benefits')->updateOrInsert(
                    [
                        'plan_id' => $planRow->id,
                        'benefit_network_field_definition_id' => $defId,
                    ],
                    [
                        'in_network_value' => $value !== '' ? $value : null,
                        'out_of_network_value' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
};
