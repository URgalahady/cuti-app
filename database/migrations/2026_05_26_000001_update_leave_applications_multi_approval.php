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
        Schema::table('leave_applications', function (Blueprint $table) {
            // Add manager approval fields
            $table->enum('manager_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null')->after('manager_status');
            $table->text('manager_notes')->nullable()->after('manager_id');
            
            // Add HRD validation fields
            $table->enum('hrd_status', ['pending', 'approved', 'rejected'])->default('pending')->after('manager_notes');
            $table->foreignId('hrd_id')->nullable()->constrained('users')->onDelete('set null')->after('hrd_status');
            $table->text('hrd_notes')->nullable()->after('hrd_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
            $table->dropForeign(['hrd_id']);
            $table->dropColumn(['manager_status', 'manager_id', 'manager_notes', 'hrd_status', 'hrd_id', 'hrd_notes']);
        });
    }
};
