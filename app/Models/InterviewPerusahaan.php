<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewPerusahaan extends Model
{
    protected $table = 'interview_perusahaan';

    protected $fillable = ['siswa_id', 'perusahaan_id', 'jadwal'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanJepang::class);
    }
}
