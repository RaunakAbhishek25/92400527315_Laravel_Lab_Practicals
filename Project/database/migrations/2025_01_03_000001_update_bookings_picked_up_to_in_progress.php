<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Safely migrates legacy 'Picked Up' / 'picked_up' status values to 'in_progress'.
     */
    public function up(): void
    {
        DB::table('bookings')
            ->whereIn('status', ['Picked Up', 'picked_up', 'Picked up'])
            ->update(['status' => 'in_progress']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('bookings')
            ->where('status', 'in_progress')
            ->update(['status' => 'Picked Up']);
    }
};
