<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKategoriTesTable extends Migration
{
    public function up()
    {
        Schema::create('kategori_tes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 150);
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kategori_tes');
    }
}
