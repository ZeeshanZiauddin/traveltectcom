<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('umrah_packages', function (Blueprint $table) {
            $table->id();

            // SEO & Basic Info
            $table->string('slug')->unique();
            $table->string('short_title');       // Short title for listing
            $table->string('long_title');        // Full title

            // Relationships
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();

            // Departure Info
            $table->string('departure_airport_id')->nullable()->constrained()->nullOnDelete(); // e.g., LHE, JED

            // Package Details
            $table->decimal('price', 10, 2)->nullable();      // Base price
            $table->integer('duration')->nullable();          // Number of days

            // Content
            $table->text('description')->nullable();          // Overview
            $table->longText('itinerary')->nullable();        // Daily itinerary

            // JSON Fields for Dynamic Content
            $table->json('includes')->nullable();  // [{category, detail, cost}]
            $table->json('hotels')->nullable();    // [{name, rating, distance, cost}]

            // Status & Meta
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umrah_packages');
    }
};