<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('keberangkatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('perusahaan_id')->constrained('perusahaan_jepang')->cascadeOnDelete();
            $table->date('tanggal_keberangkatan')->nullable();
            $table->string('bandara')->nullable();
            $table->string('no_penerbangan')->nullable();
            $table->string('status')->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keberangkatan');
    }
};
