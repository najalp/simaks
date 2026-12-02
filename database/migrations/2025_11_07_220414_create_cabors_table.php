<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_cabor', 150);
            $table->enum('gender', ['putra', 'putri'])->default('putra');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabors');
    }
};
