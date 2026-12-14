<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@disaster.test'],
            ['name' => 'Admin BPBD', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'pelapor@disaster.test'],
            ['name' => 'Warga Pelapor', 'password' => Hash::make('password123'), 'role' => 'pelapor']
        );
    }
}