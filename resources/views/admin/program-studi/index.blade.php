<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Studi - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-6xl mx-auto p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold">Program Studi</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:underline">← Kembali ke Dashboard</a>
            </div>
            <a href="{{ route('admin.program-studi.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded text-sm">
                + Tambah Prodi
            </a>
        </div>

        @if (session('status'))
            <div class="p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto bg-white border rounded">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Jenjang</th>
                        <th class="p-3">Akreditasi</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programStudis as $prodi)
                        <tr class="border-b">
                            <td class="p-3 font-mono">{{ $prodi->kode }}</td>
                            <td class="p-3">{{ $prodi->nama }}</td>
                            <td class="p-3">{{ $prodi->jenjang }}</td>
                            <td class="p-3">{{ $prodi->akreditasi ?? '-' }}</td>
                            <td class="p-3 text-right space-x-2">
                                <a href="{{ route('admin.program-studi.edit', $prodi) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.program-studi.destroy', $prodi) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $programStudis->links() }}
    </div>
</body>
</html>
