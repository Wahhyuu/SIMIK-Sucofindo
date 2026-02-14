<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'tag_number' => 'BRG001',
            'nama_barang' => 'Timbangan Digital',
            'merk_tipe' => 'Ohaus Scout',
            'serial_number' => 'SN12345',
            'warna' => 'Putih',
            'ukuran' => '20x30 cm'
        ]);
    }
}