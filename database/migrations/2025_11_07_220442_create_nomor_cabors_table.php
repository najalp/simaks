<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_cabors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_cabors')->onDelete('cascade');
            $table->string('nama_nomor', 150);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_cabors');
    }
};
