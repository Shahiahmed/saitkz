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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tag')->nullable();
            $table->text('description');
            $table->string('url')->nullable();
            // Что написано в адресной строке нарисованного браузера. Обычно
            // совпадает с доменом, но у брендинга адреса нет — там подпись.
            $table->string('address_label')->nullable();
            $table->string('image');
            $table->string('image_alt')->nullable();
            // Скриншот не страницы, а макета: показывать по центру, а не
            // от верхнего края.
            $table->boolean('image_centered')->default(false);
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
        Schema::dropIfExists('projects');
    }
};
