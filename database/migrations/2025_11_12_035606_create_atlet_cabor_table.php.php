<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atlet_cabor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atlet_id')->constrained('atlets')->onDelete('cascade');
            $table->foreignId('cabor_id')->constrained('cabors')->onDelete('cascade');
            $table->foreignId('kategori_cabor_id')->nullable()->constrained('kategori_cabors')->onDelete('set null');
            $table->foreignId('nomor_cabor_id')->nullable()->constrained('nomor_cabors')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atlet_cabor');
    }
};
