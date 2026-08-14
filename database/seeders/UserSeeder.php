<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@tpv.local'], [
            'name' => 'Administrador',
            'password' => Hash::make('admin123'),
            'rol' => 'admin',
            'pin' => '1234',
            'activo' => true,
        ]);

        User::updateOrCreate(['email' => 'gerente@tpv.local'], [
            'name' => 'Gerente Demo',
            'password' => Hash::make('gerente123'),
            'rol' => 'gerente',
            'pin' => '2222',
            'activo' => true,
        ]);

        User::updateOrCreate(['email' => 'cajero@tpv.local'], [
            'name' => 'Cajero Demo',
            'password' => Hash::make('cajero123'),
            'rol' => 'cajero',
            'pin' => '3333',
            'activo' => true,
        ]);

        User::updateOrCreate(['email' => 'camarero@tpv.local'], [
            'name' => 'Camarero Demo',
            'password' => Hash::make('camarero123'),
            'rol' => 'camarero',
            'pin' => '4444',
            'activo' => true,
        ]);

        User::updateOrCreate(['email' => 'cocina@tpv.local'], [
            'name' => 'Cocina Demo',
            'password' => Hash::make('cocina123'),
            'rol' => 'cocina',
            'pin' => '5555',
            'activo' => true,
        ]);
    }
}
