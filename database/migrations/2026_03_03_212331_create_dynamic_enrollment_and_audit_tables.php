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
        Schema::create('benefit_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('coverage_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->foreignId('benefit_category_id')
                ->nullable()
                ->after('provider')
                ->constrained('benefit_categories')
                ->nullOnDelete();
        });

        Schema::create('plan_coverages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coverage_tier_id')->constrained()->cascadeOnDelete();
            $table->decimal('monthly_cost', 10, 2)->default(0);
            $table->decimal('pay_period_deduction', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['plan_id', 'coverage_tier_id']);
        });

        Schema::create('enrollment_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('label');
            $table->string('badge_class')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('employee_forms', function (Blueprint $table) {
            $table->foreignId('enrollment_status_id')
                ->nullable()
                ->after('employee_user_id')
                ->constrained('enrollment_statuses')
                ->nullOnDelete();
        });

        Schema::create('employee_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('enrollment_status_id')->nullable()->constrained('enrollment_statuses')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('authorization_accepted_at')->nullable();
            $table->string('signature_name')->nullable();
            $table->timestamps();
            $table->unique('employee_user_id');
        });

        Schema::create('enrollment_elections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coverage_tier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('enrollment_status_id')->nullable()->constrained('enrollment_statuses')->nullOnDelete();
            $table->decimal('monthly_cost_snapshot', 10, 2)->default(0);
            $table->decimal('pay_period_deduction_snapshot', 10, 2)->default(0);
            $table->string('decline_reason')->nullable();
            $table->timestamps();
            $table->unique(['employee_enrollment_id', 'plan_id']);
        });

        Schema::create('employee_dependents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('relationship')->nullable();
            $table->string('ssn')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('employee_beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('relationship')->nullable();
            $table->decimal('allocation_percent', 5, 2)->default(100);
            $table->timestamps();
        });

        Schema::create('vendor_export_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('vendor_name');
            $table->string('file_format', 20)->default('csv');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_export_template_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_export_template_id')->constrained()->cascadeOnDelete();
            $table->string('source_key');
            $table->string('target_column');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('acted_at');
            $table->timestamps();
            $table->index(['entity_type', 'entity_id']);
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('vendor_export_template_fields');
        Schema::dropIfExists('vendor_export_templates');
        Schema::dropIfExists('employee_beneficiaries');
        Schema::dropIfExists('employee_dependents');
        Schema::dropIfExists('enrollment_elections');
        Schema::dropIfExists('employee_enrollments');

        Schema::table('employee_forms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('enrollment_status_id');
        });

        Schema::dropIfExists('enrollment_statuses');
        Schema::dropIfExists('plan_coverages');

        Schema::table('plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('benefit_category_id');
        });

        Schema::dropIfExists('coverage_tiers');
        Schema::dropIfExists('benefit_categories');
    }
};
