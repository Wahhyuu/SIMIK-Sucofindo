<?php
// database/migrations/2025_09_15_091938_create_barangs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('barang', function (Blueprint $table) {
            $table->bigIncrements('id_barang'); // <- lebih jelas dibanding default id
            $table->string('nama_barang');
            $table->string('tag_number')->nullable();
            $table->string('merk_tipe')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('warna')->nullable();
            $table->string('ukuran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('barang');
    }
};