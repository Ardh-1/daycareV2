<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('care_session_id')->unique()->constrained('care_sessions')->cascadeOnDelete();
            $table->unsignedInteger('duration_minutes');
            $table->decimal('daily_rate', 12, 2);
            $table->unsignedInteger('normal_hours');
            $table->decimal('overtime_hourly_rate', 12, 2);
            $table->unsignedInteger('overtime_hours')->default(0);
            $table->decimal('overtime_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('status', 20)->default('unpaid');
            $table->string('payment_method', 20)->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
