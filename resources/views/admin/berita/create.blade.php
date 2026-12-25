<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-3xl px-6 py-8 space-y-6">
        <div class="border-b border-slate-800 pb-5">
            <h1 class="text-2xl font-bold text-white">Tambah Berita</h1>
            <a href="{{ route('admin.berita.index') }}" class="text-sm text-amber-400 hover:underline">
                ← Kembali ke Daftar Berita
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

        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-4 rounded-xl border border-slate-800 bg-slate-900/60 p-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Judul *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis') }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Ringkasan</label>
                <textarea name="ringkasan" rows="2"
                          class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">{{ old('ringkasan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Konten *</label>
                <textarea name="konten" rows="6" required
                          class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">{{ old('konten') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Gambar</label>
                <input type="file" name="gambar" accept="image/*"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-300 file:mr-3 file:rounded file:border-0 file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-amber-300">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 items-center">
                <label class="inline-flex items-center gap-2 text-sm text-slate-200">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published'))
                           class="rounded border-slate-700 bg-slate-950">
                    Publikasikan sekarang
                </label>

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Tanggal Publish</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at') }}"
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-800 pt-4">
                <a href="{{ route('admin.berita.index') }}"
                   class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                    Batal
                </a>
                <button type="submit"
                        style="background-color: #fbbf24; color: #0f172a;"
                        class="inline-flex items-center rounded-lg bg-amber-400 px-5 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</body>
</html>
