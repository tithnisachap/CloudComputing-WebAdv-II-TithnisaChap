<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Temporarily disable foreign key checks to allow truncating 'user' table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing users to prevent unique constraint violations
        DB::table('user')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        User::create([
            'full_name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@gov.kh',
            'password' => Hash::make('password'), // Hashed password for 'password'
            'phone_number' => '012-345-678',
            'department' => 'IT Department',
            'role' => 'admin', // Set role to 'admin'
            'ministry_id' => null, // Adjust if you have ministries set up, or ensure it's nullable
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create Officer User
        User::create([
            'full_name' => 'Officer User',
            'username' => 'officer',
            'email' => 'officer@gov.kh',
            'password' => Hash::make('password'), // Hashed password for 'password'
            'phone_number' => '098-765-432',
            'department' => 'Finance Department',
            'role' => 'borrower', // Set role to 'borrower' or 'officer' based on your schema
            'ministry_id' => null, // Adjust if you have ministries set up, or ensure it's nullable
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // You can add more users here if needed
    }
}
