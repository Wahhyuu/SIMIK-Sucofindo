<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mon_peralatan', function (Blueprint $table) {
            $table->id('id_mon');

            // Relasi ke barang
            $table->unsignedBigInteger('barang_id')->nullable();
            $table->foreign('barang_id')
                  ->references('id_barang')
                  ->on('barang')
                  ->onDelete('set null');

            // Data monitoring
            $table->enum('kondisi', ['Baik','Rusak Ringan','Rusak Berat']);
            $table->enum('status', ['Terpakai','Tidak Terpakai']);
            $table->string('no_sertifikat_kalibrasi')->nullable();
            $table->string('interval_kalibrasi')->nullable();
            $table->date('tanggal_kalibrasi')->nullable();
            $table->date('tanggal_berakhir_kalibrasi')->nullable();
            $table->enum('jenis_kalibrasi', ['Internal','Eksternal'])->nullable();
            $table->string('range_kapasitas')->nullable();
            $table->string('faktor_koreksi')->nullable();
            $table->enum('signifikan', ['Ya','Tidak']);

            // Relasi lain
            $table->char('unit_id', 3);
            $table->string('lembaga_id', 10);

            $table->timestamps();

            $table->foreign('unit_id')
                  ->references('unit_id')
                  ->on('unit_kerja_pemilik')
                  ->onDelete('cascade');

            $table->foreign('lembaga_id')
                  ->references('lembaga_id')
                  ->on('lembaga_kalibrasi')
                  ->onDelete('restrict');
        });
    }

    public function down(): void {
        Schema::dropIfExists('mon_peralatan');
    }
};