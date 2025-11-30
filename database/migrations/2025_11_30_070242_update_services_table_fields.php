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
        Schema::table('services', function (Blueprint $table) {
            // Remove old column
            if (Schema::hasColumn('services', 'thumbnail')) {
                $table->dropColumn('thumbnail');
            }

            // Add new columns
            $table->string('long_title')->nullable();
            $table->text('excerpt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Re-add thumbnail if rolled back
            $table->string('thumbnail')->nullable();

            // Remove added columns
            $table->dropColumn(['small_title', 'long_title', 'excerpt']);
        });
    }
};