<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilInterviewPerusahaan extends Model
{
    protected $table = 'hasil_interview';

    protected $fillable = ['interview_id', 'hasil', 'catatan'];

    public function interview()
    {
        return $this->belongsTo(InterviewPerusahaan::class, 'interview_id');
    }
}
