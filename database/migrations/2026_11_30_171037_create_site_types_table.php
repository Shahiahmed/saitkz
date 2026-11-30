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
        Schema::create('site_types', function (Blueprint $table) {
            $table->id();
            // Переводимые поля — JSON {kk, ru, en, zh}, см. HasTranslations.
            $table->json('name');
            $table->json('description');
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('days');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_types');
    }
};
