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
        Schema::table('users', function (Blueprint $table) {
            // Add role column (customer or technician)
            $table->enum('role', ['customer', 'technician'])->default('customer')->after('address');
            
            // Technician-specific fields
            $table->integer('years_of_experience')->nullable()->after('role');
            $table->string('license_number')->nullable()->after('years_of_experience');
            $table->decimal('hourly_rate', 8, 2)->nullable()->after('license_number');
            $table->json('skills')->nullable()->after('hourly_rate'); // Stores array of skills
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'years_of_experience', 'license_number', 'hourly_rate', 'skills']);
        });
    }
};
