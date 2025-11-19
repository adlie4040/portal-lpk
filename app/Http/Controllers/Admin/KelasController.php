<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Models\Kelas;
use App\Models\ProgramPelatihan;
use App\Models\Pengajar;

class KelasController extends Controller
{
    public function index()
    {
        $data = Kelas::with(['program', 'pengajar'])->paginate(20);
        return view('admin.kelas.index', compact('data'));
    }

    public function create()
    {
        $programs = ProgramPelatihan::all();
        $pengajars = Pengajar::all();
        return view('admin.kelas.create', compact('programs', 'pengajars'));
    }

    public function store(StoreKelasRequest $request)
    {
        Kelas::create($request->validated());
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function show(Kelas $kelas)
    {
        $kelas->load(['program', 'pengajar', 'siswa']);
        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas)
    {
        $programs = ProgramPelatihan::all();
        $pengajars = Pengajar::all();
        return view('admin.kelas.edit', compact('kelas', 'programs', 'pengajars'));
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas)
    {
        $kelas->update($request->validated());
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}
