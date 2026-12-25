<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with('programStudi')->latest()->paginate(10);

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        $prodis = ProgramStudi::orderBy('nama')->get();

        return view('admin.dosen.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|max:30|unique:dosens,nidn',
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'jabatan_fungsional' => 'nullable|string|max:150',
            'bidang_keahlian' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'program_studi_id' => 'nullable|exists:program_studis,id',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('dosen', 'public');
        }

        Dosen::create($validated);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        $prodis = ProgramStudi::orderBy('nama')->get();

        return view('admin.dosen.edit', compact('dosen', 'prodis'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|max:30|unique:dosens,nidn,' . $dosen->id,
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'jabatan_fungsional' => 'nullable|string|max:150',
            'bidang_keahlian' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'program_studi_id' => 'nullable|exists:program_studis,id',
        ]);

        if ($request->hasFile('foto')) {
            if ($dosen->foto) {
                Storage::disk('public')->delete($dosen->foto);
            }
            $validated['foto'] = $request->file('foto')->store('dosen', 'public');
        }

        $dosen->update($validated);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->foto) {
            Storage::disk('public')->delete($dosen->foto);
        }

        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
