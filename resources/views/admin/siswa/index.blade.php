@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')

<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Data Siswa</h1>

    <a href="{{ route('siswa.create') }}"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
        + Tambah Siswa
    </a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" value="{{ $search }}"
        placeholder="Cari nama / NIK..."
        class="px-4 py-2 w-64 border rounded-lg">
</form>

<div class="bg-white shadow rounded-lg p-4">
    <table class="w-full">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Nama</th>
                <th>NIK</th>
                <th>Email</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswa as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->nama }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->status }}</td>

                    <td class="text-right space-x-2">

                        <a href="{{ route('siswa.edit', $item->id) }}"
                            class="text-blue-600 font-medium">Edit</a>

                        <form action="{{ route('siswa.destroy', $item->id) }}"
                            method="POST"
                            class="inline-block"
                            onsubmit="return confirm('Hapus siswa ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 font-medium">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $siswa->links() }}
    </div>

</div>

@endsection
