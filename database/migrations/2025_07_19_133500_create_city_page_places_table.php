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
        Schema::create('city_page_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_page_id')
                ->constrained('city_pages')
                ->cascadeOnDelete();
            $table->string('title');
            $table->string('image')->nullable();      // main / large
            $table->string('thumbnail')->nullable();  // small / preview
            $table->text('details')->nullable();
            $table->unsignedInteger('position')->default(0); // for ordering
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('city_page_places');
    }
};