<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitKerjaPemilik;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['unit_id'=>'BJM','nama_unit'=>'Cabang Banjarmasin'],
            ['unit_id'=>'UP1','nama_unit'=>'Unit Pelayanan 1'],
            ['unit_id'=>'UP2','nama_unit'=>'Unit Pelayanan 2'],
            ['unit_id'=>'UP3','nama_unit'=>'Unit Pelayanan 3'],
            ['unit_id'=>'UP4','nama_unit'=>'Unit Pelayanan 4'],
            ['unit_id'=>'UP5','nama_unit'=>'Unit Pelayanan 5'],
            ['unit_id'=>'UP6','nama_unit'=>'Unit Pelayanan 6'],
            ['unit_id'=>'UP7','nama_unit'=>'Unit Pelayanan 7'],
        ];

        foreach ($units as $u) {
            UnitKerjaPemilik::create($u);
        }
    }
}