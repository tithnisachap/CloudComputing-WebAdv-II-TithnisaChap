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
        Schema::create('asset_requests', function (Blueprint $table) {
            $table->id('request_id'); // Using a specific primary key name

            // Foreign key to link to the users table
            $table->foreignId('user_id')->constrained('users'); 

            // Foreign key to link to the assets table
            $table->foreignId('asset_id')->constrained('assets', 'asset_id');

            $table->date('request_date'); // The date the request was made
            $table->date('return_date');  // The intended return date
            $table->text('reason');
            
            $table->string('status')->default('pending'); // e.g., pending, approved, rejected
            
            $table->timestamps(); // Adds `created_at` and `updated_at`
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_requests');
    }
};