@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-semibold mb-4">Edit Profil</h1>

        {{-- Tampilkan pesan sukses --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tampilkan error validasi --}}
        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="mt-1 block w-full border rounded-md p-2" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="mt-1 block w-full border rounded-md p-2" />
                </div>
            </div>

            <div class="mt-4 flex items-center space-x-3">
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>

    {{-- Danger zone: delete account --}}
    <div class="mt-6 bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-red-700 mb-3">Hapus Akun</h2>
        <p class="text-sm text-gray-600 mb-4">Menghapus akun akan menghapus data profil Anda secara permanen.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
            @csrf
            @method('DELETE')

            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Hapus Akun Saya
            </button>
        </form>
    </div>
</div>
@endsection
