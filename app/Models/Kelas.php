<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'program_id',
        'pengajar_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    public function program()
    {
        return $this->belongsTo(ProgramPelatihan::class, 'program_id');
    }

    public function pengajar()
    {
        return $this->belongsTo(Pengajar::class, 'pengajar_id');
    }

    public function siswa()
    {
        return $this->hasMany(SiswaKelas::class, 'kelas_id');
    }
}
