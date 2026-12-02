<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom baru ke tabel pengurus
     */
    public function up(): void
{
    Schema::table('pengurus', function (Blueprint $table) {
        // Tambah kolom password hanya jika belum ada
        if (!Schema::hasColumn('pengurus', 'password')) {
            $table->string('password')->after('email');
        }

        // Tambah kolom remember_token jika belum ada
        if (!Schema::hasColumn('pengurus', 'remember_token')) {
            $table->rememberToken()->after('password');
        }

        // Ganti kolom alamat → alamat_detail (jika belum diganti)
        if (Schema::hasColumn('pengurus', 'alamat') && !Schema::hasColumn('pengurus', 'alamat_detail')) {
            $table->renameColumn('alamat', 'alamat_detail');
        }

        // Tambah kolom wilayah jika belum ada
        foreach (['provinsi_kode', 'kabupaten_kode', 'kecamatan_kode', 'desa_kode'] as $col) {
            if (!Schema::hasColumn('pengurus', $col)) {
                $table->string($col, 20)->nullable()->after('role_id');
            }
        }
    });
}


    /**
     * Rollback perubahan
     */
    public function down(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->dropColumn([
                'password',
                'remember_token',
                'provinsi_kode',
                'kabupaten_kode',
                'kecamatan_kode',
                'desa_kode',
            ]);

            // Kembalikan nama kolom jika di-rollback
            $table->renameColumn('alamat_detail', 'alamat');
        });
    }
};
