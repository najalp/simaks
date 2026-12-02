<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void      
    {
            Schema::create('tenaga_pendukung', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150);
            $table->string('email', 100)->nullable()->unique();
            $table->string('no_hp', 30)->nullable();
            $table->string('peran', 150)->nullable();
            $table->text('sertifikasi')->nullable();
            $table->string('foto')->nullable();
            $table->string('provinsi_kode', 20)->nullable();
            $table->string('kabupaten_kode', 20)->nullable();
            $table->string('kecamatan_kode', 20)->nullable();
            $table->string('desa_kode', 20)->nullable();
            $table->text('alamat_detail')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tenaga_pendukung');
    }
};