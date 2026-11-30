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
        Schema::create('conservation_hexes', function (Blueprint $table) {
            $table->id();
            $table->integer('hex_q'); // Axial coordinate Q
            $table->integer('hex_r'); // Axial coordinate R
            $table->string('health_status'); // good, warning, critical
            $table->decimal('biodiversity_index', 4, 2)->default(0.00); // 0.00 - 10.00 scale
            $table->decimal('carbon_stock', 8, 2)->default(0.00); // Tons of CO2e stored
            $table->string('tourist_activity')->default('None'); // High, Medium, Low, None
            $table->string('recent_activity')->nullable(); // e.g., "Coral planting in progress"
            $table->string('location_name_id')->nullable();
            $table->string('location_name_en')->nullable();
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conservation_hexes');
    }
};
