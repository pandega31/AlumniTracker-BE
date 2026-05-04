<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('mentoring_sessions')->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending');
            $table->text('student_note')->nullable();
            $table->timestamp('booked_at')->nullable();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};