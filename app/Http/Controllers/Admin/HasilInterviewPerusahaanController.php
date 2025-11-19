<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHasilInterviewPerusahaanRequest;
use App\Http\Requests\UpdateHasilInterviewPerusahaanRequest;
use App\Models\HasilInterviewPerusahaan;
use App\Models\InterviewPerusahaan;

class HasilInterviewPerusahaanController extends Controller
{
    public function index()
    {
        $data = HasilInterviewPerusahaan::with('interview')->paginate(20);
        return view('admin.hasil_interview_perusahaan.index', compact('data'));
    }

    public function create()
    {
        $interview = InterviewPerusahaan::all();
        return view('admin.hasil_interview_perusahaan.create', compact('interview'));
    }

    public function store(StoreHasilInterviewPerusahaanRequest $request)
    {
        HasilInterviewPerusahaan::create($request->validated());
        return redirect()->route('admin.hasil-interview.index')->with('success', 'Hasil interview berhasil ditambahkan.');
    }

    public function show(HasilInterviewPerusahaan $hasil)
    {
        return view('admin.hasil_interview_perusahaan.show', compact('hasil'));
    }

    public function edit(HasilInterviewPerusahaan $hasil)
    {
        $interview = InterviewPerusahaan::all();
        return view('admin.hasil_interview_perusahaan.edit', compact('hasil', 'interview'));
    }

    public function update(UpdateHasilInterviewPerusahaanRequest $request, HasilInterviewPerusahaan $hasil)
    {
        $hasil->update($request->validated());
        return redirect()->route('admin.hasil-interview.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(HasilInterviewPerusahaan $hasil)
    {
        $hasil->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
