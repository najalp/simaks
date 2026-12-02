<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan pembaruan struktur tabel atlets
     */
    public function up(): void
    {
        Schema::table('atlets', function (Blueprint $table) {
            // 🔹 Relasi ke tabel users
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->onDelete('cascade');

            // 🔹 Kode wilayah administratif
            $table->string('provinsi_kode', 20)->nullable()->after('agama');
            $table->string('kabupaten_kode', 20)->nullable()->after('provinsi_kode');
            $table->string('kecamatan_kode', 20)->nullable()->after('kabupaten_kode');
            $table->string('desa_kode', 20)->nullable()->after('kecamatan_kode');

            // 🔹 Alamat detail (jalan, blok, nomor rumah, dsb.)
            $table->string('alamat_detail', 255)->nullable()->after('desa_kode');
        });
    }

    /**
     * Kembalikan perubahan (rollback)
     */
    public function down(): void
    {
        Schema::table('atlets', function (Blueprint $table) {
            // Hapus relasi dan kolom tambahan
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'provinsi_kode',
                'kabupaten_kode',
                'kecamatan_kode',
                'desa_kode',
                'alamat_detail',
            ]);
        });
    }
};
