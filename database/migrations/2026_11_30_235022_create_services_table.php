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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            // slug — часть адреса /service/{slug}, совпадает со старым сайтом:
            // эти страницы уже в индексе поисковиков.
            $table->string('slug')->unique();
            // Переводимые поля — JSON {kk, ru, en, zh}, см. HasTranslations.
            $table->json('name');
            // Короткое описание: подпись в карточке и meta description.
            $table->json('description')->nullable();
            $table->json('body')->nullable();
            // Большая картинка страницы услуги и маленькая для карточки в списке.
            $table->string('image')->nullable();
            $table->string('thumb')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
