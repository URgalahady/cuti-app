<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Normalize existing role values to lowercase to avoid ALTER errors
        DB::statement("UPDATE users SET role = LOWER(role)");

        // Modify enum to include manager and hrd
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','karyawan','manager','hrd') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ensure all existing roles fit into the smaller enum before altering.
        // Map any non-admin/karyawan roles to 'admin' to avoid truncation errors.
        DB::statement("UPDATE users SET role = 'admin' WHERE role NOT IN ('admin','karyawan')");
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','karyawan') NOT NULL");
    }
};
