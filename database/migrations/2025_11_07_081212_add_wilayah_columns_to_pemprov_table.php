<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemprov', function (Blueprint $table) {
            $table->string('provinsi_kode', 20)->nullable()->after('logo');
            $table->string('kabupaten_kode', 20)->nullable()->after('provinsi_kode');
            $table->string('kecamatan_kode', 20)->nullable()->after('kabupaten_kode');
            $table->string('desa_kode', 20)->nullable()->after('kecamatan_kode');
            $table->text('alamat_detail')->nullable()->after('desa_kode');
        });
    }

    public function down(): void
    {
        Schema::table('pemprov', function (Blueprint $table) {
            $table->dropColumn(['provinsi_kode', 'kabupaten_kode', 'kecamatan_kode', 'desa_kode', 'alamat_detail']);
        });
    }
};
