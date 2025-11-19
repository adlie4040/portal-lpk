<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('perusahaan_jepang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');       // WAJIB ADA
            $table->string('alamat');     // WAJIB ADA
            $table->string('kontak');     // WAJIB ADA
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaan_jepang');
    }
};
