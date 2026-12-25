<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-white">Dosen</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-amber-400 hover:underline">
                    ← Kembali ke Dashboard
                </a>
            </div>
            <a href="{{ route('admin.dosen.create') }}"
               class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 transition">
                + Tambah Dosen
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
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">NIDN</th>
                        <th class="px-4 py-3">Nama & Gelar</th>
                        <th class="px-4 py-3">Jabatan Fungsional</th>
                        <th class="px-4 py-3">Bidang Keahlian</th>
                        <th class="px-4 py-3">Prodi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($dosens as $dosen)
                        <tr>
                            <td class="px-4 py-3">
                                @if ($dosen->foto)
                                    <img src="{{ asset('storage/' . $dosen->foto) }}"
                                         alt="{{ $dosen->nama }}"
                                         class="h-10 w-10 rounded-full object-cover border border-slate-700">
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-800 text-xs text-slate-400">
                                        -
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ $dosen->nidn }}</td>
                            <td class="px-4 py-3 font-medium text-white">
                                {{ $dosen->nama }}
                                @if ($dosen->gelar)
                                    <span class="text-slate-400 font-normal">, {{ $dosen->gelar }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ $dosen->jabatan_fungsional ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $dosen->bidang_keahlian ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $dosen->programStudi->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.dosen.edit', $dosen) }}"
                                   class="inline-block rounded bg-slate-800 px-3 py-1.5 text-xs font-medium text-amber-300 hover:bg-slate-700">
                                    Edit
                                </a>
                                <form action="{{ route('admin.dosen.destroy', $dosen) }}" method="POST"
                                      class="inline" onsubmit="return confirm('Hapus data dosen ini?')">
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
                            <td colspan="7" class="px-4 py-6 text-center text-slate-400">
                                Belum ada data dosen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $dosens->links() }}
        </div>
    </div>
</body>
</html>
