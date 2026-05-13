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
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            // Berelasi dengan tabel users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('modul'); // Cth: 'Barang Masuk' / 'Barang Keluar'
            $table->text('aksi'); // Cth: 'Menambahkan 50 Rim Kertas HVS'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
