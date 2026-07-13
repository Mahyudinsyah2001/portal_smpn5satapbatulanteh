<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Define roles
        $roles = ['Admin', 'Guru', 'Siswa', 'OrangTua'];
        
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Create Super Admin
        $admin = User::create([
            'name' => 'Administrator SIMSAT',
            'email' => 'admin@simsat.sch.id',
            'password' => Hash::make('password123'),
        ]);

        $admin->assignRole('Admin');
    }
}
