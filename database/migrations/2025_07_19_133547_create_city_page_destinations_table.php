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
        Schema::create('city_page_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_page_id')
                ->constrained('city_pages')
                ->cascadeOnDelete();

            $table->foreignId('destination_city_id')
                ->constrained('cities')
                ->cascadeOnDelete();

            $table->decimal('min_price', 10, 2)->nullable();
            $table->decimal('max_price', 10, 2)->nullable();

            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['city_page_id', 'destination_city_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('city_page_destinations');
    }
};