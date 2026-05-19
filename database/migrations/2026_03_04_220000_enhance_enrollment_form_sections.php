<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->string('social_security', 30)->nullable()->after('phone');
            $table->string('marital_status', 50)->nullable()->after('social_security');
            $table->string('mailing_address')->nullable()->after('marital_status');
            $table->string('home_phone', 50)->nullable()->after('mailing_address');
            $table->string('work_phone', 50)->nullable()->after('home_phone');
            $table->string('work_location')->nullable()->after('work_phone');
            $table->string('smoker_status', 30)->nullable()->after('work_location');
        });

        Schema::table('employee_dependents', function (Blueprint $table) {
            $table->string('medical_plan')->nullable()->after('gender');
            $table->string('dental_plan')->nullable()->after('medical_plan');
            $table->string('vision_plan')->nullable()->after('dental_plan');
        });

        Schema::table('employee_enrollments', function (Blueprint $table) {
            $table->string('signature_email')->nullable()->after('signature_name');
            $table->date('signature_date')->nullable()->after('signature_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_enrollments', function (Blueprint $table) {
            $table->dropColumn(['signature_email', 'signature_date']);
        });

        Schema::table('employee_dependents', function (Blueprint $table) {
            $table->dropColumn(['medical_plan', 'dental_plan', 'vision_plan']);
        });

        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'social_security',
                'marital_status',
                'mailing_address',
                'home_phone',
                'work_phone',
                'work_location',
                'smoker_status',
            ]);
        });
    }
};
