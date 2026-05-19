<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Plan-specific codes are generated with the plan_id prefix (e.g. p1_preventive_1),
        // so they never collide with seeded category-wide codes. The existing unique index
        // on (benefit_category_id, code) is kept to prevent duplicate seeded rows.
        Schema::table('benefit_network_field_definitions', function (Blueprint $table) {
            if (! Schema::hasColumn('benefit_network_field_definitions', 'plan_id')) {
                $table->unsignedBigInteger('plan_id')->nullable()->after('id');
            }

            // Only add the FK if it does not already exist
            $fkExists = collect(DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'benefit_network_field_definitions'
                  AND CONSTRAINT_NAME = 'bnfd_plan_id_fk'
            "))->isNotEmpty();

            if (! $fkExists) {
                $table->foreign('plan_id', 'bnfd_plan_id_fk')
                    ->references('id')
                    ->on('plans')
                    ->cascadeOnDelete();
            }
        });

        if (! Schema::hasColumn('plans', 'plan_document_path')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->string('plan_document_path')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        Schema::table('benefit_network_field_definitions', function (Blueprint $table) {
            $table->dropForeign('bnfd_plan_id_fk');
            $table->dropColumn('plan_id');
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('plan_document_path');
        });
    }
};
