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
        Schema::create('invitations', function (Blueprint $table) {
            $table->increments('id'); // Primary key
            $table->string('email')->unique(); // Email of the invited user
            $table->string('role'); // Role of the invited user (e.g., 'admin', 'borrower')
            $table->string('token')->unique(); // Unique invitation token
            $table->timestamp('expires_at'); // Expiration date of the invitation
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};