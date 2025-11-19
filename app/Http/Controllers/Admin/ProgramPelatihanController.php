<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramPelatihanRequest;
use App\Http\Requests\UpdateProgramPelatihanRequest;
use App\Models\ProgramPelatihan;

class ProgramPelatihanController extends Controller
{
    public function index()
    {
        $data = ProgramPelatihan::paginate(20);
        return view('admin.program_pelatihan.index', compact('data'));
    }

    public function create()
    {
        return view('admin.program_pelatihan.create');
    }

    public function store(StoreProgramPelatihanRequest $request)
    {
        ProgramPelatihan::create($request->validated());
        return redirect()->route('admin.programs.index')->with('success', 'Program pelatihan berhasil dibuat.');
    }

    public function show(ProgramPelatihan $program)
    {
        return view('admin.program_pelatihan.show', compact('program'));
    }

    public function edit(ProgramPelatihan $program)
    {
        return view('admin.program_pelatihan.edit', compact('program'));
    }

    public function update(UpdateProgramPelatihanRequest $request, ProgramPelatihan $program)
    {
        $program->update($request->validated());
        return redirect()->route('admin.programs.index')->with('success', 'Program pelatihan berhasil diperbarui.');
    }

    public function destroy(ProgramPelatihan $program)
    {
        $program->delete();
        return back()->with('success', 'Program pelatihan berhasil dihapus.');
    }
}
