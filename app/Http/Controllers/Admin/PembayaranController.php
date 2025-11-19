<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembayaranRequest;
use App\Http\Requests\UpdatePembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;

class PembayaranController extends Controller
{
    public function index()
    {
        $data = Pembayaran::with('tagihan')->paginate(20);
        return view('admin.pembayaran.index', compact('data'));
    }

    public function create()
    {
        $tagihan = Tagihan::all();
        return view('admin.pembayaran.create', compact('tagihan'));
    }

    public function store(StorePembayaranRequest $request)
    {
        Pembayaran::create($request->validated());
        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function show(Pembayaran $pembayaran)
    {
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        $tagihan = Tagihan::all();
        return view('admin.pembayaran.edit', compact('pembayaran', 'tagihan'));
    }

    public function update(UpdatePembayaranRequest $request, Pembayaran $pembayaran)
    {
        $pembayaran->update($request->validated());
        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return back()->with('success', 'Pembayaran dihapus.');
    }
}
