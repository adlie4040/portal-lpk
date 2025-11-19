<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNilaiRequest;
use App\Http\Requests\UpdateNilaiRequest;
use App\Models\Nilai;
use App\Models\User;
use App\Models\Kelas;

class NilaiController extends Controller
{
    public function index()
    {
        $data = Nilai::with(['siswa', 'kelas'])->paginate(20);
        return view('admin.nilai.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        $kelas = Kelas::all();
        return view('admin.nilai.create', compact('siswa', 'kelas'));
    }

    public function store(StoreNilaiRequest $request)
    {
        Nilai::create($request->validated());
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function show(Nilai $nilai)
    {
        return view('admin.nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $siswa = User::all();
        $kelas = Kelas::all();
        return view('admin.nilai.edit', compact('nilai', 'siswa', 'kelas'));
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai)
    {
        $nilai->update($request->validated());
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return back()->with('success', 'Nilai berhasil dihapus.');
    }
}
