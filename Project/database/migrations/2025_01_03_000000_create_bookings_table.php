<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'bookings' table for storing customer garden service booking requests.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('customer_name');
            $table->string('phone_number');
            $table->date('preferred_date');
            $table->string('garden_size');
            $table->text('address');
            $table->text('special_instructions')->nullable();
            $table->string('status')->default('Pending'); // Pending, Accepted, Rejected, in_progress, Completed
            $table->text('admin_notes')->nullable();
            $table->timestamps();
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
