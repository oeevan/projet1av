<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ce qui est référencé (catégories, plateformes) avant ce qui référence (jeux)
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            PlatformSeeder::class,
            GameSeeder::class,
        ]);
    }
}
