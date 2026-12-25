# AGENTS.md — Aturan Kerja Agen AI (Portal Sekolah Pascasarjana)

## 1. Identitas & Referensi Utama
- **Proyek**: Portal Sekolah Pascasarjana (Project #18)
- **Penyusun**: Muhammad Najamuddin (NIM: C030325080) — Prodi Teknik Informatika, Jurusan Teknik Elektro, Politeknik Negeri Banjarmasin
- **Sumber Kebenaran (Source of Truth)**: `docs/PRD.md` (dan ekspor desain di `design/`)
- **Batasan Ruang Lingkup**: Tidak termasuk fitur pembayaran dan sistem akademik internal (SIAKAD/KRS/pembayaran).

## 2. Stack & Lingkungan Wajib
- **Backend & Frontend**: Laravel 13, Blade, Tailwind CSS, Alpine.js
- **Database**: MySQL (pengembangan lokal) → PostgreSQL di Supabase (produksi/online)
- **Deployment & VCS**: Vercel, GitHub
- **Alat Bantu**: Google Stitch (MCP), Antigravity IDE, OpenCode

## 3. Fitur, Hak Akses & Skema Data Wajib
- **Publik (tanpa login)**: Beranda (F01), Sambutan pimpinan (F02), Berita (F03), Pengumuman (F04), Visi & Misi (F05), Program studi S2/S3 (F06), Fasilitas (F07), Jadwal seminar (F08), Kontak (F09), dan Footer.
- **Administrator (wajib autentikasi)**: Login (A01), Dashboard (A02), CRUD Berita (A03), CRUD Pengumuman (A04), CRUD Program studi (A05), CRUD Seminar (A06), CRUD Fasilitas (A07), Logout (A08).
- **Tabel Utama `seminars`**: `id`, `title`, `description`, `speaker`, `seminar_date`, `seminar_time`, `location`, `status` (`Akan datang`, `Sedang berlangsung`, `Selesai`), `created_at`, `updated_at`.
- **Tabel Pendukung**: `users`, `news`, `announcements`, `study_programs`, `facilities`.

## 4. Aturan Kerja Agen (Wajib Dipatuhi)
1. **Patuhi PRD & Desain**: Jangan menambah fitur di luar ruang lingkup atau mengubah nama kolom utama `seminars` tanpa alasan yang terdokumentasi.
2. **Responsif 360 px & 1366 px**: Semua halaman publik dan komponen modul seminar wajib bebas *overflow* horizontal dan rapi pada lebar `360 px` maupun `1366 px`.
3. **Kompatibilitas SQL (MySQL & PostgreSQL)**: Tulis migrasi, *query*, dan *seeder* yang aman untuk MySQL lokal sekaligus PostgreSQL Supabase (hindari sintaks spesifik yang memicu error saat migrasi online).
4. **Arsitektur Bersih**: Gunakan komponen Blade yang terstruktur, *form request*/validasi untuk CRUD admin, serta Alpine.js seperlunya (filter, modal, navigasi mobile).
5. **Keamanan & Kredensial**: Jangan pernah menulis atau menyalin `.env`, API key, *password*, atau *token* ke kode, dokumentasi, atau *commit* Git.
6. **Jejak Audit & Orisinalitas**: Catat perubahan penting, *prompt*, dan bug/kesalahan agen yang diperbaiki agar mudah dijelaskan saat demo dan tanya jawab.

## 5. Perintah Verifikasi Standar
- Cek alat: `opencode --version`, `php -v`, `node -v`
- Migrasi & seed lokal: `php artisan migrate:fresh --seed`
- Build aset: `npm run build`
- Cek status git sebelum commit: `git status`

## 6. Definisi Selesai (Checklist Singkat)
- Halaman publik bisa dibuka tanpa login dan menampilkan seluruh fitur F01–F09 termasuk jadwal seminar & info S2/S3.
- CRUD admin (khususnya `seminars`) berfungsi dan perubahannya langsung terlihat di halaman publik.
- Tampilan lolos uji `360 px` dan `1366 px`, siap jalan di lingkungan online, dan dokumentasi repo lengkap.
