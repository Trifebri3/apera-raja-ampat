<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('conservation_hexes', 'conservation_areas');

        Schema::table('conservation_areas', function (Blueprint $table) {
            $table->dropColumn(['hex_q', 'hex_r']);
            $table->text('polygon_coords')->nullable(); // JSON coordinates array e.g., [[lat, lon], ...]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conservation_areas', function (Blueprint $table) {
            $table->integer('hex_q')->nullable();
            $table->integer('hex_r')->nullable();
            $table->dropColumn('polygon_coords');
        });

        Schema::rename('conservation_areas', 'conservation_hexes');
    }
};
