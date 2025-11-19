<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('interview_perusahaan', function (Blueprint $table) {
            $table->id();

            // Relasi ke lamaran siswa
            $table->foreignId('lamaran_id')->constrained('lamaran_siswa')->cascadeOnDelete();

            $table->dateTime('jadwal')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_perusahaan');
    }
};
