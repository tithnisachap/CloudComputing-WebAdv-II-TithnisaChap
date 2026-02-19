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
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->increments('log_id'); // Primary key, auto-incrementing
            $table->unsignedInteger('asset_id'); // Foreign key to assets table
            $table->date('maintenance_date'); // Date of maintenance
            $table->string('maintenance_type'); // e.g., 'Repair', 'Checkup', 'Calibration'
            $table->text('description')->nullable(); // Details of work done
            $table->decimal('cost', 10, 2)->nullable(); // Cost of maintenance
            $table->unsignedBigInteger('performed_by_user_id')->nullable(); // User who logged the maintenance

            $table->timestamps(); // created_at and updated_at

            // Foreign key constraints
            $table->foreign('asset_id')->references('asset_id')->on('assets')->onDelete('cascade');
            $table->foreign('performed_by_user_id')->references('user_id')->on('user')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};