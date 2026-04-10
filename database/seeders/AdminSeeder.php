<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@numeriq.com'],
            [
                'name' => 'Administrador Numeriq',
                'password' => Hash::make('admin123'),
                'role' => 'admin' // Asegurándonos de que tenga rol admin si la tabla lo permite
            ]
        );
    }
}
