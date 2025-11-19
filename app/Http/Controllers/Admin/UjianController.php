<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUjianRequest;
use App\Http\Requests\UpdateUjianRequest;
use App\Models\Ujian;
use App\Models\Kelas;

class UjianController extends Controller
{
    public function index()
    {
        $data = Ujian::with('kelas')->paginate(20);
        return view('admin.ujian.index', compact('data'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.ujian.create', compact('kelas'));
    }

    public function store(StoreUjianRequest $request)
    {
        Ujian::create($request->validated());
        return redirect()->route('admin.ujian.index')->with('success', 'Ujian berhasil dibuat.');
    }

    public function show(Ujian $ujian)
    {
        return view('admin.ujian.show', compact('ujian'));
    }

    public function edit(Ujian $ujian)
    {
        $kelas = Kelas::all();
        return view('admin.ujian.edit', compact('ujian', 'kelas'));
    }

    public function update(UpdateUjianRequest $request, Ujian $ujian)
    {
        $ujian->update($request->validated());
        return redirect()->route('admin.ujian.index')->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(Ujian $ujian)
    {
        $ujian->delete();
        return back()->with('success', 'Ujian berhasil dihapus.');
    }
}
