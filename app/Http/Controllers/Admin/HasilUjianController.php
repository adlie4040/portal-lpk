<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHasilUjianRequest;
use App\Http\Requests\UpdateHasilUjianRequest;
use App\Models\HasilUjian;
use App\Models\User;
use App\Models\Ujian;

class HasilUjianController extends Controller
{
    public function index()
    {
        $data = HasilUjian::with(['siswa', 'ujian'])->paginate(20);
        return view('admin.hasil_ujian.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        $ujian = Ujian::all();
        return view('admin.hasil_ujian.create', compact('siswa', 'ujian'));
    }

    public function store(StoreHasilUjianRequest $request)
    {
        HasilUjian::create($request->validated());
        return redirect()->route('admin.hasil-ujian.index')->with('success', 'Hasil ujian berhasil ditambahkan.');
    }

    public function show(HasilUjian $hasilUjian)
    {
        return view('admin.hasil_ujian.show', compact('hasilUjian'));
    }

    public function edit(HasilUjian $hasilUjian)
    {
        $siswa = User::all();
        $ujian = Ujian::all();
        return view('admin.hasil_ujian.edit', compact('hasilUjian', 'siswa', 'ujian'));
    }

    public function update(UpdateHasilUjianRequest $request, HasilUjian $hasilUjian)
    {
        $hasilUjian->update($request->validated());
        return redirect()->route('admin.hasil-ujian.index')->with('success', 'Hasil ujian berhasil diperbarui.');
    }

    public function destroy(HasilUjian $hasilUjian)
    {
        $hasilUjian->delete();
        return back()->with('success', 'Hasil ujian berhasil dihapus.');
    }
}
