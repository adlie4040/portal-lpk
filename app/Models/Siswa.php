<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'siswa';

    protected $fillable = [
    'user_id',
    'nis',
    'id_ktp',
    'nama',
    'email',
    'no_hp',
    'tanggal_lahir',
    'umur',
    'jenis_kelamin',
    'alamat',
    'asal_sekolah',
    'asal_lpk',
    'status',
    'catatan',
    'tanggal_daftar',
    ];

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'siswa_kelas');
    }
}
