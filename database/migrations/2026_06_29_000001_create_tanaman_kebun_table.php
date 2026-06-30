<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel tanaman_kebun untuk menyimpan data tanaman
     */
    public function up(): void
    {
        Schema::create('tanaman_kebun', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Data tanaman
            $table->string('nama_tanaman', 100);
            $table->string('jenis', 50);
            $table->integer('umur')->comment('Umur tanaman dalam bulan');
            $table->string('lokasi_penanaman', 100);
            $table->string('jenis_perawatan', 100);

            // File gambar
            $table->string('gambar')->nullable()->comment('Path ke file gambar tanaman');

            // Deskripsi tambahan
            $table->text('deskripsi')->nullable();

            // Timestamps
            $table->timestamps();

            // Index untuk performa query
            $table->index('jenis');
            $table->index('lokasi_penanaman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanaman_kebun');
    }
};
