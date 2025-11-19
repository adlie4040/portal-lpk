<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hasil_interview', function (Blueprint $table) {
            $table->id();

            // relasi ke interview_perusahaan
            $table->foreignId('interview_id')->constrained('interview_perusahaan')->cascadeOnDelete();

            // hasil interview
            $table->enum('hasil', ['diterima', 'ditolak', 'cadangan'])->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_interview');
    }
};
