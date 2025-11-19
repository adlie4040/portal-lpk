<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    protected $table = 'ujian';

    protected $fillable = ['kelas_id', 'tanggal_ujian', 'jenis'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function hasil()
    {
        return $this->hasMany(HasilUjian::class, 'ujian_id');
    }
}
