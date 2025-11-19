<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
{
    public function authorize()
    {
        // ubah menjadi gate/policy jika perlu, mis: return $this->user()->can('create', Kelas::class);
        return true;
    }

    public function rules()
    {
        return [
            'nama_kelas' => 'required|string|max:255',
            'program_id' => 'required|exists:program_pelatihan,id',
            'pengajar_id' => 'nullable|exists:pengajar,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,selesai,nonaktif',
        ];
    }
}
