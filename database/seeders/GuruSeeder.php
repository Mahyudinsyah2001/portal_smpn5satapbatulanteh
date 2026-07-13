<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::firstOrCreate(
            ['email' => 'guru@simsat.sch.id'],
            [
                'name' => 'Bapak/Ibu Guru',
                'password' => Hash::make('password123'),
            ]
        );
        $guru->assignRole('Guru');
    }
}
