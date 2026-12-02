<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Tambah kolom kategori_tes_id (nullable dulu, biar aman migrasi)
        Schema::table('parameter_tests', function (Blueprint $table) {
            $table->foreignId('kategori_tes_id')
                ->nullable()
                ->after('cabor_id')
                ->constrained('kategori_tes')
                ->nullOnDelete();
        });

        // 2) Migrasi data dari kolom lama "kategori_tes" (string) ke id master di kategori_tes
        $rows = DB::table('parameter_tests')
            ->select('id', 'kategori_tes')
            ->get();

        foreach ($rows as $row) {
            if (!$row->kategori_tes) {
                continue;
            }

            $kategori = DB::table('kategori_tes')
                ->where('nama_kategori', $row->kategori_tes)
                ->first();

            if ($kategori) {
                DB::table('parameter_tests')
                    ->where('id', $row->id)
                    ->update([
                        'kategori_tes_id' => $kategori->id,
                    ]);
            }
        }

        // 3) Hapus kolom lama "kategori_tes"
        Schema::table('parameter_tests', function (Blueprint $table) {
            $table->dropColumn('kategori_tes');
        });
    }

    public function down(): void
    {
        // 1) Tambah lagi kolom string kategori_tes
        Schema::table('parameter_tests', function (Blueprint $table) {
            $table->string('kategori_tes', 150)->nullable()->after('cabor_id');
        });

        // 2) (Opsional) isi lagi nama_kategori berdasarkan kategori_tes_id
        $rows = DB::table('parameter_tests')
            ->join('kategori_tes', 'kategori_tes.id', '=', 'parameter_tests.kategori_tes_id')
            ->select('parameter_tests.id', 'kategori_tes.nama_kategori')
            ->get();

        foreach ($rows as $row) {
            DB::table('parameter_tests')
                ->where('id', $row->id)
                ->update([
                    'kategori_tes' => $row->nama_kategori,
                ]);
        }

        // 3) Hapus foreign key + kolom kategori_tes_id
        Schema::table('parameter_tests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_tes_id');
        });
    }
};
