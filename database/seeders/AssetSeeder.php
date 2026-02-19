<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('assets')->insert([
            [
                'asset_name' => 'Computer',
                'description' => 'Acer Nitro 5',
                'status' => 'Available',
                'category_id' => 1
            ],
            [
                'asset_name' => 'Car',
                'description' => 'Mercedes Benz S550',
                'status' => 'In Use',
                'category_id' => 2
            ],
            [
                'asset_name' => 'Phone',
                'description' => 'iPhone 15 Pro Max',
                'status' => 'Repairing',
                'category_id' => 1
            ],
            [
                'asset_name' => 'Printer',
                'description' => 'Epson L3210',
                'status' => 'Available',
                'category_id' => 3
            ],
            [
                'asset_name' => 'Motorcycle',
                'description' => 'Harley Davidson Sportster',
                'status' => 'In Use',
                'category_id' => 2
            ],
        ]);
    }
}
