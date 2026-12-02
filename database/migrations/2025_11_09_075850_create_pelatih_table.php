<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Membuat tabel pelatih
     */
    public function up(): void
    {
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Data utama
            $table->string('foto')->nullable();
            $table->string('nama_lengkap', 150);
            $table->enum('gender', ['putra', 'putri']);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama', 50)->nullable();

            // Alamat wilayah (kode referensi ke tabel wilayah)
            $table->string('provinsi_kode', 20);
            $table->string('kabupaten_kode', 20);
            $table->string('kecamatan_kode', 20);
            $table->string('desa_kode', 20);
            $table->text('alamat_detail');

            // Bidang pelatihan
            $table->string('spesialisasi', 100)->nullable();
            $table->integer('pengalaman_tahun')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Undo migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('pelatih');
    }
};
