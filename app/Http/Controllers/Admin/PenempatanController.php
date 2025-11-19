<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penempatan;
use App\Models\User;
use App\Models\PerusahaanJepang;

class PenempatanController extends Controller
{
    public function index()
    {
        $data = Penempatan::with(['siswa', 'perusahaan'])->paginate(20);
        return view('admin.penempatan.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        $perusahaan = PerusahaanJepang::all();
        return view('admin.penempatan.create', compact('siswa', 'perusahaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'perusahaan_id' => 'required|exists:perusahaan_jepang,id',
            'tanggal_penempatan' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        Penempatan::create($request->only('siswa_id','perusahaan_id','tanggal_penempatan','keterangan'));

        return redirect()->route('admin.penempatan.index')->with('success','Penempatan berhasil dibuat.');
    }

    public function show(Penempatan $penempatan)
    {
        $penempatan->load(['siswa','perusahaan']);
        return view('admin.penempatan.show', compact('penempatan'));
    }

    public function edit(Penempatan $penempatan)
    {
        $siswa = User::all();
        $perusahaan = PerusahaanJepang::all();
        return view('admin.penempatan.edit', compact('penempatan','siswa','perusahaan'));
    }

    public function update(Request $request, Penempatan $penempatan)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'perusahaan_id' => 'required|exists:perusahaan_jepang,id',
            'tanggal_penempatan' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $penempatan->update($request->only('siswa_id','perusahaan_id','tanggal_penempatan','keterangan'));

        return redirect()->route('admin.penempatan.index')->with('success','Penempatan berhasil diperbarui.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $penempatan->delete();
        return back()->with('success','Penempatan berhasil dihapus.');
    }
}
