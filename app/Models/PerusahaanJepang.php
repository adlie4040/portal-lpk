<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanJepang extends Model
{
    protected $table = 'perusahaan_jepang';

    protected $fillable = ['nama', 'alamat', 'bidang'];

    public function lowongan()
    {
        return $this->hasMany(LowonganPerusahaan::class, 'perusahaan_id');
    }

    public function seleksi()
    {
        return $this->hasMany(SeleksiPerusahaan::class, 'perusahaan_id');
    }
}
