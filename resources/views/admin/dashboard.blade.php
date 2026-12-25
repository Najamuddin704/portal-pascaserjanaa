<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portal Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-6 py-8">
        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">
                    Portal Pascasarjana
                </p>
                <h1 class="mt-1 text-3xl font-bold text-white">Dashboard Admin</h1>
                <p class="mt-1 text-sm text-slate-400">
                    {{ auth()->user()->email ?? 'admin@pascasarjana.ac.id' }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.program-studi.create') }}"
                   class="inline-flex items-center rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 transition">
                    + Tambah Prodi
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-medium text-slate-200 hover:border-slate-500 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Info status --}}
        <div class="mt-6 rounded-xl border border-slate-800 bg-slate-900/60 px-5 py-4 text-sm text-slate-300">
            Login berhasil. Gunakan menu di bawah untuk mengelola data master dan konten portal.
        </div>

        {{-- Ringkasan & Link Cepat CRUD --}}
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {{-- Program Studi (Aktif) --}}
            <div class="rounded-xl border border-amber-400/40 bg-slate-900/80 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Master Data</span>
                        <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white">
                            {{ $totalProdi ?? 0 }} data
                        </span>
                    </div>
                    <h2 class="mt-3 text-xl font-bold text-white">Program Studi</h2>
                    <p class="mt-1 text-sm text-slate-400">Kelola daftar prodi, tambah, edit, dan hapus.</p>
                </div>

                <div class="mt-5 flex items-center gap-2">
                    <a href="{{ route('admin.program-studi.index') }}"
                       class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-center text-sm font-medium text-white hover:bg-slate-700 transition">
                        Kelola Data
                    </a>
                    <a href="{{ route('admin.program-studi.create') }}"
                       class="rounded-lg border border-amber-400/50 px-3 py-2 text-sm font-medium text-amber-300 hover:bg-amber-400/10 transition">
                        + Tambah
                    </a>
                </div>
            </div>

            {{-- Modul Berikutnya --}}
            @php
                $upcomingModules = [
                    ['label' => 'Fasilitas', 'count' => $totalFasilitas ?? 0, 'desc' => 'Ruang kelas, lab, dan auditorium.'],
                    ['label' => 'Dosen', 'count' => $totalDosen ?? 0, 'desc' => 'Profil dan bidang keahlian dosen.'],
                    ['label' => 'Berita', 'count' => $totalBerita ?? 0, 'desc' => 'Pengumuman dan artikel kampus.'],
                    ['label' => 'Jadwal Seminar', 'count' => $totalSeminar ?? 0, 'desc' => 'Agenda seminar dan ujian tesis.'],
                ];
            @endphp

                        @foreach ($upcomingModules as $mod)
                @if ($mod['label'] === 'Fasilitas')
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Master Data</span>
                                <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white">
                                    {{ $mod['count'] }} data
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-white">{{ $mod['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mt-5 flex items-center gap-2">
                            <a href="{{ route('admin.fasilitas.index') }}"
                               class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-center text-sm font-medium text-white hover:bg-slate-700 transition">
                                Kelola Data
                            </a>
                            <a href="{{ route('admin.fasilitas.create') }}"
                               class="rounded-lg border border-amber-400/50 px-3 py-2 text-sm font-medium text-amber-300 hover:bg-amber-400/10 transition">
                                + Tambah
                            </a>
                        </div>
                    </div>
                @elseif ($mod['label'] === 'Dosen')
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Master Data</span>
                                <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white">
                                    {{ $mod['count'] }} data
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-white">{{ $mod['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mt-5 flex items-center gap-2">
                            <a href="{{ route('admin.dosen.index') }}"
                               class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-center text-sm font-medium text-white hover:bg-slate-700 transition">
                                Kelola Data
                            </a>
                            <a href="{{ route('admin.dosen.create') }}"
                               class="rounded-lg border border-amber-400/50 px-3 py-2 text-sm font-medium text-amber-300 hover:bg-amber-400/10 transition">
                                + Tambah
                            </a>
                        </div>
                    </div>
                     @elseif ($mod['label'] === 'Berita')
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Konten</span>
                                <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white">
                                    {{ $mod['count'] }} data
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-white">{{ $mod['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mt-5 flex items-center gap-2">
                            <a href="{{ route('admin.berita.index') }}"
                               class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-center text-sm font-medium text-white hover:bg-slate-700 transition">
                                Kelola Data
                            </a>
                            <a href="{{ route('admin.berita.create') }}"
                               class="rounded-lg border border-amber-400/50 px-3 py-2 text-sm font-medium text-amber-300 hover:bg-amber-400/10 transition">
                                + Tambah
                            </a>
                        </div>
                    </div>
                    @elseif ($mod['label'] === 'Jadwal Seminar')
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Akademik</span>
                                <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white">
                                    {{ $mod['count'] }} data
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-white">{{ $mod['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mt-5 flex items-center gap-2">
                            <a href="{{ route('admin.jadwal-seminar.index') }}"
                               class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-center text-sm font-medium text-white hover:bg-slate-700 transition">
                                Kelola Data
                            </a>
                            <a href="{{ route('admin.jadwal-seminar.create') }}"
                               class="rounded-lg border border-amber-400/50 px-3 py-2 text-sm font-medium text-amber-300 hover:bg-amber-400/10 transition">
                                + Tambah
                            </a>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-5 flex flex-col justify-between opacity-80">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Segera Hadir</span>
                                <span class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-semibold text-slate-300">
                                    {{ $mod['count'] }} data
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-white">{{ $mod['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $mod['desc'] }}</p>
                        </div>
                        <div class="mt-5">
                            <span class="block rounded-lg border border-slate-800 px-3 py-2 text-center text-xs font-medium text-slate-500">
                                Belum aktif
                            </span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</body>
</html>
