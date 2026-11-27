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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->string('title', 255);
            $table->string('booked_by', 100);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedSmallInteger('attendee_count')->nullable();
            $table->string('status', 20)->default('confirmed');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'status', 'start_time', 'end_time'], 'bookings_room_active_overlap_idx');
            $table->index('start_time', 'bookings_start_time_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
