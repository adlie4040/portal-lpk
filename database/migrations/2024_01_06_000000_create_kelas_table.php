<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();

            $table->string('nama_kelas');

            // Tambahan — agar sesuai dashboard & seeder ❤️
            $table->text('deskripsi')->nullable();

            // Relasi ke program pelatihan
            $table->foreignId('program_id')
                  ->constrained('program_pelatihan')
                  ->cascadeOnDelete();

            // Relasi ke pengajar
            $table->foreignId('pengajar_id')
                  ->nullable()
                  ->constrained('pengajar')
                  ->nullOnDelete();

            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            $table->enum('status', ['aktif', 'selesai', 'nonaktif'])->default('aktif');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
