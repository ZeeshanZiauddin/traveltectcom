<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flight_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('short_description')->nullable();
            $table->text('long_description')->nullable();

            // Foreign keys for airports
            $table->foreignId('origin_airport_id')->constrained('airports')->cascadeOnDelete();
            $table->foreignId('destination_airport_id')->constrained('airports')->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete()->nullable();

            $table->string('airline_id')->constrained()->cascadeOnDelete()->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('duration')->nullable(); // e.g., 8h 30m
            $table->string('baggage')->nullable();  // e.g., 30kg
            $table->enum('ticket_type', ['one_way', 'round_trip'])->default('one_way');
            $table->date('validity')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flight_packages');
    }
};