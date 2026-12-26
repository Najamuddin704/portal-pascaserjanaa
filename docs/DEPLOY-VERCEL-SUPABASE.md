# Panduan Deploy Online — Vercel + Supabase PostgreSQL

Berdasarkan `AGENTS.md` dan `docs/PRD.md`. File ini mencatat konfigurasi deploy, daftar Environment Variables (placeholder saja), serta cara menjalankan migrasi/seed lewat Supabase Transaction Pooler.

## 1. Arsitektur Deploy

| Lapisan | Konfigurasi |
| --- | --- |
| Runtime PHP | `vercel-php@0.9.0` (PHP 8.5, termasuk `pdo_pgsql`, `pdo_mysql`, `openssl`) melalui `api/index.php` |
| Build aset | `npm run build` → Vite menghasilkan `public/build/`; di-serve lewat rewrite `/build/*` → `/public/build/*` |
| Aset statis lain | Gambar di `public/` (hero, fasilitas, favicon, robots.txt) di-rewrite ke `/public/<file>` |
| Database runtime | Supabase **Transaction Pooler** port `6543` (`sslmode=require`) |
| Migrasi & DDL | Laravel 13 otomatis memakai koneksi `::direct` (port `5432`) bila `DB_DIRECT_HOST` diisi |
| Session & Cache | `SESSION_DRIVER=database` (tabel `sessions`), `CACHE_STORE=array`, `QUEUE_CONNECTION=sync` |
| Log & compiled view | `LOG_CHANNEL=stderr`, `VIEW_COMPILED_PATH=/tmp/views`, `APP_*_CACHE=/tmp/*.php` (filesystem Vercel read-only kecuali `/tmp`) |

> **Catatan:** `vercel-php` adalah *community runtime*, bukan runtime resmi Vercel. Untuk kebutuhan produksi jangka panjang dengan unggahan file persisten, pertimbangkan deploy PHP via container. Lihat juga catatan keterbatasan di bagian 5.

## 2. Environment Variables di Vercel Dashboard

Buka **Vercel Dashboard → Project → Settings → Environment Variables**. Pilih *Production* (dan *Preview* jika perlu). **Jangan pernah menaruh nilai asli di `vercel.json`, `.env.example`, atau commit Git.**

| Variable | Nilai (placeholder) | Wajib | Keterangan |
| --- | --- | --- | --- |
| `APP_NAME` | `Portal Pascasarjana Poliban` | Wajib | Nama aplikasi |
| `APP_KEY` | `base64:<hasil php artisan key:generate>` | **Wajib** | Generate dengan `php artisan key:generate`, salin nilainya saja |
| `APP_URL` | `https://<domain-vercel>.vercel.app` | Wajib | Domain produksi / custom domain |
| `APP_ENV` | `production` | Otomatis | Sudah ada di `vercel.json` |
| `APP_DEBUG` | `false` | Otomatis | Sudah ada di `vercel.json` |
| `DB_CONNECTION` | `pgsql` | Otomatis | Sudah ada di `vercel.json` |
| `DB_HOST` | `aws-0-<region>.pooler.supabase.com` | **Wajib** | Host Transaction Pooler Supabase |
| `DB_PORT` | `6543` | **Wajib** | Port Transaction Pooler |
| `DB_DATABASE` | `postgres` | **Wajib** | Nama database Supabase |
| `DB_USERNAME` | `postgres.<project-ref>` | **Wajib** | User pooler Supabase |
| `DB_PASSWORD` | `<supabase-db-password>` | **Wajib** | Password database Supabase (Secret) |
| `DB_SSLMODE` | `require` | Otomatis | Sudah ada di `vercel.json` |
| `DB_DIRECT_HOST` | `aws-0-<region>.pooler.supabase.com` | **Dianjurkan** | Host **Session Pooler** (port 5432) atau Direct DB host untuk migrasi |
| `DB_DIRECT_PORT` | `5432` | Dianjurkan | Port Session Pooler / Direct |
| `DB_DIRECT_DATABASE` | `postgres` | Opsional | Default mengikuti `DB_DATABASE` |
| `DB_DIRECT_USERNAME` | `postgres.<project-ref>` | Opsional | Default mengikuti `DB_USERNAME` |
| `DB_DIRECT_PASSWORD` | `<supabase-db-password>` | Opsional | Default mengikuti `DB_PASSWORD` (Secret) |
| `DB_DIRECT_SSLMODE` | `require` | Opsional | Default mengikuti `DB_SSLMODE` |

Nilai non-rahasia lain (`SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr`, path `/tmp`) sudah ditetapkan di `vercel.json` dan tidak perlu diisi ulang kecuali ingin di-override.

Setelah env var diisi, lakukan **Redeploy** agar perubahan berlaku.

## 3. Menjalankan Migrasi & Seed via Pooler

### Kenapa rawan hang/timeout di port 6543?

Supabase **Transaction Pooler (6543)** berbasis PgBouncer *transaction mode*:
- Tidak mendukung *server-side prepared statements* yang bertahan lintas transaksi, `SET` session-level, dan `LISTEN/NOTIFY`.
- `php artisan migrate` membungkus tiap migration dalam transaksi DDL (`CREATE TABLE`, `ALTER TABLE ... ADD CONSTRAINT`, `DROP TABLE` untuk `migrate:fresh`). Jika DDL lewat pooler 6543 dengan native prepares, dapat muncul error `prepared statement already exists`, `bind message supplies ...`, atau request menggantung sampai timeout.

**Laravel 13 sudah mengatasi ini secara bawaan** lewat `ConfiguresPooledConnections`:
- Saat `DB_DIRECT_HOST` diisi, koneksi `pgsql` runtime mendapat `PDO::ATTR_EMULATE_PREPARES => true` (aman untuk transaction pooling).
- Perintah `migrate`, `rollback`, `fresh`, `db`, dan `db:seed` otomatis memakai koneksi `pgsql::direct` dengan native prepares (`false`) pada port `5432`.

Semua migration yang ada hanya memakai `Blueprint` standar (`create`, `string`, `date`, `time`, `foreignId()->constrained()`, `timestamps`, `index`, `unique`) — kompatibel untuk MySQL lokal maupun PostgreSQL Supabase, tanpa raw SQL khusus database.

### Cara A (Direkomendasikan): runtime 6543 + `DB_DIRECT_*` 5432

1. Isi `DB_HOST`/`DB_PORT` = Transaction Pooler (`6543`) **dan** `DB_DIRECT_HOST`/`DB_DIRECT_PORT` = Session Pooler (`5432`) di Vercel Dashboard.
   - Bila host database langsung (`db.<ref>.supabase.co:5432`) hanya reachable via IPv6 dari lingkungan Anda, gunakan **Session Pooler** (`aws-0-<region>.pooler.supabase.com:5432`) sebagai `DB_DIRECT_HOST`.
2. Jalankan dari komputer lokal/CLI (bukan dari fungsi Vercel) dengan nilai env produksi yang sama:

```bash
# Pastikan APP_ENV=production dan variabel DB_DIRECT_* terisi di .env lokal/CLI
php artisan migrate --force
php artisan db:seed --force
# atau sekaligus:
php artisan migrate --force --seed
```

`migrate` otomatis memakai `pgsql::direct`; verifikasi dengan:

```bash
php artisan db:show
```

3. Cek endpoint `https://<domain>/up` dan halaman beranda/admin.

### Cara B (Alternatif): sementara pakai Session Pooler 5432 untuk seluruh perintah

Jika `DB_DIRECT_HOST` belum disetel:
1. Di lingkungan CLI untuk migrasi, set sementara `DB_HOST=aws-0-<region>.pooler.supabase.com`, `DB_PORT=5432` (Session Pooler), `DB_SSLMODE=require`, dan **kosongkan** `DB_DIRECT_HOST`.
2. Jalankan `php artisan migrate --force` lalu `php artisan db:seed --force`.
3. Kembalikan `DB_PORT=6543` untuk runtime Vercel lalu redeploy.

### Perhatian `migrate:fresh --seed`

`php artisan migrate:fresh --seed` akan **men-drop seluruh tabel** sebelum membuat ulang. Hanya gunakan pada database baru/kosong atau saat reset data demo. **Jangan dijalankan pada database produksi yang sudah berisi data.** Untuk Pembaruan skema di produksi selalu gunakan `php artisan migrate --force`.

## 4. Langkah Deploy Pertama Kali

```bash
# 1. Pastikan status git bersih & .env tidak ikut ter-commit
git status
git ls-files .env   # harus kosong

# 2. Commit & push
git add .
git commit -m "chore: siapkan deploy Vercel + Supabase PostgreSQL"
git push origin <branch>

# 3. Di Vercel: Import repository, isi Environment Variables (bagian 2), Deploy
# 4. Jalankan migrate + seed (bagian 3), lalu cek /up dan /admin/login
```

## 5. Keterbatasan & Tindak Lanjut

- **Unggahan gambar admin** (`DosenController` & `BeritaController` memakai `->store(..., 'public')`) menulis ke `storage/app/public`, yang **tidak persisten** di Vercel serverless. Untuk produksi penuh, disarankan memindahkan disk `public` ke storage objek (mis. Supabase Storage / S3 via Flysystem) dan menyesuaikan controller serta `asset('storage/...')`.
- **Seeder admin** membuat akun default dengan password demo (`PortalPascasarjanaSeeder`); segera ganti password admin setelah deploy pertama dan jangan simpan password produksi di kode/dokumentasi.
- **Uji lokal sebelum deploy**: `php artisan migrate:fresh --seed` (SQLite/MySQL), `npm run build`, lalu `php -S localhost:8000 api/index.php` untuk menyamakan entry point Vercel.
