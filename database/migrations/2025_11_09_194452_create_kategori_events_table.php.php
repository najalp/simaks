<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Membuat tabel kategori_events
     */
    public function up(): void
    {
        Schema::create('kategori_events', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 150)->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Undo migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_events');
    }
};
