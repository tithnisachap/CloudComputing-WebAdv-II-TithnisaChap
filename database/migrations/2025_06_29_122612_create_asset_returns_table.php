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
    Schema::create('asset_returns', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('asset_type');
        $table->date('borrow_date');
        $table->string('photo_path'); // To store the path to the uploaded photo
        $table->text('reason')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_returns');
    }
};
