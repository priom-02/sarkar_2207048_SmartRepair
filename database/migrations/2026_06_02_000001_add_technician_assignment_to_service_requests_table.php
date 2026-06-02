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
            // Technician assignment fields
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null')->after('user_id');
            $table->decimal('proposed_rate', 8, 2)->nullable()->after('cost');
            $table->enum('technician_status', ['pending', 'accepted', 'rejected'])->default('pending')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropForeignIdFor('users', 'technician_id');
            $table->dropColumn(['technician_id', 'proposed_rate', 'technician_status']);
        });
    }
};
