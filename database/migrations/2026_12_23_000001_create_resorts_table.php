<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resorts', function (Blueprint $table) {
            $table->id();
            $table->string('name_id');
            $table->string('name_en');
            $table->string('badge_id')->nullable();
            $table->string('badge_en')->nullable();
            $table->text('description_id');
            $table->text('description_en');
            $table->unsignedBigInteger('price_per_night')->default(0);
            $table->string('capacity')->default('2 Guests');
            $table->string('size_sqm')->default('36 m²');
            $table->string('view_type')->default('Ocean View');
            $table->text('amenities')->nullable(); // comma-separated amenities
            $table->decimal('latitude', 10, 6)->default(-0.612200);
            $table->decimal('longitude', 10, 6)->default(130.565100);
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->integer('order_weight')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resorts');
    }
};
