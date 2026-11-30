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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // Diving, Snorkeling, Island Hopping, Mangrove, Coral, Cultural
            $table->text('description');
            $table->decimal('price', 12, 2); // Price in IDR
            $table->string('duration'); // e.g., "3 Hours", "1 Day"
            $table->decimal('carbon_offset_estimate', 6, 2)->default(0.00); // Carbon offset in kg CO2
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
