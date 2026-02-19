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
        Schema::create('request_logs', function (Blueprint $table) {
            $table->id('log_id');

            // Foreign key for the asset request
            // This now correctly points to the 'request_id' column in the 'asset_requests' table
            $table->foreignId('asset_request_id')
                  ->constrained('asset_requests', 'request_id') 
                  ->onDelete('cascade');

            // Foreign key for the user who made the change
            // This assumes your 'users' table has a primary key named 'id'
            $table->foreignId('changed_by')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('role')->nullable();
            $table->string('status_from')->nullable();
            $table->string('status_to')->nullable();
            $table->dateTime('change_time')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_logs');
    }
};