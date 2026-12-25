<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Seminar - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-white">Jadwal Seminar</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-amber-400 hover:underline">
                    ← Kembali ke Dashboard
                </a>
            </div>
            <a href="{{ route('admin.jadwal-seminar.create') }}"
               style="background-color: #fbbf24; color: #0f172a;"
               class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 transition">
                + Tambah Jadwal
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
                        <th class="px-4 py-3">Tanggal & Jam</th>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3">Judul / Jenis</th>
                        <th class="px-4 py-3">Pembimbing / Prodi</th>
                        <th class="px-4 py-3">Ruangan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($jadwals as $jadwal)
                        <tr>
                            <td class="px-4 py-3 text-slate-200 whitespace-nowrap">
                                <div class="font-medium text-white">
                                    {{ optional($jadwal->tanggal)->format('d M Y') ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $jadwal->jam_mulai ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ $jadwal->mahasiswa_nama }}</div>
                                <div class="text-xs text-slate-400">{{ $jadwal->nim }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ $jadwal->judul }}</div>
                                <div class="text-xs text-amber-300">{{ $jadwal->jenis }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                <div>{{ $jadwal->dosen->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-400">{{ $jadwal->programStudi->nama ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-200">
                                {{ $jadwal->ruangan }}
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.jadwal-seminar.edit', $jadwal) }}"
                                   class="inline-block rounded bg-slate-800 px-3 py-1.5 text-xs font-medium text-amber-300 hover:bg-slate-700">
                                    Edit
                                </a>
                                <form action="{{ route('admin.jadwal-seminar.destroy', $jadwal) }}" method="POST"
                                      class="inline" onsubmit="return confirm('Hapus jadwal seminar ini?')">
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
                            <td colspan="6" class="px-4 py-6 text-center text-slate-400">
                                Belum ada jadwal seminar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $jadwals->links() }}
        </div>
    </div>
</body>
</html>
