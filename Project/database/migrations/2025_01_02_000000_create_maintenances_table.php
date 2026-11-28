<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'maintenances' table for tracking garden care tasks.
     */
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garden_id')->constrained('gardens')->onDelete('cascade');
            $table->string('title');
            $table->string('category')->default('Watering'); // Watering, Pruning, Cleaning, Fertilizing, Soil Care
            $table->date('due_date')->nullable();
            $table->string('priority')->default('Medium'); // High, Medium, Low
            $table->string('status')->default('Pending'); // Pending, In Progress, Completed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
