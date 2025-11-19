<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKeberangkatanRequest;
use App\Http\Requests\UpdateKeberangkatanRequest;
use App\Models\Keberangkatan;
use App\Models\User;

class KeberangkatanController extends Controller
{
    public function index()
    {
        $data = Keberangkatan::with('siswa')->paginate(20);
        return view('admin.keberangkatan.index', compact('data'));
    }

    public function create()
    {
        $siswa = User::all();
        return view('admin.keberangkatan.create', compact('siswa'));
    }

    public function store(StoreKeberangkatanRequest $request)
    {
        Keberangkatan::create($request->validated());
        return redirect()->route('admin.keberangkatan.index')->with('success', 'Data keberangkatan berhasil ditambahkan.');
    }

    public function show(Keberangkatan $keberangkatan)
    {
        return view('admin.keberangkatan.show', compact('keberangkatan'));
    }

    public function edit(Keberangkatan $keberangkatan)
    {
        $siswa = User::all();
        return view('admin.keberangkatan.edit', compact('keberangkatan', 'siswa'));
    }

    public function update(UpdateKeberangkatanRequest $request, Keberangkatan $keberangkatan)
    {
        $keberangkatan->update($request->validated());
        return redirect()->route('admin.keberangkatan.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(Keberangkatan $keberangkatan)
    {
        $keberangkatan->delete();
        return back()->with('success', 'Data keberangkatan dihapus.');
    }
}
