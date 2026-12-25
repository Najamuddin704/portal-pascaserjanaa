<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        $programStudis = ProgramStudi::latest()->paginate(10);

        return view('admin.program-studi.index', compact('programStudis'));
    }

    public function create(): View
    {
        return view('admin.program-studi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:program_studis,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'max:20'],
            'akreditasi' => ['nullable', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        ProgramStudi::create($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $programStudi): View
    {
        return view('admin.program-studi.edit', compact('programStudi'));
    }

    public function update(Request $request, ProgramStudi $programStudi): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:program_studis,kode,' . $programStudi->id],
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'max:20'],
            'akreditasi' => ['nullable', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $programStudi->update($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi): RedirectResponse
    {
        $programStudi->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
