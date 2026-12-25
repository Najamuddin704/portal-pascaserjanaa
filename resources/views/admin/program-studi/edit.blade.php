<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Studi - Admin Pascasarjana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-xl font-bold mb-4">Edit Program Studi</h1>
        <form action="{{ route('admin.program-studi.update', $programStudi) }}" method="POST" class="space-y-4 bg-white p-6 border rounded">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Kode</label>
                <input type="text" name="kode" value="{{ old('kode', $programStudi->kode) }}" class="w-full border rounded p-2" required>
                @error('kode') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $programStudi->nama) }}" class="w-full border rounded p-2" required>
                @error('nama') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jenjang</label>
                <input type="text" name="jenjang" value="{{ old('jenjang', $programStudi->jenjang) }}" class="w-full border rounded p-2" required>
                @error('jenjang') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Akreditasi</label>
                <input type="text" name="akreditasi" value="{{ old('akreditasi', $programStudi->akreditasi) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full border rounded p-2">{{ old('deskripsi', $programStudi->deskripsi) }}</textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                <a href="{{ route('admin.program-studi.index') }}" class="px-4 py-2 border rounded bg-white">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
