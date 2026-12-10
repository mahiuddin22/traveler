<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('traveler_name');
            $table->string('traveler_email')->nullable();
            $table->string('traveler_phone', 30)->nullable();
            $table->date('preferred_date')->nullable();
            $table->unsignedInteger('travelers_count')->default(1);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending | contacted | converted | cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_bookings');
    }
};
