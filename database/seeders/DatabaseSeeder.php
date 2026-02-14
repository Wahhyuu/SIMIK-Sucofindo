<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UnitKerjaSeeder::class,
            UserSeeder::class,
            BarangSeeder::class,
            LembagaKalibrasiSeeder::class,
            MonPeralatanSeeder::class,
        ]);
    }
}