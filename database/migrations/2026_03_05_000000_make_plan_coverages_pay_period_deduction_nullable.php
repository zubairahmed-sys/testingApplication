<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Requires doctrine/dbal for SQLite/PostgreSQL: composer require doctrine/dbal
     */
    public function up(): void
    {
        Schema::table('plan_coverages', function (Blueprint $table) {
            $table->decimal('pay_period_deduction', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plan_coverages', function (Blueprint $table) {
            $table->decimal('pay_period_deduction', 10, 2)->default(0)->change();
        });
    }
};
