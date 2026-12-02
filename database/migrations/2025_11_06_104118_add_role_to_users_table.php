<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Instruksi untuk MENAMBAHKAN kolom 'role'
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')
                  ->default('user')      // Nilai default-nya adalah 'user'
                  ->after('email');     // Posisikan setelah kolom 'email' (opsional)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Instruksi untuk MENGHAPUS kolom 'role' jika migrasi dibatalkan
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};