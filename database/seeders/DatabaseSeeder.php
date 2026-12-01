<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Администратора сидер не создаёт намеренно: пароль из кода попал бы в
     * репозиторий. Его заводят командой `php artisan make:filament-user`.
     */
    public function run(): void
    {
        $this->call([ContentSeeder::class, ServiceContentSeeder::class, PricePlanSeeder::class]);
    }
}
