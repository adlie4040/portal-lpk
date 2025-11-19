<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowonganPerusahaan extends Model
{
    protected $table = 'lowongan_perusahaan';

    protected $fillable = ['perusahaan_id', 'judul', 'deskripsi'];

    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanJepang::class, 'perusahaan_id');
    }
}
