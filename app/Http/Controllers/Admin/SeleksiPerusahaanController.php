<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSeleksiPerusahaanRequest;
use App\Http\Requests\UpdateSeleksiPerusahaanRequest;
use App\Models\SeleksiPerusahaan;
use App\Models\LowonganPerusahaan;
use App\Models\User;

class SeleksiPerusahaanController extends Controller
{
    public function index()
    {
        $data = SeleksiPerusahaan::with(['lowongan', 'siswa'])->paginate(20);
        return view('admin.seleksi_perusahaan.index', compact('data'));
    }

    public function create()
    {
        $lowongan = LowonganPerusahaan::all();
        $siswa = User::all();
        return view('admin.seleksi_perusahaan.create', compact('lowongan', 'siswa'));
    }

    public function store(StoreSeleksiPerusahaanRequest $request)
    {
        SeleksiPerusahaan::create($request->validated());
        return redirect()->route('admin.seleksi-perusahaan.index')->with('success', 'Seleksi berhasil ditambahkan.');
    }

    public function show(SeleksiPerusahaan $seleksi)
    {
        return view('admin.seleksi_perusahaan.show', compact('seleksi'));
    }

    public function edit(SeleksiPerusahaan $seleksi)
    {
        $lowongan = LowonganPerusahaan::all();
        $siswa = User::all();
        return view('admin.seleksi_perusahaan.edit', compact('seleksi', 'lowongan', 'siswa'));
    }

    public function update(UpdateSeleksiPerusahaanRequest $request, SeleksiPerusahaan $seleksi)
    {
        $seleksi->update($request->validated());
        return redirect()->route('admin.seleksi-perusahaan.index')->with('success', 'Seleksi berhasil diperbarui.');
    }

    public function destroy(SeleksiPerusahaan $seleksi)
    {
        $seleksi->delete();
        return back()->with('success', 'Seleksi berhasil dihapus.');
    }
}
