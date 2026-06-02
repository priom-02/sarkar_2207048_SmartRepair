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
        Schema::table('service_requests', function (Blueprint $table) {
            // Update the enum to include 'approved' status
            $table->enum('technician_status', ['pending', 'accepted', 'rejected', 'approved'])
                ->default('pending')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->enum('technician_status', ['pending', 'accepted', 'rejected'])
                ->default('pending')
                ->change();
        });
    }
};
