<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->foreignId('tour_event_id')->nullable()->constrained('tour_events')->nullOnDelete();
            $table->string('traveler_name');
            $table->string('traveler_email')->nullable();
            $table->string('traveler_phone', 30)->nullable();
            $table->date('travel_date');
            $table->unsignedInteger('travelers_count')->default(1);
            $table->decimal('price_per_person', 10, 2);
            $table->string('promo_code', 50)->nullable()->index();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('final_total', 10, 2);
            $table->string('payment_status', 20)->default('unpaid')->index(); // unpaid | paid | refunded
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('refund_percent', 5, 2)->default(0);
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
