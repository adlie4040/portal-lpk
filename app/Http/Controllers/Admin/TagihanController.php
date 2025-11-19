<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagihanRequest;
use App\Http\Requests\UpdateTagihanRequest;
use App\Models\Tagihan;
use App\Models\User;

class TagihanController extends Controller
{
    public function index()
    {
        $data = Tagihan::with('siswa')->paginate(20);
        return view('admin.tagihan.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        return view('admin.tagihan.create', compact('siswa'));
    }

    public function store(StoreTagihanRequest $request)
    {
        Tagihan::create($request->validated());
        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load('pembayaran');
        return view('admin.tagihan.show', compact('tagihan'));
    }

    public function edit(Tagihan $tagihan)
    {
        $siswa = User::all();
        return view('admin.tagihan.edit', compact('tagihan', 'siswa'));
    }

    public function update(UpdateTagihanRequest $request, Tagihan $tagihan)
    {
        $tagihan->update($request->validated());
        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function destroy(Tagihan $tagihan)
    {
        $tagihan->delete();
        return back()->with('success', 'Tagihan berhasil dihapus.');
    }
}
