<?php

namespace App\Exports;

use App\Models\CalonSiswaHSI;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CalonSiswaHSIExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return CalonSiswaHSI::orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'NIS',
            'NIK',
            'Nama',
            'Email',
            'No HP',
            'Tgl Lahir',
            'Umur',
            'JK',
            'Asal Sekolah',
            'Angkatan',
            'Kelas',
            'Ortu',
            'Alamat',
            'Status',
            'Catatan',
            'Tgl Daftar'
        ];
    }

    public function map($s): array
    {
        return [
            $s->nis,
            "'" . $s->id_ktp,
            $s->nama,
            $s->email,
            $s->no_hp,
            optional($s->tanggal_lahir)->format('d-m-Y'),
            $s->umur,
            $s->jenis_kelamin,
            $s->asal_sekolah,
            $s->angkatan,
            $s->kelas,
            $s->nama_orang_tua,
            $s->alamat,
            $s->status,
            $s->catatan,
            optional($s->tanggal_daftar)->format('d-m-Y'),
        ];
    }
}

