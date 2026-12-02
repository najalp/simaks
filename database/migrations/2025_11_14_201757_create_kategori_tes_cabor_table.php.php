<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_tes_cabor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabor_id')->constrained('cabors')->cascadeOnDelete();
            $table->foreignId('kategori_tes_id')->constrained('kategori_tes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['cabor_id', 'kategori_tes_id'], 'kategori_tes_cabor_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_tes_cabor');
    }
};
