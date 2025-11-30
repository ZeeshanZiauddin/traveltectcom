<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('link')->nullable();

            // Departure
            $table->unsignedBigInteger('departure_id');
            $table->enum('departure_type', ['airport', 'city']);
            $table->string('departure_label');

            // Destination
            $table->unsignedBigInteger('destination_id');
            $table->enum('destination_type', ['airport', 'city']);
            $table->string('destination_label');

            // Other details
            $table->dateTime('departure_time');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedInteger('passengers')->default(1);
            $table->enum('flight_class', ['economy', 'premium_economy', 'business', 'first_class']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};