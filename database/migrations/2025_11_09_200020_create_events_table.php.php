<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')->constrained('kategori_events')->onDelete('cascade');
            $table->foreignId('cabor_id')->constrained('cabors')->onDelete('cascade');
            $table->string('nama_event');
            $table->string('tingkat_event')->nullable(); // contoh: Provinsi, Nasional
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('tempat_pelaksanaan');
            $table->string('penyelenggara')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status_event', ['Segera Hadir', 'Sedang Berjalan', 'Selesai'])->default('Segera Hadir');
            $table->string('poster')->nullable(); // upload poster
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
