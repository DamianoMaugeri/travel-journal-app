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
        Schema::create('stages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->unsignedInteger('day'); // day 1, day 2, etc.
            $table->date('date');
            $table->foreignId('mood_id')->nullable()->constrained('moods')->onDelete('set null')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
