<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePerusahaanJepangRequest;
use App\Http\Requests\UpdatePerusahaanJepangRequest;
use App\Models\PerusahaanJepang;

class PerusahaanJepangController extends Controller
{
    public function index()
    {
        $data = PerusahaanJepang::paginate(20);
        return view('admin.perusahaan_jepang.index', compact('data'));
    }

    public function create()
    {
        return view('admin.perusahaan_jepang.create');
    }

    public function store(StorePerusahaanJepangRequest $request)
    {
        PerusahaanJepang::create($request->validated());
        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan Jepang berhasil ditambahkan.');
    }

    public function show(PerusahaanJepang $perusahaanJepang)
    {
        return view('admin.perusahaan_jepang.show', compact('perusahaanJepang'));
    }

    public function edit(PerusahaanJepang $perusahaanJepang)
    {
        return view('admin.perusahaan_jepang.edit', compact('perusahaanJepang'));
    }

    public function update(UpdatePerusahaanJepangRequest $request, PerusahaanJepang $perusahaanJepang)
    {
        $perusahaanJepang->update($request->validated());
        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan Jepang berhasil diperbarui.');
    }

    public function destroy(PerusahaanJepang $perusahaanJepang)
    {
        $perusahaanJepang->delete();
        return back()->with('success', 'Data perusahaan Jepang berhasil dihapus.');
    }
}
