<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\JadwalSeminar;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class JadwalSeminarController extends Controller
{
    public function index()
    {
        $jadwals = JadwalSeminar::with(['dosen', 'programStudi'])
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('admin.jadwal-seminar.index', compact('jadwals'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama')->get();
        $prodis = ProgramStudi::orderBy('nama')->get();

        return view('admin.jadwal-seminar.create', compact('dosens', 'prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:50',
            'mahasiswa_nama' => 'required|string|max:255',
            'nim' => 'required|string|max:30',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|string|max:20',
            'ruangan' => 'required|string|max:100',
            'dosen_id' => 'nullable|exists:dosens,id',
            'program_studi_id' => 'required|exists:program_studis,id',
        ]);

        JadwalSeminar::create($validated);

        return redirect()->route('admin.jadwal-seminar.index')
            ->with('success', 'Jadwal seminar berhasil ditambahkan.');
    }

    public function edit(JadwalSeminar $jadwalSeminar)
    {
        $dosens = Dosen::orderBy('nama')->get();
        $prodis = ProgramStudi::orderBy('nama')->get();

        return view('admin.jadwal-seminar.edit', compact('jadwalSeminar', 'dosens', 'prodis'));
    }

    public function update(Request $request, JadwalSeminar $jadwalSeminar)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:50',
            'mahasiswa_nama' => 'required|string|max:255',
            'nim' => 'required|string|max:30',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|string|max:20',
            'ruangan' => 'required|string|max:100',
            'dosen_id' => 'nullable|exists:dosens,id',
            'program_studi_id' => 'required|exists:program_studis,id',
        ]);

        $jadwalSeminar->update($validated);

        return redirect()->route('admin.jadwal-seminar.index')
            ->with('success', 'Jadwal seminar berhasil diperbarui.');
    }

    public function destroy(JadwalSeminar $jadwalSeminar)
    {
        $jadwalSeminar->delete();

        return redirect()->route('admin.jadwal-seminar.index')
            ->with('success', 'Jadwal seminar berhasil dihapus.');
    }
}
