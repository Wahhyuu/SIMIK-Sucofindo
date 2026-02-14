<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonPeralatan extends Model
{
    use HasFactory;

    // Tabel yang dipakai
    protected $table = 'mon_peralatan';

    // Primary key custom
    protected $primaryKey = 'id_mon';

    // Mass assignment
    protected $fillable = [
        'barang_id',
        'kondisi',
        'status',
        'no_sertifikat_kalibrasi',
        'interval_kalibrasi',
        'tanggal_kalibrasi',
        'tanggal_berakhir_kalibrasi',
        'jenis_kalibrasi',
        'range_kapasitas',
        'faktor_koreksi',
        'signifikan',
        'unit_id',
        'lembaga_id',
    ];

    // Relasi ke tabel barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id_barang');
    }

    // Relasi ke tabel unit_kerja_pemilik
    public function unit()
    {
        return $this->belongsTo(UnitKerjaPemilik::class, 'unit_id', 'unit_id');
    }

    // Relasi ke tabel lembaga_kalibrasi
    public function lembaga()
    {
        return $this->belongsTo(LembagaKalibrasi::class, 'lembaga_id', 'lembaga_id');
    }
}