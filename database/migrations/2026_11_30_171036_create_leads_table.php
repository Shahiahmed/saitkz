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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            // Что выбрал человек в чипах формы. Строки, а не внешние ключи:
            // список направлений живёт в вёрстке и может меняться, а старая
            // заявка должна показывать то, что было выбрано тогда.
            $table->string('service')->nullable();
            $table->string('budget')->nullable();
            $table->string('name');
            $table->string('phone', 32);
            $table->string('email')->nullable();
            $table->text('task')->nullable();

            // Расчёт калькулятора, если заявка пришла из него. Хранится
            // снимком (названия и цены на момент заявки), а не ссылками на
            // тарифы: цены в админке поменяются, а менеджер должен видеть
            // ту сумму, которую видел клиент.
            $table->json('estimate')->nullable();

            $table->string('status', 16)->default('new')->index();
            $table->text('note')->nullable();

            // На каком языке и с какой страницы пришла заявка: форма есть
            // и на главной, и на каждой странице услуги.
            $table->string('locale', 2)->nullable();
            $table->string('page')->nullable();

            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
