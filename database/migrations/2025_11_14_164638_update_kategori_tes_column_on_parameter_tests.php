<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parameter_tests', function (Blueprint $table) {
            $table->string('kategori_tes', 150)->change();
        });
    }

    public function down(): void
    {
        // OPTIONAL: restore enum - tidak wajib
        $table->enum('kategori_tes', [
            'Medical Check Up',
            'Antropometri',
            'Body Composition',
            'Riwayat Penyakit',
            'Laboratory',
            'Tes Fisik',
            'Tes Psikologi',
            'Tes Keterampilan'
        ])->change();
    }
};
