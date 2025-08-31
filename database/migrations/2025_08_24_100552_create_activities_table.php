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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->text('title');
            $table->text('positive_description');
            $table->text('negative_description')->nullable();
            $table->tinyInteger('physical_effort')->unsigned()->comment('1 to 5');
            $table->tinyInteger('economic_effort')->unsigned()->comment('1 to 5');
            $table->decimal('actual_expense', 8, 2)->default(0);




            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
