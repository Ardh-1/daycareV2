<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('care_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->foreignId('caregiver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('checked_in_at');
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('checked_out_at')->nullable();
            $table->foreignId('checked_out_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('pickup_code');
            $table->unsignedTinyInteger('pickup_code_attempts')->default(0);
            $table->string('picked_up_by_name')->nullable();
            $table->string('access_token_hash', 64)->unique();
            $table->text('access_token_encrypted')->nullable();
            $table->dateTime('access_expires_at')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['child_id', 'status']);
            $table->index(['checked_in_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_sessions');
    }
};
