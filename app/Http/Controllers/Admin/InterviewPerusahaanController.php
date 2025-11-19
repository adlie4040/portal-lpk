<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInterviewPerusahaanRequest;
use App\Http\Requests\UpdateInterviewPerusahaanRequest;
use App\Models\InterviewPerusahaan;
use App\Models\LamaranSiswa;

class InterviewPerusahaanController extends Controller
{
    public function index()
    {
        $data = InterviewPerusahaan::with('lamaran')->paginate(20);
        return view('admin.interview_perusahaan.index', compact('data'));
    }

    public function create()
    {
        $lamaran = LamaranSiswa::all();
        return view('admin.interview_perusahaan.create', compact('lamaran'));
    }

    public function store(StoreInterviewPerusahaanRequest $request)
    {
        InterviewPerusahaan::create($request->validated());
        return redirect()->route('admin.interview-perusahaan.index')->with('success', 'Interview berhasil ditambahkan.');
    }

    public function show(InterviewPerusahaan $interview)
    {
        return view('admin.interview_perusahaan.show', compact('interview'));
    }

    public function edit(InterviewPerusahaan $interview)
    {
        $lamaran = LamaranSiswa::all();
        return view('admin.interview_perusahaan.edit', compact('interview', 'lamaran'));
    }

    public function update(UpdateInterviewPerusahaanRequest $request, InterviewPerusahaan $interview)
    {
        $interview->update($request->validated());
        return redirect()->route('admin.interview-perusahaan.index')->with('success', 'Interview berhasil diperbarui.');
    }

    public function destroy(InterviewPerusahaan $interview)
    {
        $interview->delete();
        return back()->with('success', 'Interview berhasil dihapus.');
    }
}
