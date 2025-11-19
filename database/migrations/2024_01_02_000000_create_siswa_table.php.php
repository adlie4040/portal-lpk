<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();

            // Relasi ke user
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Identitas dasar
            $table->string('nis')->nullable()->unique();
            $table->string('id_ktp')->nullable();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('no_hp')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('umur')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->text('alamat')->nullable();

            // Tambahan permintaan kamu ❤️
            $table->string('asal_sekolah')->nullable();
            $table->string('asal_lpk')->nullable();

            // Status
            $table->string('status')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal_daftar')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
