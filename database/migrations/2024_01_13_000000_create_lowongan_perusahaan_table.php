<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lowongan_perusahaan', function (Blueprint $table) {
            $table->id();

            // Relasi ke perusahaan jepang
            $table->foreignId('perusahaan_id')->constrained('perusahaan_jepang')->cascadeOnDelete();

            // Data lowongan
            $table->string('judul');        // WAJIB
            $table->text('deskripsi');      // WAJIB
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');  // WAJIB

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_perusahaan');
    }
};
