<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDokumenSiswaRequest;
use App\Http\Requests\UpdateDokumenSiswaRequest;
use App\Models\DokumenSiswa;
use App\Models\User;

class DokumenSiswaController extends Controller
{
    public function index()
    {
        $data = DokumenSiswa::with('siswa')->paginate(20);
        return view('admin.dokumen_siswa.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        return view('admin.dokumen_siswa.create', compact('siswa'));
    }

    public function store(StoreDokumenSiswaRequest $request)
    {
        DokumenSiswa::create($request->validated());
        return redirect()->route('admin.dokumen-siswa.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function show(DokumenSiswa $dokumenSiswa)
    {
        return view('admin.dokumen_siswa.show', compact('dokumenSiswa'));
    }

    public function edit(DokumenSiswa $dokumenSiswa)
    {
        $siswa = User::all();
        return view('admin.dokumen_siswa.edit', compact('dokumenSiswa', 'siswa'));
    }

    public function update(UpdateDokumenSiswaRequest $request, DokumenSiswa $dokumenSiswa)
    {
        $dokumenSiswa->update($request->validated());
        return redirect()->route('admin.dokumen-siswa.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(DokumenSiswa $dokumenSiswa)
    {
        $dokumenSiswa->delete();
        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
