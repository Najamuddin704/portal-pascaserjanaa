<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-3xl px-6 py-8 space-y-6">
        <div class="border-b border-slate-800 pb-5">
            <h1 class="text-2xl font-bold text-white">Edit Dosen</h1>
            <a href="{{ route('admin.dosen.index') }}" class="text-sm text-amber-400 hover:underline">
                ← Kembali ke Daftar Dosen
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

        <form action="{{ route('admin.dosen.update', $dosen) }}" method="POST" enctype="multipart/form-data"
              class="space-y-4 rounded-xl border border-slate-800 bg-slate-900/60 p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">NIDN *</label>
                <input type="text" name="nidn" value="{{ old('nidn', $dosen->nidn) }}" required
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama', $dosen->nama) }}" required
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Gelar</label>
                <input type="text" name="gelar" value="{{ old('gelar', $dosen->gelar) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Jabatan Fungsional</label>
                <input type="text" name="jabatan_fungsional" value="{{ old('jabatan_fungsional', $dosen->jabatan_fungsional) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Bidang Keahlian</label>
                <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Program Studi</label>
                <select name="program_studi_id"
                        class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                    <option value="">-- Pilih Prodi --</option>
                    @foreach ($prodis as $prodi)
                        <option value="{{ $prodi->id }}" @selected(old('program_studi_id', $dosen->program_studi_id) == $prodi->id)>
                            {{ $prodi->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Foto</label>
                @if ($dosen->foto)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $dosen->foto) }}"
                             alt="{{ $dosen->nama }}"
                             class="h-14 w-14 rounded-full object-cover border border-slate-700">
                        <span class="text-xs text-slate-400">Foto saat ini</span>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-300 file:mr-3 file:rounded file:border-0 file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-amber-300">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.dosen.index') }}"
                   class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300">
                    Update
                </button>
            </div>
        </form>
    </div>
</body>
</html>
