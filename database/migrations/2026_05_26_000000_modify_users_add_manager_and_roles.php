<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Expand role enum to include manager and hrd (raw SQL for portability)
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','karyawan','manager','hrd') NOT NULL DEFAULT 'karyawan'");

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('manager_id')->nullable()->after('role');
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
            $table->dropColumn('manager_id');
        });

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','karyawan') NOT NULL DEFAULT 'karyawan'");
    }
};
