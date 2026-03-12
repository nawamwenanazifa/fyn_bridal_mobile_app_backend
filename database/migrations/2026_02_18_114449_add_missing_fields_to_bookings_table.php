<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Only add columns that don't already exist
            if (!Schema::hasColumn('bookings', 'booking_reference')) {
                $table->string('booking_reference')->unique()->nullable();
            }

            if (!Schema::hasColumn('bookings', 'status')) {
                $table->enum('status', ['upcoming', 'completed', 'cancelled'])
                      ->default('upcoming');
            }

            if (!Schema::hasColumn('bookings', 'product_name')) {
                $table->string('product_name')->nullable();
            }

            if (!Schema::hasColumn('bookings', 'booking_date')) {
                $table->datetime('booking_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'booking_reference',
                'status',
                'product_name',
                'booking_date',
            ]);
        });
    }
};