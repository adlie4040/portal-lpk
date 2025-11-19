<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramPelatihan extends Model
{
    protected $table = 'program_pelatihan';

    protected $fillable = ['nama_program', 'deskripsi'];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'program_id');
    }
}
