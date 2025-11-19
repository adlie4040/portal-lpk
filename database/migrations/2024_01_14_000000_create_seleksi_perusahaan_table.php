<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seleksi_perusahaan', function (Blueprint $table) {
            $table->id();

            // Relasi ke lowongan
            $table->foreignId('lowongan_id')->constrained('lowongan_perusahaan')->cascadeOnDelete();

            // Data seleksi
            $table->string('judul');
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seleksi_perusahaan');
    }
};
