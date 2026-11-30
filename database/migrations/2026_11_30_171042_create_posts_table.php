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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // Переводимые поля — JSON {kk, ru, en, zh}, см. HasTranslations.
            // slug общий для всех языков: /blog/x, /ru/blog/x — как на старом сайте.
            $table->json('title');
            $table->string('slug')->unique();
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->string('cover')->nullable();
            // Дата публикации задаётся вручную, а не created_at: у старых
            // статей с прежнего сайта свои даты, и их нужно сохранить.
            $table->date('published_at')->nullable()->index();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
