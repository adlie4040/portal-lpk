<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLowonganPerusahaanRequest;
use App\Http\Requests\UpdateLowonganPerusahaanRequest;
use App\Models\LowonganPerusahaan;
use App\Models\PerusahaanJepang;

class LowonganPerusahaanController extends Controller
{
    public function index()
    {
        $data = LowonganPerusahaan::with('perusahaan')->paginate(20);
        return view('admin.lowongan_perusahaan.index', compact('data'));
    }

    public function create()
    {
        $perusahaan = PerusahaanJepang::all();
        return view('admin.lowongan_perusahaan.create', compact('perusahaan'));
    }

    public function store(StoreLowonganPerusahaanRequest $request)
    {
        LowonganPerusahaan::create($request->validated());
        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan berhasil dibuat.');
    }

    public function show(LowonganPerusahaan $lowongan)
    {
        return view('admin.lowongan_perusahaan.show', compact('lowongan'));
    }

    public function edit(LowonganPerusahaan $lowongan)
    {
        $perusahaan = PerusahaanJepang::all();
        return view('admin.lowongan_perusahaan.edit', compact('lowongan', 'perusahaan'));
    }

    public function update(UpdateLowonganPerusahaanRequest $request, LowonganPerusahaan $lowongan)
    {
        $lowongan->update($request->validated());
        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(LowonganPerusahaan $lowongan)
    {
        $lowongan->delete();
        return back()->with('success', 'Lowongan berhasil dihapus.');
    }
}
