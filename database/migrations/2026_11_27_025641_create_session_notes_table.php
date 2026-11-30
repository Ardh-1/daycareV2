<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('care_session_id')->constrained('care_sessions')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('session_notes')->cascadeOnDelete();
            $table->string('sender_type', 20);
            $table->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recipient', 20);
            $table->text('body');
            $table->dateTime('read_at')->nullable();
            $table->timestamps();

            $table->index(['care_session_id', 'recipient', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_notes');
    }
};
