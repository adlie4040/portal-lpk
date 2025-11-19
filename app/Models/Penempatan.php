<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    protected $table = 'penempatan';

    protected $fillable = ['siswa_id', 'perusahaan_id', 'tanggal_penempatan'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanJepang::class, 'perusahaan_id');
    }
}
