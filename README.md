# Portal Sekolah Pascasarjana

Aplikasi web portal informasi **Sekolah Pascasarjana** yang dibangun sebagai proyek Ujian Akhir Semester (UAS) Praktik **Interaksi Manusia dan Komputer (IMK)**. Website ini menyediakan informasi akademik publik tanpa login sekaligus panel administrator untuk mengelola konten secara terstruktur.

- **Website Produksi (Online):** https://portal-pascasarjana-omega.vercel.app
- **Repositori GitHub:** https://github.com/nadiseptakurniawan-wq/portal-pascasarjana

---

## Identitas Mahasiswa

| Komponen | Keterangan |
| --- | --- |
| **Nama** | Nadi Septa Kurniawan |
| **NIM** | C030325092 |
| **Program Studi** | D3 Teknik Informatika |
| **Jurusan** | Teknik Elektro |
| **Perguruan Tinggi** | Politeknik Negeri Banjarmasin |
| **Mata Kuliah** | WEB – Praktik Interaksi Manusia dan Komputer (IMK) |
| **Tahun** | 2026 |

---

## Latar Belakang dan Tujuan

Sekolah Pascasarjana membutuhkan media informasi berbasis web yang rapi, konsisten, dan responsif agar informasi akademik seperti jadwal seminar, program pendidikan S2/S3, berita, dan pengumuman mudah diakses oleh calon mahasiswa, mahasiswa aktif, dan masyarakat umum.

Tujuan proyek ini adalah:
1. Menyediakan portal informasi Sekolah Pascasarjana yang dapat diakses publik tanpa login.
2. Menyediakan panel administrator terproteksi untuk mengelola data seminar, program S2/S3, berita, dan pengumuman.
3. Menerapkan antarmuka responsif pada ukuran layar desktop (`1366 px`) dan mobile (`360 px`).
4. Mempublikasikan aplikasi secara online menggunakan Vercel dan Supabase PostgreSQL.

---

## Fitur Aplikasi

### Website Publik (Tanpa Login)
- **Beranda (`/`)**: Hero section, ringkasan program S2 & S3, jadwal seminar terdekat, sambutan pimpinan, visi & misi, berita terbaru, pengumuman resmi, daftar program studi, fasilitas penunjang riset, dan footer.
- **Jadwal Seminar (`/jadwal-seminar`)**: Daftar lengkap 5+ agenda seminar dengan informasi judul, deskripsi, program studi terkait, tanggal, waktu, lokasi, dan badge status. Dilengkapi filter status interaktif berbasis **Alpine.js** serta tampilan tabel (desktop) dan kartu (mobile).
- **Program S2 dan S3 (`/program-s2-s3`)**: Informasi detail Program Magister (S2) dan Doktor (S3), akreditasi, persyaratan utama, jumlah program studi, dan 4 tahapan proses pendaftaran.

### Panel Administrator (Wajib Login)
- **Login & Logout (`/admin/login`, `/admin/logout`)**: Autentikasi menggunakan `Auth::attempt()`, password hashing (`bcrypt`), proteksi CSRF, regenerasi sesi, dan middleware `auth`.
- **Dashboard (`/admin/dashboard`)**: Ringkasan jumlah data langsung dari database (`seminars`, `programs`, `news`, `announcements`) beserta tautan navigasi cepat ke seluruh modul CRUD.
- **CRUD Jadwal Seminar (`/admin/seminars`)**: Tambah, lihat, ubah, hapus, pencarian *case-insensitive*, filter status, dan pagination.
- **CRUD Program S2/S3 (`/admin/programs`)**: Tambah, lihat, ubah, hapus, pencarian *case-insensitive*, validasi unik (`slug` & `degree`), serta input berulang untuk daftar persyaratan (JSON).
- **CRUD Berita (`/admin/news`)**: Tambah, lihat, ubah, hapus, pencarian *case-insensitive*, filter kategori, dan unggah gambar (JPEG/PNG/WebP maks. 2 MB) dengan preview.
- **CRUD Pengumuman (`/admin/announcements`)**: Tambah, lihat, ubah, hapus, pencarian *case-insensitive*, dan pagination.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.4, Laravel 13, Composer 2, `league/flysystem-aws-s3-v3`
- **Frontend:** Blade, Tailwind CSS v4, Alpine.js, Vite 8
- **Tipografi & Ikon:** Google Fonts (`Libre Baskerville`, `Lato`, `Spline Sans Mono`), `Material Symbols Outlined`
- **Database Lokal:** MySQL 8.4 (Laragon)
- **Database & Storage Produksi:** Supabase PostgreSQL (Transaction Pooler, SSL) & Supabase Storage (S3-compatible)
- **Deployment:** Vercel Container Runtime, Docker, FrankenPHP, Caddy
- **Desain UI/UX & Alat Bantu:** Google Stitch, Stitch MCP, Antigravity IDE, OpenCode

Daftar lengkap library dan versi aktualnya dapat dilihat pada file **[libraries.txt](libraries.txt)**.

---

## Arsitektur Sistem (Ringkas)

Aplikasi menggunakan pola **MVC (Model-View-Controller)** Laravel 13:
- **Models (`app/Models/`):** `User`, `Seminar`, `Program`, `News`, `Announcement`.
- **Controllers (`app/Http/Controllers/`):**
  - Publik: `HomeController`, `SeminarController`, `ProgramController`.
  - Admin: `Admin\AuthController`, `Admin\DashboardController`, `Admin\SeminarController`, `Admin\ProgramController`, `Admin\NewsController`, `Admin\AnnouncementController`.
- **Views (`resources/views/`):** Layout induk (`layouts/app.blade.php`, `layouts/admin.blade.php`), komponen reusable (`components/`), halaman publik (`pages/`), dan panel admin (`admin/`).
- **Penyimpanan Gambar:** Menggunakan konfigurasi `config('filesystems.news_disk', 'public')` sehingga lokal memakai disk `public` (`storage/app/public/news/`) dan produksi memakai disk `s3` (Supabase Storage). Gambar bawaan di `public/images/` tidak terpengaruh.

---

## Struktur Folder Penting

```text
portal-pascasarjana/
├── app/                # Controller (publik & admin), Model Eloquent, Artisan Command
├── resources/          # Blade views, CSS Tailwind v4, JavaScript Alpine.js
├── routes/             # Definisi route publik dan admin (web.php)
├── database/           # Migration, seeder, dan factory Laravel
├── docs/               # PRD, prompt desain/frontend, skema SQL, diagram, dan bukti
│   ├── bukti/          # 22 screenshot bukti pengerjaan (8 subfolder)
│   └── diagrams/       # Diagram ERD, Use Case, dan Flowchart (Mermaid)
├── design/             # Ekspor referensi desain & design system Google Stitch
├── public/             # Document root, gambar bawaan (public/images/), hasil build Vite
├── Dockerfile          # Multi-stage build Node + FrankenPHP PHP 8.4
├── Caddyfile           # Konfigurasi server FrankenPHP/Caddy
├── vercel.json         # Konfigurasi Vercel Container Runtime
└── libraries.txt       # Daftar lengkap library dan versi aktual
```

---

## Cara Instalasi dan Menjalankan Secara Lokal

1. **Clone repositori dan masuk ke folder proyek:**
   ```bash
   git clone https://github.com/nadiseptakurniawan-wq/portal-pascasarjana.git
   cd portal-pascasarjana
   ```

2. **Install dependensi backend dan frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment:**
   Salin `.env.example` menjadi `.env`, buat `APP_KEY`, lalu sesuaikan konfigurasi database lokal MySQL Anda pada `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan migration, seeder, dan symbolic link storage:**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

5. **Buat akun administrator melalui Artisan Command:**
   ```bash
   php artisan admin:create
   ```

6. **Build aset frontend dan jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000` (publik) dan `http://127.0.0.1:8000/admin/login` (admin).

---

## Dokumentasi Proyek

| Dokumen | Lokasi |
| --- | --- |
| Product Requirements Document (PRD) | `docs/PRD.md` |
| Panduan Proyek | `AGENTS.md` |
| Prompt Desain Google Stitch | `docs/prompt-desain.md` |
| Revisi Desain 1 & 2 | `docs/revisi1-desain.md`, `docs/revisi2-desain.md` |
| Prompt Frontend | `docs/prompt-frontend.md` |
| Diagram ERD | `docs/diagrams/erd.md` |
| Use Case Diagram | `docs/diagrams/use-case.md` |
| Flowchart Sistem | `docs/diagrams/flowchart.md` |
| Bukti Pengerjaan (22 Screenshot) | `docs/bukti/` |
| Daftar Library & Versi | `libraries.txt` |
