<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atlet_id')->constrained('atlets')->onDelete('cascade');
            $table->foreignId('parameter_test_id')->constrained('parameter_tests')->onDelete('cascade');
            $table->date('tanggal_tes')->nullable();
            $table->string('nilai')->nullable();
            $table->text('catatan')->nullable();
            $table->string('penguji')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_tests');
    }
};
