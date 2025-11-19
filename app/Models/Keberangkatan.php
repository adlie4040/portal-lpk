<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keberangkatan extends Model
{
    protected $table = 'keberangkatan';

    protected $fillable = ['siswa_id', 'tanggal_keberangkatan'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
