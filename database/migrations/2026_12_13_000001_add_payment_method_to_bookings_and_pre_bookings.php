<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            if (! Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method', 30)->default('cash')->after('final_total');
            }
        });

        Schema::table('pre_bookings', function (Blueprint $table): void {
            if (! Schema::hasColumn('pre_bookings', 'payment_method')) {
                $table->string('payment_method', 30)->default('cash')->after('travelers_count');
            }
            if (! Schema::hasColumn('pre_bookings', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('payment_method');
            }
            if (! Schema::hasColumn('pre_bookings', 'estimated_total')) {
                $table->decimal('estimated_total', 10, 2)->nullable()->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            if (Schema::hasColumn('bookings', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
        });

        Schema::table('pre_bookings', function (Blueprint $table): void {
            $cols = array_values(array_filter([
                Schema::hasColumn('pre_bookings', 'payment_method') ? 'payment_method' : null,
                Schema::hasColumn('pre_bookings', 'payment_status') ? 'payment_status' : null,
                Schema::hasColumn('pre_bookings', 'estimated_total') ? 'estimated_total' : null,
            ]));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
