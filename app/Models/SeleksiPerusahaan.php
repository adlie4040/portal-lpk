<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeleksiPerusahaan extends Model
{
    protected $table = 'seleksi_perusahaan';

    protected $fillable = ['perusahaan_id', 'kelas_id', 'tanggal'];

    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanJepang::class, 'perusahaan_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
