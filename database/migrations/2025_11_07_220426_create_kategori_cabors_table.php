<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_cabors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabor_id')->constrained('cabors')->onDelete('cascade');
            $table->string('nama_kategori', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_cabors');
    }
};
