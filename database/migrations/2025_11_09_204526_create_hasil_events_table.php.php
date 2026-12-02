<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hasil_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('atlet_id')->nullable()->constrained('atlets')->nullOnDelete();
            $table->string('kontingen')->nullable();
            $table->enum('medali', ['Emas', 'Perak', 'Perunggu', 'Tidak Ada'])->default('Tidak Ada');
            $table->string('cabang_nomor')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_events');
    }
};
