<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('pillar', 30)->default('conservation'); // conservation, birdwatching, culture, safari
            $table->string('title_id');
            $table->string('title_en');
            $table->string('subtitle_id')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->text('description_id');
            $table->text('description_en');
            $table->string('duration')->default('2 - 3 Hours');
            $table->string('best_time')->nullable();
            $table->unsignedBigInteger('price')->default(0);
            $table->string('impact_note_id')->nullable();
            $table->string('impact_note_en')->nullable();
            $table->string('image')->nullable();
            $table->integer('order_weight')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
