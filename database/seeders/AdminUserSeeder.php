<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Administrator role
        $adminRole = Role::where('name', 'Administrator')->first();

        // Create Admin User
        $admin = User::create([
            'uuid' => Str::uuid(),
            'role_id' => $adminRole->id,
            'name' => 'Administrator',
            'email' => 'admin@taskflow.com',
            'password' => Hash::make('password'),
            'phone' => '+62812345678',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Assign Administrator role to user
        $admin->assignRole('Administrator');

        // Create Manager User
        $managerRole = Role::where('name', 'Manager')->first();
        $manager = User::create([
            'uuid' => Str::uuid(),
            'role_id' => $managerRole->id,
            'name' => 'Manager Demo',
            'email' => 'manager@taskflow.com',
            'password' => Hash::make('password'),
            'phone' => '+62812345679',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $manager->assignRole('Manager');

        // Create Staff User
        $staffRole = Role::where('name', 'Staff')->first();
        $staff = User::create([
            'uuid' => Str::uuid(),
            'role_id' => $staffRole->id,
            'name' => 'Staff Demo',
            'email' => 'staff@taskflow.com',
            'password' => Hash::make('password'),
            'phone' => '+62812345680',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $staff->assignRole('Staff');
    }
}
