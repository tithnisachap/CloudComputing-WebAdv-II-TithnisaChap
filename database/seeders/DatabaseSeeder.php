<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // It's important to call CategorySeeder BEFORE AssetSeeder
        $this->call([
            CategorySeeder::class,
            AssetSeeder::class,
            UserSeeder::class,
        ]);
    }
}
