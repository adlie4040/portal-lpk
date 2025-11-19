<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajar extends Model
{
    protected $table = 'pengajar';

    protected $fillable = [
        'nama', 'email', 'no_telp', 'keahlian', 'status'
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'pengajar_id');
    }
}
