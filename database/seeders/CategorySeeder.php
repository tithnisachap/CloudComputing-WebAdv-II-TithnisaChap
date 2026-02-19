<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['category_name' => 'Electronics', 'description' => 'Laptops, phones, and other electronic devices.'],
            ['category_name' => 'Vehicles', 'description' => 'Cars, motorcycles, and other transport.'],
            ['category_name' => 'Office Equipment', 'description' => 'Printers, monitors, and furniture.'],
        ]);
    }
}
