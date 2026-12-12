<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_musik', function (Blueprint $table) {
            $table->id('id_alat');
            $table->string('gambar')->nullable();
            $table->string('nama_alat', 100);
            $table->string('jenis', 50);
            $table->string('kondisi', 30)->default('Baik');
            $table->string('status', 30)->default('Tersedia');
            $table->string('merk', 60);
            $table->text('deskripsi')->nullable();
            $table->year('tahun_beli')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_musik');
    }
};
