<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenSiswa extends Model
{
    protected $table = 'dokumen_siswa';

    protected $fillable = [
        'siswa_id', 'jenis_dokumen', 'nama_file', 'path_file',
        'tanggal_upload', 'keterangan'
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
