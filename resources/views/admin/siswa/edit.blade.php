@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')

<h1 class="text-xl font-bold mb-4">Edit Siswa</h1>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $siswa->nama }}" class="w-full border rounded p-2">
    </div>

    <div>
        <label>NIK</label>
        <input type="text" name="nik" value="{{ $siswa->nik }}" class="w-full border rounded p-2">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ $siswa->email }}" class="w-full border rounded p-2">
    </div>

    <div>
        <label>Kelas</label>
        <select name="kelas_id[]" class="w-full border rounded p-2" multiple>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}"
                    @if($siswa->kelas->contains($k->id)) selected @endif>
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
</form>

@endsection
