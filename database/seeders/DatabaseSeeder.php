<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create roles: admin, hrd, manager, karyawan
        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $hrd = User::create([
            'name' => 'hrd',
            'email' => 'hrd@example.com',
            'password' => Hash::make('password'),
            'role' => 'hrd',
        ]);

        $manager = User::create([
            'name' => 'manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Create two employees assigned to manager
        $k1 = User::create([
            'name' => 'karyawan1',
            'email' => 'karyawan1@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'manager_id' => $manager->id,
        ]);

        $k2 = User::create([
            'name' => 'karyawan2',
            'email' => 'karyawan2@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'manager_id' => $manager->id,
        ]);

        \App\Models\LeaveType::create(['name' => 'Cuti Tahunan', 'description' => 'Cuti tahunan']);
        \App\Models\LeaveType::create(['name' => 'Cuti Sakit', 'description' => 'Cuti karena sakit']);
        \App\Models\LeaveType::create(['name' => 'Lainnya', 'description' => 'Lainnya']);

        // Create example leave applications for testing approval flows
        $typeTahunan = \App\Models\LeaveType::where('name', 'Cuti Tahunan')->first();
        $typeSakit = \App\Models\LeaveType::where('name', 'Cuti Sakit')->first();

        \App\Models\LeaveApplication::create([
            'user_id' => $k1->id,
            'leave_type_id' => $typeTahunan->id,
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(9)->toDateString(),
            'reason' => 'Liburan keluarga',
            'status' => 'pending',
        ]);

        \App\Models\LeaveApplication::create([
            'user_id' => $k2->id,
            'leave_type_id' => $typeSakit->id,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(8)->toDateString(),
            'reason' => 'Sakit',
            'status' => 'approved',
        ]);

        \App\Models\LeaveApplication::create([
            'user_id' => $k1->id,
            'leave_type_id' => $typeSakit->id,
            'start_date' => now()->subDays(3)->toDateString(),
            'end_date' => now()->subDays(1)->toDateString(),
            'reason' => 'Keperluan mendadak',
            'status' => 'rejected',
        ]);
    }
}
