<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->longText('content')->change();
        });
        Schema::table('resorts', function (Blueprint $table) {
            $table->longText('description_id')->change();
            $table->longText('description_en')->change();
        });
        Schema::table('dive_sites', function (Blueprint $table) {
            $table->longText('description_id')->change();
            $table->longText('description_en')->change();
        });
        Schema::table('activities', function (Blueprint $table) {
            $table->longText('description_id')->change();
            $table->longText('description_en')->change();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->text('content')->change();
        });
    }
};
