<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('unit_kerja_pemilik', function (Blueprint $table) {
            $table->char('unit_id', 3)->primary();
            $table->string('nama_unit');
            $table->text('alamat')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', ['Aktif','Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('unit_kerja_pemilik');
    }
};