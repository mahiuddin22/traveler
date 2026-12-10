<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('meeting_point')->nullable();
            $table->unsignedInteger('total_seats')->default(20);
            $table->decimal('price_per_person', 10, 2);
            $table->longText('description')->nullable();
            $table->string('cover_image_url')->nullable();
            $table->string('status', 20)->default('upcoming')->index(); // upcoming | ongoing | completed | cancelled
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_events');
    }
};
