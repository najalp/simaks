<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wasits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('foto')->nullable();
            $table->string('nama_lengkap', 150);
            $table->enum('gender', ['putra', 'putri']);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama', 50);
            $table->string('provinsi_kode', 20)->nullable();
            $table->string('kabupaten_kode', 20)->nullable();
            $table->string('kecamatan_kode', 20)->nullable();
            $table->string('desa_kode', 20)->nullable();
            $table->string('alamat_detail', 255)->nullable();
            $table->string('lisensi', 100)->nullable(); // contoh: Nasional, Internasional
            $table->string('tingkat', 100)->nullable(); // contoh: Level 1, 2, 3
            $table->integer('pengalaman_tahun')->nullable()->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wasits');
    }
};
