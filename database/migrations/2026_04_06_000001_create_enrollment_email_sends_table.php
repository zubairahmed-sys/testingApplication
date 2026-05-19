<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_email_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('client_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('period_key', 80);
            $table->string('notification_type', 32);
            $table->timestamp('sent_at');
            $table->timestamps();

            $table->unique(
                ['employee_user_id', 'period_key', 'notification_type'],
                'enrollment_email_sends_unique'
            );
            $table->index('client_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment_email_sends');
    }
};
