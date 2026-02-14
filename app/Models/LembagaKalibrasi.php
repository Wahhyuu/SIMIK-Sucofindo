<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LembagaKalibrasi extends Model
{
    protected $table = 'lembaga_kalibrasi'; // nama tabel

    protected $primaryKey = 'lembaga_id';   // nama primary key

    public $incrementing = false; // karena bukan auto increment
    protected $keyType = 'string'; // kalau PK char/varchar

    protected $fillable = [
        'lembaga_id',
        'nama_lembaga',
        'alamat',
        'no_hp',
        'email',
        'status',
    ];

    public function monitoring() {
        return $this->hasMany(MonPeralatan::class, 'lembaga_id', 'lembaga_id');
    }

}