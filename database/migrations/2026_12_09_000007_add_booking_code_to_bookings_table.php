<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('booking_code', 30)->nullable()->unique()->after('id');
        });

        DB::table('bookings')->whereNull('booking_code')->orderBy('id')->each(function ($booking): void {
            DB::table('bookings')
                ->where('id', $booking->id)
                ->update(['booking_code' => 'TRV-' . str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT)]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['booking_code']);
            $table->dropColumn('booking_code');
        });
    }
};
