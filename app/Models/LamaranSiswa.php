<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LamaranSiswa extends Model
{
    protected $table = 'lamaran_siswa';

    protected $fillable = ['siswa_id', 'lowongan_id', 'status'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function lowongan()
    {
        return $this->belongsTo(LowonganPerusahaan::class, 'lowongan_id');
    }
}
