<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
{
    public function authorize()
    {
        // ubah sesuai policy jika dipakai
        return true;
    }

    public function rules()
    {
        return [
            'nama_kelas' => 'sometimes|required|string|max:255',
            'program_id' => 'sometimes|required|exists:program_pelatihan,id',
            'pengajar_id' => 'nullable|exists:pengajar,id',
            'tanggal_mulai' => 'sometimes|required|date',
            'tanggal_selesai' => 'sometimes|required|date|after_or_equal:tanggal_mulai',
            'status' => 'sometimes|required|in:aktif,selesai,nonaktif',
        ];
    }
}
