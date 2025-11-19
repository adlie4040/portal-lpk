<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengajarRequest;
use App\Http\Requests\UpdatePengajarRequest;
use App\Models\Pengajar;

class PengajarController extends Controller
{
    public function index()
    {
        $data = Pengajar::paginate(20);
        return view('admin.pengajar.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pengajar.create');
    }

    public function store(StorePengajarRequest $request)
    {
        Pengajar::create($request->validated());
        return redirect()->route('admin.pengajars.index')->with('success', 'Pengajar berhasil dibuat.');
    }

    public function show(Pengajar $pengajar)
    {
        return view('admin.pengajar.show', compact('pengajar'));
    }

    public function edit(Pengajar $pengajar)
    {
        return view('admin.pengajar.edit', compact('pengajar'));
    }

    public function update(UpdatePengajarRequest $request, Pengajar $pengajar)
    {
        $pengajar->update($request->validated());
        return redirect()->route('admin.pengajars.index')->with('success', 'Pengajar berhasil diperbarui.');
    }

    public function destroy(Pengajar $pengajar)
    {
        $pengajar->delete();
        return back()->with('success', 'Pengajar berhasil dihapus.');
    }
}
