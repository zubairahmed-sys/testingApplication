<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Open enrollment window and coverage effective date for client (role=client) users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('enrollment_opens_on')->nullable()->after('profile_image');
            $table->date('enrollment_closes_on')->nullable()->after('enrollment_opens_on');
            $table->date('coverage_effective_date')->nullable()->after('enrollment_closes_on');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'enrollment_opens_on',
                'enrollment_closes_on',
                'coverage_effective_date',
            ]);
        });
    }
};
