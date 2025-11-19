<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'kelas_id', 'pengajar_id', 'hari', 'jam'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pengajar()
    {
        return $this->belongsTo(Pengajar::class);
    }
}
