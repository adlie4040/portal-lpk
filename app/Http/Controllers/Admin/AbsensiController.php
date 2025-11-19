<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsensiRequest;
use App\Http\Requests\UpdateAbsensiRequest;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\User;

class AbsensiController extends Controller
{
    public function index()
    {
        $data = Absensi::with(['kelas', 'siswa'])->paginate(20);
        return view('admin.absensi.index', compact('data'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $siswa = User::all();
        return view('admin.absensi.create', compact('kelas', 'siswa'));
    }

    public function store(StoreAbsensiRequest $request)
    {
        Absensi::create($request->validated());
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil dibuat.');
    }

    public function show(Absensi $absensi)
    {
        return view('admin.absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $kelas = Kelas::all();
        $siswa = User::all();
        return view('admin.absensi.edit', compact('absensi', 'kelas', 'siswa'));
    }

    public function update(UpdateAbsensiRequest $request, Absensi $absensi)
    {
        $absensi->update($request->validated());
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return back()->with('success', 'Absensi berhasil dihapus.');
    }
}
