<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // relasi ke tagihan
            $table->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();

            // kolom sesuai seeder
            $table->integer('jumlah');          // ⭐ WAJIB (seeder isi 2500000)
            $table->date('tanggal');            // ⭐ WAJIB (diisi now() pada seeder)

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
