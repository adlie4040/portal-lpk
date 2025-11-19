<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // ubah ke policy jika perlu
    }

    public function rules()
    {
        return [
            'name'      => 'sometimes|required|string|max:255',
            'email'     => 'sometimes|required|email|unique:users,email,' . $this->route('siswa')->id,
            'password'  => 'nullable|string|min:6|confirmed',
            'no_telp'   => 'nullable|string|max:30',
            'alamat'    => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ];
    }
}
