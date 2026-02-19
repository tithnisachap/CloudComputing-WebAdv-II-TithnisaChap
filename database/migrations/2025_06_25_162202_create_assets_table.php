<?php

/*
|--------------------------------------------------------------------------
| File: ..._create_assets_table.php
|--------------------------------------------------------------------------
|
| This is the corrected code for your assets migration.
|
*/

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
        Schema::create('assets', function (Blueprint $table) {
            $table->id('asset_id');
            $table->string('asset_name'); // This was the missing column
            $table->text('description')->nullable();
            $table->string('status')->default('available');
            $table->dateTime('buy_at')->nullable();
            $table->foreignId('category_id')->constrained('categories', 'category_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
