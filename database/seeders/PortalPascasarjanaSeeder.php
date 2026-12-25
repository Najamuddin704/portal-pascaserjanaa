<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Dosen;
use App\Models\Fasilitas;
use App\Models\JadwalSeminar;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortalPascasarjanaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@pascasarjana.ac.id'],
            [
                'name' => 'Admin Pascasarjana',
                'password' => Hash::make('password123'),
            ]
        );

        $prodiTi = ProgramStudi::updateOrCreate(
            ['kode' => 'MTI-S2'],
            [
                'nama' => 'Magister Teknologi Informasi',
                'jenjang' => 'S2',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program magister terapan untuk rekayasa sistem, data, dan tata kelola TI.',
            ]
        );

        $prodiTerapan = ProgramStudi::updateOrCreate(
            ['kode' => 'MRT-S2'],
            [
                'nama' => 'Magister Rekayasa Terapan',
                'jenjang' => 'S2',
                'akreditasi' => 'Baik',
                'deskripsi' => 'Fokus pada riset terapan dan inovasi industri.',
            ]
        );

        $dosen = Dosen::updateOrCreate(
            ['nidn' => '0012088001'],
            [
                'nama' => 'Dr. Ahmad Fauzi',
                'gelar' => 'M.Kom.',
                'jabatan_fungsional' => 'Lektor Kepala',
                'bidang_keahlian' => 'Sistem Informasi & AI',
                'program_studi_id' => $prodiTi->id,
            ]
        );

        JadwalSeminar::updateOrCreate(
            ['nim' => '24010001'],
            [
                'judul' => 'Arsitektur Layanan Terdistribusi untuk Portal Akademik',
                'jenis' => 'Seminar Proposal',
                'mahasiswa_nama' => 'Rina Kusuma',
                'tanggal' => now()->addDays(7)->toDateString(),
                'jam_mulai' => '09:00:00',
                'ruangan' => 'Ruang Sidang Pascasarjana 1',
                'dosen_id' => $dosen->id,
                'program_studi_id' => $prodiTi->id,
            ]
        );

        Berita::updateOrCreate(
            ['slug' => Str::slug('Penerimaan Mahasiswa Baru Pascasarjana 2027')],
            [
                'judul' => 'Penerimaan Mahasiswa Baru Pascasarjana 2027',
                'ringkasan' => 'Informasi jadwal seleksi dan persyaratan program magister.',
                'konten' => 'Pendaftaran gelombang pertama dibuka untuk Magister Teknologi Informasi dan Magister Rekayasa Terapan.',
                'published_at' => now(),
                'user_id' => $admin->id,
            ]
        );

        Fasilitas::updateOrCreate(
            ['nama' => 'Laboratorium Riset Komputasi'],
            [
                'kategori' => 'Laboratorium',
                'lokasi' => 'Gedung Pascasarjana Lt. 3',
                'deskripsi' => 'Fasilitas komputasi untuk riset tesis dan analisis data.',
            ]
        );

        // Pastikan prodi kedua juga terpakai atau siap dipakai di form
        ProgramStudi::find($prodiTerapan->id);
    }
}
