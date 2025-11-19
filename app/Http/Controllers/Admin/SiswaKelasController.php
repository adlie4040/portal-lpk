<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiswaKelasRequest;
use App\Http\Requests\UpdateSiswaKelasRequest;
use App\Models\SiswaKelas;
use App\Models\Kelas;
use App\Models\User;

class SiswaKelasController extends Controller
{
    public function index()
    {
        $data = SiswaKelas::with(['kelas', 'siswa'])->paginate(20);
        return view('admin.siswa_kelas.index', compact('data'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $siswa = User::all();
        return view('admin.siswa_kelas.create', compact('kelas', 'siswa'));
    }

    public function store(StoreSiswaKelasRequest $request)
    {
        SiswaKelas::create($request->validated());
        return redirect()->route('admin.siswa_kelas.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(SiswaKelas $siswaKelas)
    {
        return view('admin.siswa_kelas.show', compact('siswaKelas'));
    }

    public function edit(SiswaKelas $siswaKelas)
    {
        $kelas = Kelas::all();
        $siswa = User::all();
        return view('admin.siswa_kelas.edit', compact('siswaKelas', 'kelas', 'siswa'));
    }

    public function update(UpdateSiswaKelasRequest $request, SiswaKelas $siswaKelas)
    {
        $siswaKelas->update($request->validated());
        return redirect()->route('admin.siswa_kelas.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(SiswaKelas $siswaKelas)
    {
        $siswaKelas->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
