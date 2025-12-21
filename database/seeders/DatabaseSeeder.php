<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'Admin',
        ]);

        \App\Models\User::create([
            'name' => 'Karyawan',
            'email' => 'karyawan@example.com',
            'password' => bcrypt('password'),
            'role' => 'Karyawan',
        ]);

        \App\Models\LeaveType::create(['name' => 'Cuti Tahunan', 'description' => 'Cuti tahunan']);
        \App\Models\LeaveType::create(['name' => 'Cuti Sakit', 'description' => 'Cuti karena sakit']);
        \App\Models\LeaveType::create(['name' => 'Cuti Sakit', 'description' => 'Lainnya']);
    }
}
