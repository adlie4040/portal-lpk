@extends('layouts.admin')

@section('title', 'Tambah Siswa')

@section('content')

<h1 class="text-xl font-bold mb-4">Tambah Siswa</h1>

<form action="{{ route('siswa.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label>Nama</label>
        <input type="text" name="nama" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label>NIK</label>
        <input type="text" name="nik" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" class="w-full border rounded p-2">
    </div>

    <div>
        <label>Kelas</label>
        <select name="kelas_id[]" class="w-full border rounded p-2" multiple>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</form>

@endsection
