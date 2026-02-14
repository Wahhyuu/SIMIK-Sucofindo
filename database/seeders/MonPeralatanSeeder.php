<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MonPeralatan;
use App\Models\Barang;

class MonPeralatanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua barang yang ada
        $barangs = Barang::all();

        foreach ($barangs as $barang) {
            MonPeralatan::create([
                'barang_id' => $barang->id_barang,
                'kondisi' => fake()->randomElement(['Baik']),
                'status' => fake()->randomElement(['Terpakai']),
                'no_sertifikat_kalibrasi' => fake()->bothify('CERT-####'),
                'interval_kalibrasi' => fake()->randomElement(['1 Tahun']),
                'tanggal_kalibrasi' => fake()->date(),
                'tanggal_berakhir_kalibrasi' => fake()->date(),
                'jenis_kalibrasi' => fake()->randomElement(['Eksternal']),
                'range_kapasitas' => fake()->randomElement(['0-100','100-200','200-500']),
                'faktor_koreksi' => fake()->randomFloat(2, 0.8, 1.2),
                'signifikan' => fake()->randomElement(['Ya','Tidak']),
                'unit_id' => 'BJM', // sesuaikan dengan data unit yang ada
                'lembaga_id' => 'LK01', // sesuaikan dengan data lembaga yang ada
            ]);
        }
    }
}
