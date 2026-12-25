# Ekspor Desain Stitch — Portal Sekolah Pascasarjana Poliban

Dokumen ini merangkum hasil ekspor proyek desain dari **Google Stitch (MCP)** ke folder `design/` sebagai referensi implementasi Blade, Tailwind CSS, dan Alpine.js.

## 1. Metadata Proyek Stitch

| Atribut | Nilai |
| :--- | :--- |
| **Judul Proyek** | Jadwal Seminar dan Info Program S2/S3 |
| **Resource Name** | `projects/2324579608641565724` |
| **Tipe / Origin** | `DESIGN_V2` / `WEB` |
| **Visibilitas / Sharing** | `PRIVATE` / `RESTRICTED` |
| **Peran Pengguna** | `OWNER` |
| **Dibuat** | 24 Desember 2026, 22:46 WITA (`2026-12-24T14:46:34Z`) |
| **Terakhir Diperbarui** | 24 Desember 2026, 23:16 WITA (`2026-12-24T15:16:03Z`) |
| **Design System Asset** | `assets/canvas_node_node_13797522616808698682` (versi `1`) |
| **Thumbnail Asset** | `projects/2324579608641565724/files/8491128079257269871` (`2560 × 1600`, PNG) |

## 2. Struktur Folder `design/`

```text
design/
├── README.md                                  # Indeks ekspor & ringkasan design system (dokumen ini)
├── project-thumbnail.png                      # Thumbnail proyek dari Stitch (2560×1600, layar Kelola Jadwal Seminar)
├── design-system/
│   ├── DESIGN.md                              # Dokumentasi Design System asli dari Stitch
│   ├── design-tokens.json                     # Token terstruktur (warna, tipografi, radius, spacing, surface)
│   └── components/                            # Potongan HTML komponen kanonik
│       ├── badge.html
│       ├── button.html
│       ├── card.html
│       └── tabs.html
└── screens/
    ├── 01-beranda-publik/
    │   └── index.html                         # Beranda publik Sekolah Pascasarjana (F01–F09 + Footer)
    ├── 02-admin-login/
    │   └── index.html                         # Halaman login administrator (A01)
    ├── 03-admin-dashboard/
    │   └── index.html                         # Ringkasan konten dashboard admin (A02)
    └── 04-admin-jadwal-seminar/
        └── index.html                         # Kelola jadwal seminar / CRUD (A06)
```

## 3. Daftar Layar yang Diekspor

| No | Folder | Judul Layar (Stitch) | Screen ID | Ukuran Desain (px) | File HTML | Ukuran File | Catatan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `screens/01-beranda-publik/` | Portal Sekolah Pascasarjana Poliban | `node_186373415410974951` | `1366 × 5175` | `index.html` | ~5,35 MB | Berisi 5 gambar *base64* tersemat (`data:image/`) |
| 2 | `screens/02-admin-login/` | Admin Login — Pascasarjana Poliban | `node_3557253785106318211` | `1366 × 1024` | `index.html` | ~14,4 KB | HTML lengkap |
| 3 | `screens/03-admin-dashboard/` | Admin Dashboard — Ringkasan Konten | `node_5271867410287737571` | `1366 × 1024` | `index.html` | ~27,3 KB | HTML lengkap |
| 4 | `screens/04-admin-jadwal-seminar/` | Admin — Kelola Jadwal Seminar (CRUD) | `node_12542524580465519477` | `1366 × 1024` | `index.html` | ~34,5 KB | Tercakup dalam `project-thumbnail.png` |

> **Catatan Screenshot / Preview per Layar**:
> Saat ekspor dilakukan melalui Stitch MCP (`list_screens` & `get_screen`), seluruh objek `screenshot` pada masing-masing layar bernilai kosong (`{}`), sehingga hanya **`project-thumbnail.png`** (`files/8491128079257269871`, menampilkan layar **Admin — Kelola Jadwal Seminar (CRUD)**) yang tersedia untuk diunduh langsung via API MCP.
> Untuk melihat preview penuh keempat layar, buka file `index.html` masing-masing di browser (memerlukan koneksi internet untuk font/ikon/CDN), atau rujuk juga cuplikan layar manual yang sudah tersimpan di `docs/screenshots/`.
> Selain itu, proyek Stitch saat ini hanya berisi layar **Desktop (`1366 px`)** — belum ada layar mobile (`360 px`) terpisah. Saat implementasi Blade/Tailwind, seluruh halaman wajib dipastikan responsif pada `360 px` dan `1366 px`.

## 4. Ringkasan Design System

Detail lengkap tersedia di [DESIGN.md](design-system/DESIGN.md) dan token terstruktur di [design-tokens.json](design-system/design-tokens.json).

- **Nama**: Sekolah Pascasarjana Poliban (`v1`)
- **Arah Estetika**: *Corporate / Modern Editorial* — formal, berwibawa, ruang kosong lega, *tonal layering* dengan border tipis `1px` (`outline-variant`), tanpa bayangan berat.

### Palet Warna Utama (Light Mode)
| Token / Peran | Hex | Penggunaan |
| :--- | :--- | :--- |
| `primary` | `#000E24` | Header, tombol utama, hero, sidebar admin |
| `primary-container` | `#0F2440` | Hover primary, container penekanan |
| `gold-accent` | `#C59B27` | Aksen garis tipis (*hairline*), indikator aktif, border sorotan |
| `gold-soft` | `#F7F1E1` | Latar lembut aksen emas |
| `background` / `surface` | `#FBF9FB` | Latar utama halaman |
| `surface-container-low` | `#F5F3F6` | Latar *band* bagian / kontainer sekunder |
| `surface-container-lowest` | `#FFFFFF` | Kartu konten utama |
| `on-background` / `on-surface` | `#1B1B1E` | Teks utama |
| `on-surface-variant` | `#44474D` | Teks sekunder / deskripsi |
| `outline-variant` | `#C4C6CE` | Border tipis kartu & pemisah |
| `error` | `#BA1A1A` | Status kesalahan / aksi hapus |

### Badge Status Seminar
| Status | Teks | Latar |
| :--- | :--- | :--- |
| `Akan datang` | `#000E24` | `#D5E3FF` |
| `Sedang berlangsung` | `#14532D` | `#DCFCE7` |
| `Selesai` | `#1B1B1E` | `#E4E2E5` |

### Tipografi
- **Display & Heading**: `PT Serif` (700) — `44px` (`display-lg` desktop) / `30px` (mobile), `34px` (`headline-lg`), `24px` (`headline-md`).
- **Body, Judul Kartu & Label**: `PT Sans` (400/700) — `20px` (`title-lg`), `16px` (`title-md` / `body-lg`), `14px` (`body-md` / `label-lg`), `12px` (`label-md`).
- **Monospace / Data Tabular**: `Source Code Pro` (500, `12px`) untuk tanggal, jam, kode akreditasi, dan nomor referensi (`tabular-nums`).

### Layout, Spacing, Shape & Motion
- **Grid**: 12 kolom (`max-w-7xl` / `1280px`) pada desktop `1366px`, gutter `24px–32px`; kolaps menjadi 1 kolom margin `16px` pada mobile `360px`.
- **Spacing**: Skala basis `8px` (`4`, `8`, `16`, `24`, `32`, `48`, `72`).
- **Border Radius**: Kartu/container `8px`, tombol/input `6px`, badge/pill `9999px`.
- **Motion**: `150ms` `ease-out` (perubahan state), `220ms` `cubic-bezier(0.2, 0, 0, 1)` (masuk permukaan).

### Komponen Kanonik (`design-system/components/`)
- [badge.html](design-system/components/badge.html): `badge-status-upcoming`, `badge-status-ongoing`, `badge-status-completed`
- [button.html](design-system/components/button.html): `button-primary`, `button-secondary`, `button-icon`, `button-with-icon`
- [card.html](design-system/components/card.html): `card-elevated`, `card-action`, `card-interactive`
- [tabs.html](design-system/components/tabs.html): `tabs-horizontal`

### Bahasa & Format Konten
- **Gaya bahasa**: Bahasa Indonesia baku, formal, informatif, dan ramah.
- **Format tanggal/waktu**: `14 Januari 2027`, `09.00 – 11.30 WITA` (dengan `tabular-nums`).
- **Istilah baku**: *Program Studi*, *Jenjang S2 (Magister Terapan)*, *Jenjang S3 (Doktor Terapan)*, *Jadwal Seminar*, *Penerimaan Mahasiswa Baru*, *Direktur Sekolah Pascasarjana*.
