<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();

            // relasi ke siswa
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();

            // Kolom wajib
            $table->string('judul');         // ⭐ WAJIB (agar match dengan seeder)
            $table->integer('jumlah');       // jumlah tagihan
            $table->enum('status', ['belum bayar', 'lunas'])->default('belum bayar');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
