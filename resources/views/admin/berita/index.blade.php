<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-white">Berita</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-amber-400 hover:underline">
                    ← Kembali ke Dashboard
                </a>
            </div>
            <a href="{{ route('admin.berita.create') }}"
               style="background-color: #fbbf24; color: #0f172a;"
               class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 transition">
                + Tambah Berita
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-500/40 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-slate-800 bg-slate-900/60">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 bg-slate-900 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Gambar</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($beritas as $berita)
                        <tr>
                            <td class="px-4 py-3">
                                @if ($berita->gambar)
                                    <img src="{{ asset('storage/' . $berita->gambar) }}"
                                         alt="{{ $berita->judul }}"
                                         class="h-12 w-20 rounded object-cover border border-slate-700">
                                @else
                                    <span class="text-xs text-slate-500">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-white">{{ $berita->judul }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $berita->penulis ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($berita->is_published)
                                    <span class="rounded bg-emerald-950 px-2.5 py-1 text-xs font-medium text-emerald-300">
                                        Published
                                    </span>
                                @else
                                    <span class="rounded bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-400">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.berita.edit', $berita) }}"
                                   class="inline-block rounded bg-slate-800 px-3 py-1.5 text-xs font-medium text-amber-300 hover:bg-slate-700">
                                    Edit
                                </a>
                                <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST"
                                      class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded bg-rose-950/80 px-3 py-1.5 text-xs font-medium text-rose-300 hover:bg-rose-900">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400">
                                Belum ada berita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $beritas->links() }}
        </div>
    </div>
</body>
</html>
