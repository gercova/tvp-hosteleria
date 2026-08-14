<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EmpresaSeeder::class,
            UserSeeder::class,
            SalonSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
