<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    // nama tabel sesuai DB kamu
    protected $table = 'barang';

    // primary key sesuai DB (bukan 'id')
    protected $primaryKey = 'id_barang';

    // auto increment
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_barang',
        'tag_number',
        'merk_tipe',
        'serial_number',
        'warna',
        'ukuran',
    ];

        // App\Models\Barang.php
    public function monitoring()
    {
        return $this->hasMany(\App\Models\MonPeralatan::class, 'barang_id', 'id_barang');
    }
}