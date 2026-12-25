# Prompt Desain — Google Stitch (Portal Sekolah Pascasarjana)

- **Proyek**: Portal Sekolah Pascasarjana (Project #18)
- **Penyusun**: Muhammad Najamuddin (NIM: C030325080)
- **Acuan**: `docs/PRD.md`, `AGENTS.md`, folder ekspor `design/`
- **Target Responsif**: Lebar **360 px** (mobile) dan **1366 px** (desktop), bebas overflow horizontal

## 1. Prompt Awal (Iterasi 0 — Halaman Publik Utama)
Buatkan desain web portal institusi **Sekolah Pascasarjana** yang akademik, formal, bersih, dan berwibawa untuk Politeknik Negeri Banjarmasin (nuansa biru tua/navy, putih, abu-abu lembut, dan aksen emas tipis).

Struktur dan bagian yang wajib ada pada halaman publik (tanpa login):
1. **Header & Navigasi Responsif**: Logo/nama Sekolah Pascasarjana, menu Beranda, Profil (Visi & Misi), Program S2/S3, Seminar, Berita, Pengumuman, Fasilitas, Kontak, serta menu hamburger di mobile (360 px).
2. **Hero & Sambutan Pimpinan**: Headline institusi, CTA ke Program S2/S3 dan Jadwal Seminar, serta kartu sambutan pimpinan.
3. **Visi & Misi**: Tata letak ringkas dan mudah dibaca.
4. **Program Studi S2 & S3**: Kartu informasi jenjang, nama prodi, deskripsi, lama pendidikan, persyaratan pendaftaran, dan info penerimaan.
5. **Modul Khusus — Jadwal Seminar (`seminars`)**: Daftar/tabel-kartu seminar yang menampilkan judul, deskripsi singkat, pemateri, tanggal, waktu, lokasi, dan badge status (**Akan datang**, **Sedang berlangsung**, **Selesai**), lengkap dengan kontrol filter/tampilan yang rapi.
6. **Berita & Pengumuman**: Dua blok terpisah atau tab yang jelas untuk berita institusi dan pengumuman akademik.
7. **Fasilitas Kampus**: Galeri/kartu fasilitas pascasarjana.
8. **Kontak & Footer**: Alamat, kontak resmi, tautan cepat, dan hak cipta.

Batasan: Jangan sertakan fitur pembayaran, login publik, atau modul SIAKAD/KRS internal.

## 2. Prompt Halaman Admin (Opsional / Pendukung)
Buatkan desain antarmuka panel administrator yang bersih untuk Portal Sekolah Pascasarjana:
- Halaman Login Admin
- Dashboard ringkasan jumlah Berita, Pengumuman, Program Studi, Fasilitas, dan Seminar
- Tabel & form CRUD **Jadwal Seminar (`seminars`)** dengan field: `title`, `description`, `speaker`, `seminar_date`, `seminar_time`, `location`, `status` (Akan datang, Sedang berlangsung, Selesai).

## 3. Prompt Revisi (Isi Saat Tugas 4 — Minimal 2x Revisi)
- **Revisi 1**:
  - Prompt: *"Revisi desain ini: rapikan jarak antar-seksi pada lebar 360 px agar tidak padat, perjelas kontras warna badge status seminar (Akan datang, Sedang berlangsung, Selesai), dan pastikan kartu sambutan pimpinan terpisah rapi dari hero tanpa tumpang tindih.
"*
  - Hasil/catatan: [Merapikan jarak antar-seksi pada lebar 360 px, memisahkan kartu sambutan pimpinan dari hero, dan memperjelas kontras badge status seminar (`Akan datang`, `Sedang berlangsung`, `Selesai`).]
- **Revisi 2**:
  - Prompt: *"Revisi desain ini untuk desktop 1366 px: seimbangkan grid Program Studi S2/S3 dan Jadwal Seminar, perjelas perbedaan visual antara blok Berita dan Pengumuman, serta ringkas kolom footer agar tetap rapi.
	"*
  - Hasil/catatan: [Menyeimbangkan grid Program Studi S2/S3 dan Jadwal Seminar pada lebar 1366 px, mempertegas pembedaan blok Berita dan Pengumuman, serta meringkas tata letak footer.]

## 4. Bukti yang Perlu Disimpan
- Screenshot prompt & hasil awal di Google Stitch
- Screenshot minimal 2 kali revisi (desktop & mobile)
- Hasil ekspor desain di folder `design/` setelah dihubungkan lewat MCP di Antigravity IDE
