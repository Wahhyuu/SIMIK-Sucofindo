<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LembagaKalibrasi;

class LembagaKalibrasiSeeder extends Seeder
{
    public function run(): void
    {
        LembagaKalibrasi::create([
            'lembaga_id' => 'LK01',
            'nama_lembaga' => 'Lab Kalibrasi Banjarmasin',
            'alamat' => 'Jl. Veteran No.10',
            'no_hp' => '08123456789',
            'email' => 'lab.bjm@sima.com',
            'status' => 'Aktif'
        ]);
    }
}