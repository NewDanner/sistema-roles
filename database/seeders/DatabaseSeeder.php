<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador principal (omarqm)
        User::create([
            'name'     => 'Omar Quintero Mamani',
            'username' => 'omarqm',
            'email'    => 'omarqm@sistema.com',
            'password' => Hash::make('Omar411*'),
            'role'     => 'admin',
        ]);

        // 4 usuarios adicionales
        User::create([
            'name'     => 'Ana Garcia Lopez',
            'username' => 'anagarcia',
            'email'    => 'ana.garcia@sistema.com',
            'password' => Hash::make('Password123*'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Carlos Mendoza Rios',
            'username' => 'carlosmr',
            'email'    => 'carlos.mendoza@sistema.com',
            'password' => Hash::make('Password123*'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Laura Torres Vega',
            'username' => 'lauratv',
            'email'    => 'laura.torres@sistema.com',
            'password' => Hash::make('Password123*'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Miguel Flores Ruiz',
            'username' => 'miguelfr',
            'email'    => 'miguel.flores@sistema.com',
            'password' => Hash::make('Password123*'),
            'role'     => 'admin',
        ]);
    }
}
