<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parameter_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabor_id')->constrained()->cascadeOnDelete();
            $table->enum('kategori_tes', [
                'Medical Check Up',
                'Antropometri',
                'Body Composition',
                'Riwayat Penyakit',
                'Laboratory',
                'Tes Fisik',
                'Tes Psikologi',
                'Tes Keterampilan'
            ]);
            $table->string('nama_parameter');
            $table->string('satuan')->nullable();
            $table->enum('tipe_input', ['text', 'number', 'select', 'date', 'textarea']);
            $table->json('opsi')->nullable(); // untuk opsi select
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parameter_tests');
    }
};
