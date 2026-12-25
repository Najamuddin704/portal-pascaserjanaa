<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Seminar - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-3xl px-6 py-8 space-y-6">
        <div class="border-b border-slate-800 pb-5">
            <h1 class="text-2xl font-bold text-white">Edit Jadwal Seminar</h1>
            <a href="{{ route('admin.jadwal-seminar.index') }}" class="text-sm text-amber-400 hover:underline">
                ← Kembali ke Jadwal Seminar
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-rose-500/40 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.jadwal-seminar.update', $jadwalSeminar) }}" method="POST"
              class="space-y-4 rounded-xl border border-slate-800 bg-slate-900/60 p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Judul Seminar / Tesis *</label>
                <input type="text" name="judul" value="{{ old('judul', $jadwalSeminar->judul) }}" required
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Jenis Seminar *</label>
                    <input type="text" name="jenis" value="{{ old('jenis', $jadwalSeminar->jenis) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Ruangan *</label>
                    <input type="text" name="ruangan" value="{{ old('ruangan', $jadwalSeminar->ruangan) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Nama Mahasiswa *</label>
                    <input type="text" name="mahasiswa_nama" value="{{ old('mahasiswa_nama', $jadwalSeminar->mahasiswa_nama) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">NIM *</label>
                    <input type="text" name="nim" value="{{ old('nim', $jadwalSeminar->nim) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Dosen Pembimbing</label>
                    <select name="dosen_id"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->id }}" @selected(old('dosen_id', $jadwalSeminar->dosen_id) == $dosen->id)>
                                {{ $dosen->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Program Studi *</label>
                    <select name="program_studi_id" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach ($prodis as $prodi)
                            <option value="{{ $prodi->id }}" @selected(old('program_studi_id', $jadwalSeminar->program_studi_id) == $prodi->id)>
                                {{ $prodi->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Tanggal Seminar *</label>
                    <input type="date" name="tanggal"
                           value="{{ old('tanggal', optional($jadwalSeminar->tanggal)->format('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Jam Mulai *</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwalSeminar->jam_mulai) }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-800 pt-4">
                <a href="{{ route('admin.jadwal-seminar.index') }}"
                   class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                    Batal
                </a>
                <button type="submit"
                        style="background-color: #fbbf24; color: #0f172a;"
                        class="inline-flex items-center rounded-lg bg-amber-400 px-5 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300">
                    Update
                </button>
            </div>
        </form>
    </div>
</body>
</html>
