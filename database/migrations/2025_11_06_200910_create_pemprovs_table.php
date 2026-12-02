<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemprov', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150); // Nama Pemprov (Misal: KONI Jawa Barat)
            $table->string('email', 100)->unique();
            $table->string('password'); // Password untuk login
            $table->rememberToken();
            $table->string('logo')->nullable(); // Path/Nama file Logo
            $table->text('alamat')->nullable();
            
            // Kolom relasi ke tabel roles
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemprov');
    }
};