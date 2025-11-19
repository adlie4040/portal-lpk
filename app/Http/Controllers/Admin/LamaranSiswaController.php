<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLamaranSiswaRequest;
use App\Http\Requests\UpdateLamaranSiswaRequest;
use App\Models\LamaranSiswa;
use App\Models\LowonganPerusahaan;
use App\Models\User;

class LamaranSiswaController extends Controller
{
    public function index()
    {
        $data = LamaranSiswa::with(['lowongan', 'siswa'])->paginate(20);
        return view('admin.lamaran_siswa.index', compact('data'));
    }

    public function create()
    {
        $lowongan = LowonganPerusahaan::all();
        $siswa = User::all();
        return view('admin.lamaran_siswa.create', compact('lowongan', 'siswa'));
    }

    public function store(StoreLamaranSiswaRequest $request)
    {
        LamaranSiswa::create($request->validated());
        return redirect()->route('admin.lamaran-siswa.index')->with('success', 'Lamaran berhasil ditambahkan.');
    }

    public function show(LamaranSiswa $lamaran)
    {
        return view('admin.lamaran_siswa.show', compact('lamaran'));
    }

    public function edit(LamaranSiswa $lamaran)
    {
        $lowongan = LowonganPerusahaan::all();
        $siswa = User::all();
        return view('admin.lamaran_siswa.edit', compact('lamaran', 'lowongan', 'siswa'));
    }

    public function update(UpdateLamaranSiswaRequest $request, LamaranSiswa $lamaran)
    {
        $lamaran->update($request->validated());
        return redirect()->route('admin.lamaran-siswa.index')->with('success', 'Lamaran berhasil diperbarui.');
    }

    public function destroy(LamaranSiswa $lamaran)
    {
        $lamaran->delete();
        return back()->with('success', 'Lamaran berhasil dihapus.');
    }
}
