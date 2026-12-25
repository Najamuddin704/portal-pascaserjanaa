# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Portal Sekolah Pascasarjana

- **Nama**: Muhammad Najamuddin
- **NIM**: C030325080
- **Program Studi**: Teknik Informatika, Jurusan Teknik Elektro, Politeknik Negeri Banjarmasin
- **Dosen Pengampu**: Arifin Noor Asyikin
- **Project**: Nomor 18 (Sekolah Pascasarjana)
- **Tahun**: 2026

## 1. Pendahuluan
### 1.1 Latar Belakang
Portal Sekolah Pascasarjana merupakan website yang dirancang sebagai pusat informasi mengenai kegiatan akademik, program pendidikan, berita, pengumuman, serta jadwal seminar. Website ini membantu calon mahasiswa memperoleh informasi pendidikan pascasarjana sekaligus memudahkan administrator mengelola konten.

### 1.2 Tujuan Project
- Menyediakan pusat informasi Sekolah Pascasarjana secara online.
- Mempermudah pengunjung memperoleh informasi program pendidikan S2 dan S3.
- Menyediakan informasi jadwal seminar akademik.
- Mempermudah administrator mengelola informasi website.
- Mengembangkan portal institusi yang responsif dan mudah digunakan.

### 1.3 Target Pengguna
- **Pengunjung**: masyarakat umum, calon mahasiswa, mahasiswa, dan dosen.
- **Administrator**: pihak yang memiliki hak untuk mengelola konten website.

## 2. Ruang Lingkup Project
### 2.1 Halaman Publik (tanpa login)
Beranda, sambutan pimpinan, berita, pengumuman, visi dan misi, informasi program studi, informasi fasilitas, jadwal seminar, informasi kontak, dan footer.

### 2.2 Halaman Administrator (wajib login)
Login administrator, dashboard admin, pengelolaan berita, pengelolaan pengumuman, pengelolaan program studi, pengelolaan jadwal seminar, pengelolaan informasi fasilitas, dan logout.

## 3. Kebutuhan Fungsional
### 3.1 Fitur Halaman Publik
- **F01 Beranda**: Menampilkan informasi utama institusi.
- **F02 Sambutan**: Menampilkan sambutan pimpinan.
- **F03 Berita**: Menampilkan berita institusi.
- **F04 Pengumuman**: Menampilkan informasi pengumuman.
- **F05 Visi dan Misi**: Menampilkan visi dan misi institusi.
- **F06 Program studi**: Menampilkan informasi program S2 dan S3.
- **F07 Fasilitas**: Menampilkan fasilitas institusi.
- **F08 Jadwal seminar**: Menampilkan daftar dan detail seminar.
- **F09 Kontak**: Menampilkan informasi kontak institusi.

### 3.2 Fitur Halaman Administrator
- **A01 Login**: Administrator masuk ke sistem.
- **A02 Dashboard**: Menampilkan ringkasan informasi.
- **A03 CRUD Berita**: Menambah, melihat, mengubah, dan menghapus berita.
- **A04 CRUD Pengumuman**: Mengelola pengumuman.
- **A05 CRUD Program studi**: Mengelola informasi program pendidikan.
- **A06 CRUD Seminar**: Mengelola jadwal seminar.
- **A07 CRUD Fasilitas**: Mengelola informasi fasilitas.
- **A08 Logout**: Administrator keluar dari sistem.

## 4. Modul Khusus: Jadwal Seminar dan Informasi Program S2/S3
### 4.1 Informasi Program S2 dan S3
Menampilkan nama program studi, jenjang pendidikan, deskripsi program, lama pendidikan, persyaratan pendaftaran, dan informasi penerimaan mahasiswa.

### 4.2 Jadwal Seminar
Menampilkan judul seminar, deskripsi seminar, nama pemateri, tanggal pelaksanaan, waktu pelaksanaan, lokasi seminar, dan status seminar (`Akan datang`, `Sedang berlangsung`, `Selesai`).

### 4.3 Pengelolaan Jadwal Seminar
Administrator dapat melakukan Create, Read, Update, dan Delete pada data seminar, dan perubahannya tampil di halaman publik.

## 5. Hak Akses Pengguna
- **Publik**: melihat beranda, berita, pengumuman, program S2/S3, jadwal seminar.
- **Admin**: seluruh hak lihat publik + akses dashboard + CRUD berita, pengumuman, program studi, seminar, dan fasilitas.

## 6. Kebutuhan Data
### 6.1 Tabel `seminars`
`id` (BIGINT PK), `title` (VARCHAR), `description` (TEXT), `speaker` (VARCHAR), `seminar_date` (DATE), `seminar_time` (TIME), `location` (VARCHAR), `status` (VARCHAR), `created_at` (TIMESTAMP), `updated_at` (TIMESTAMP).

### 6.2 Data Pendukung
`users`, `news`, `announcements`, `study_programs`, `facilities`.

## 7. Kebutuhan Nonfungsional
Responsif pada lebar **360 px** dan **1366 px**, keamanan akses admin, navigasi jelas, performa baik, kompatibel dengan browser modern, dan konsistensi desain.

## 8. Teknologi yang Digunakan
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL di Supabase, Vercel, Google Stitch, Antigravity IDE, OpenCode, GitHub.

## 9. Kriteria Keberhasilan (Definition of Done)
- Halaman publik bisa diakses tanpa login dengan seluruh fitur dasar, program S2/S3, dan jadwal seminar.
- Login admin dan CRUD seminar berfungsi serta tercermin di halaman publik.
- Rapi di 360 px dan 1366 px, berjalan di lingkungan online, serta kode dan dokumentasi tersedia di repositori.

## 10. Batasan Project
Fokus pada penyampaian informasi Sekolah Pascasarjana; tanpa fitur pembayaran dan sistem akademik internal.
