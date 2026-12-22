<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dive_sites', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->default('SITE A');
            $table->string('name_id');
            $table->string('name_en');
            $table->text('description_id');
            $table->text('description_en');
            $table->string('depth_range')->default('5 - 30m');
            $table->string('current_level')->default('Moderate');
            $table->string('visibility')->default('20 - 35m');
            $table->string('difficulty')->default('All Levels');
            $table->text('highlights_id')->nullable();
            $table->text('highlights_en')->nullable();
            $table->text('sop_notes_id')->nullable();
            $table->text('sop_notes_en')->nullable();
            $table->decimal('latitude', 10, 6)->default(-0.613500);
            $table->decimal('longitude', 10, 6)->default(130.568200);
            $table->string('image')->nullable();
            $table->integer('order_weight')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dive_sites');
    }
};
