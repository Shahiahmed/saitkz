<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Пакеты страницы «Бағалар» (/prices).
     */
    public function up(): void
    {
        Schema::create('price_plans', function (Blueprint $table) {
            $table->id();
            // Ключ раздела из PricePlan::CATEGORIES: website, support, seo…
            $table->string('category', 32)->index();
            // Переводимые поля — JSON {kk, ru, en, zh}, см. HasTranslations.
            $table->json('name');
            $table->json('term')->nullable();
            // Состав пакета: по пункту на строку, на каждом языке.
            $table->json('features')->nullable();
            $table->unsignedInteger('price');
            // once — разово, month — в месяц, year — в год.
            $table->string('period', 8)->default('once');
            $table->boolean('is_popular')->default(false);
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
        Schema::dropIfExists('price_plans');
    }
};
