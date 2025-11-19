<?php

namespace App\Exports;

use App\Models\CalonSiswaLain;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CalonSiswaLainExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return CalonSiswaLain::orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'NIS', 'NIK', 'Nama', 'Email', 'No HP', 'Alamat',
            'Tanggal Lahir', 'Umur', 'JK', 'Asal Sekolah',
            'Angkatan', 'Kelas', 'Ortu', 'Status', 'Catatan', 'Tgl Daftar'
        ];
    }

    public function map($row): array
    {
        return [
            $row->nis,
            $row->id_ktp,
            $row->nama,
            $row->email,
            $row->no_hp,
            $row->alamat,
            $row->tanggal_lahir ? $row->tanggal_lahir->format('d-m-Y') : '',
            $row->umur,
            $row->jenis_kelamin,
            $row->asal_sekolah,
            $row->angkatan,
            $row->kelas,
            $row->nama_orang_tua,
            $row->status,
            $row->catatan,
            $row->tanggal_daftar ? $row->tanggal_daftar->format('d-m-Y') : '',
        ];
    }
}
