<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fasilitas - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-2xl px-6 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Fasilitas</h1>
            <a href="{{ route('admin.fasilitas.index') }}" class="text-sm text-amber-400 hover:underline">
                ← Kembali ke Daftar Fasilitas
            </a>
        </div>

        <form action="{{ route('admin.fasilitas.update', $fasilitas) }}" method="POST"
              class="space-y-4 rounded-xl border border-slate-800 bg-slate-900/60 p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-200">Nama Fasilitas</label>
                <input type="text" name="nama" value="{{ old('nama', $fasilitas->nama) }}" required
                       class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                @error('nama') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $fasilitas->kategori) }}"
                       class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                @error('kategori') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $fasilitas->lokasi) }}"
                       class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                @error('lokasi') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                          class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
                @error('deskripsi') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.fasilitas.index') }}"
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
