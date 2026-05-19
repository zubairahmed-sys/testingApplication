<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plan_coverages', function (Blueprint $table) {
            $table->decimal('renewal_monthly_cost', 10, 2)->nullable()->after('monthly_cost');
            $table->decimal('renewal_pay_period_deduction', 10, 2)->nullable()->after('pay_period_deduction');
        });

        Schema::table('enrollment_elections', function (Blueprint $table) {
            $table->decimal('renewal_monthly_cost_snapshot', 10, 2)->nullable()->after('monthly_cost_snapshot');
            $table->decimal('renewal_pay_period_deduction_snapshot', 10, 2)->nullable()->after('pay_period_deduction_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('plan_coverages', function (Blueprint $table) {
            $table->dropColumn(['renewal_monthly_cost', 'renewal_pay_period_deduction']);
        });

        Schema::table('enrollment_elections', function (Blueprint $table) {
            $table->dropColumn(['renewal_monthly_cost_snapshot', 'renewal_pay_period_deduction_snapshot']);
        });
    }
};
