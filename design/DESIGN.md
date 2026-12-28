# DESIGN.md — Portal Sekolah Pascasarjana

Dokumentasi ini diekspor dari proyek Google Stitch melalui Stitch MCP tanpa mengubah desain asli maupun menambahkan data di luar informasi yang tersedia.

---

## 1. Identitas Proyek

| Atribut | Nilai (dari Stitch MCP) |
| --- | --- |
| Nama Proyek Stitch | `UAS IMK` |
| Project ID | `4436813787909305132` (`projects/4436813787909305132`) |
| Sistem Desain | `Portal Sekolah Pascasarjana - Design System` (`assets/canvas_node_node_3179287259690964030`) |
| Visibilitas | `PRIVATE` (`RESTRICTED`) |
| Tipe Proyek | `DESIGN_V2` (`origin: WEB`) |
| Terakhir Diperbarui | `2026-12-28T05:12:08.938551Z` |
| Deskripsi Sistem Desain | *"Sistem desain akademis modern bernuansa navy blue, putih bersih, dan aksen emas untuk portal informasi Sekolah Pascasarjana."* |
| Gaya Bahasa & Tone | Bahasa Indonesia baku, formal, ramah, dan informatif (*Title Case* untuk judul/navigasi/nama prodi, *Sentence case* untuk deskripsi/pengumuman). Format tanggal: `14 Januari 2027`, waktu: `09.00 – 11.30 WIB` (`tabular-nums`). |

> **Catatan sumber aset:** Seluruh layar pada Stitch MCP menyediakan file HTML (`text/html`) melalui `htmlCode.name`, sedangkan field `screenshot` kosong (`{}`) sehingga tidak ada file gambar PNG terpisah untuk masing-masing layar. Pada `beranda-desktop.html` (5 gambar JPEG) dan `beranda-mobile.html` (4 gambar JPEG), foto sudah tertanam langsung sebagai data URI `base64`.

---

## 2. Daftar Enam Layar Desain

| No | Judul Layar (Stitch) | Screen ID | Perangkat | Ukuran (px) | File Hasil Ekspor | Gambar Tertanam |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Beranda (Desktop 1366px) | `node_9434295444272073372` | `DESKTOP` | `1366 × 3996` | [beranda-desktop.html](screens/beranda-desktop.html) | 5 JPEG (`base64`) |
| 2 | Jadwal Seminar (Desktop 1366px) | `node_3684600029209369073` | `DESKTOP` | `1366 × 1468` | [jadwal-seminar-desktop.html](screens/jadwal-seminar-desktop.html) | 0 |
| 3 | Program S2 & S3 (Desktop 1366px) | `node_6784466694200908831` | `DESKTOP` | `1366 × 1596` | [program-s2-s3-desktop.html](screens/program-s2-s3-desktop.html) | 0 |
| 4 | Beranda (Mobile) | `node_4040994523520362241` | `MOBILE` | `390 × 4500` | [beranda-mobile.html](screens/beranda-mobile.html) | 4 JPEG (`base64`) |
| 5 | Jadwal Seminar (Mobile) | `node_12607469724688513193` | `MOBILE` | `390 × 1847` | [jadwal-seminar-mobile.html](screens/jadwal-seminar-mobile.html) | 0 |
| 6 | Program S2 & S3 (Mobile) | `node_14647680983003881686` | `MOBILE` | `390 × 1909` | [program-s2-s3-mobile.html](screens/program-s2-s3-mobile.html) | 0 |

---

## 3. Struktur Halaman

Seluruh layar menggunakan header sticky (`bg-light-primary text-light-on-primary`) dengan tautan navigasi yang sama: **Beranda**, **Jadwal Seminar**, **Program S2/S3**, **Program Studi**, dan **Fasilitas**.

### A. Beranda (`beranda-desktop.html` & `beranda-mobile.html`)
1. **Header / Navbar**: Logo ikon `school`, nama `Sekolah Pascasarjana`, sublabel, serta 5 tautan navigasi utama.
2. **Hero Section** (`bg-light-primary-container`): Judul utama *"Pusat Keunggulan Pendidikan Magister dan Doktor"* dan gambar gedung kampus modern.
3. **Modul Khusus — Program S2 & S3 dan Jadwal Seminar Terdekat** (`bg-light-surface-container-low`):
   - Ringkasan 2 kartu program (*Program Magister* & *Program Doktor*).
   - Pratinjau daftar jadwal seminar terdekat dengan lencana status (*Pendaftaran Dibuka*, *Terbuka untuk Umum*, dan *Kuota Terbatas* pada desktop).
4. **Sambutan Pimpinan** (`bg-light-surface`): Foto Direktur (`Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.`) dan tajuk *"Membangun Tradisi Riset Lintas Disiplin yang Berdampak"*.
5. **Visi & Misi** (`bg-light-primary`): Latar navy gelap dengan teks putih menampilkan *Visi Sekolah Pascasarjana* dan *Misi Utama*.
6. **Berita Terbaru & Pengumuman** (`bg-light-surface`):
   - Berita terbaru dengan foto kegiatan (*Simposium Internasional Riset Iklim & Kebijakan Publik 2026*, *Perluasan Akses Jurnal Ilmiah & Ruang Riset Digital* pada desktop).
   - Daftar pengumuman resmi (*Pembukaan Pendaftaran Mahasiswa Baru Gelombang I TA 2027/2028*, *Jadwal Pengisian KRS Semester Genap 2026/2027*, *Batas Akhir Unggah Draft Disertasi & Tesis Wisuda Periode II* pada desktop).
7. **Program Studi** (`#program-studi`, `bg-light-surface-container-low`): Desktop menampilkan 3 kartu program studi (*Ilmu Lingkungan & Sumber Daya*, *Kebijakan Publik & Manajemen*, *Teknologi Informasi & Sistem*).
8. **Fasilitas** (`#fasilitas`): Menampilkan informasi fasilitas penunjang riset (pada desktop berupa `<section id="fasilitas">` terpisah dengan 4 subjudul dan foto *Interior Perpustakaan Riset Sekolah Pascasarjana*; pada mobile digabung di dalam `<section id="program-studi">` dengan 2 kartu fasilitas: *Perpustakaan Riset* dan *Laboratorium Terpadu*).
9. **Footer**: Alamat, jam layanan, navigasi portal, kontak telepon/pos-el, dan hak cipta `© 2027 Sekolah Pascasarjana`.

### B. Jadwal Seminar (`jadwal-seminar-desktop.html` & `jadwal-seminar-mobile.html`)
1. **Header / Navbar** (konsisten).
2. **Page Header Banner** (`bg-light-primary-container` dengan garis bawah `border-gold-accent`): Judul *"Jadwal Seminar Sekolah Pascasarjana"* (desktop) / *"Jadwal Seminar"* (mobile).
3. **Konten Utama** (`bg-light-surface`):
   - Bar filter status seminar (tombol chip/tab).
   - **Desktop**: Tabel terstruktur 5 kolom (*Nama Seminar & Deskripsi*, *Tanggal*, *Waktu*, *Lokasi*, *Status*) berisi **5 baris data seminar** contoh dengan status `Pendaftaran Dibuka`, `Terbuka untuk Umum`, `Kuota Terbatas`, dan `Selesai`.
   - **Mobile**: Daftar **4 kartu `<article>`** vertikal yang memuat judul, informasi tanggal, waktu, lokasi, dan badge status.
4. **Footer**.

### C. Program S2 & S3 (`program-s2-s3-desktop.html` & `program-s2-s3-mobile.html`)
1. **Header / Navbar** (konsisten).
2. **Page Header Banner** (`bg-light-primary-container` dengan garis bawah `border-gold-accent`): Judul *"Informasi Program Magister (S2) & Doktor (S3)"* (desktop) / *"Program S2 & S3"* (mobile).
3. **Daftar Program Pendidikan** (`bg-light-surface`): 2 blok `<article>` utama untuk **Program Magister (S2)** dan **Program Doktor (S3)** lengkap dengan lencana `Akreditasi Unggul` serta daftar **Persyaratan Utama**.
4. **Proses Pendaftaran** (`#proses-pendaftaran`, `bg-light-surface-container-low`):
   - Desktop: *"Gambaran Proses Pendaftaran S2 & S3"* dalam **4 langkah** (*Registrasi & Unggah Berkas*, *Verifikasi Administrasi*, *Wawancara Akademik*, *Pengumuman & Registrasi Ulang*).
   - Mobile: *"Proses Pendaftaran"* dalam **3 langkah ringkas** (*Registrasi & Unggah Berkas*, *Verifikasi & Wawancara Akademik*, *Pengumuman & Registrasi Ulang*).
5. **Footer**.

---

## 4. Warna Utama dan Tipografi

Data diambil langsung dari token [stitch-design-system.md](stitch-design-system.md) dan konfigurasi Tailwind yang tertanam di setiap layar HTML.

### Palet Warna (Light Mode — Digunakan pada Keenam Layar)

| Peran Token | Nama Token | Kode Hex | Penggunaan Utama |
| --- | --- | --- | --- |
| Primary | `light-primary` | `#001531` | Navbar, section Visi & Misi, header utama, teks penting |
| Primary Container | `light-primary-container` | `#102A4C` | Hero banner, page header banner, batas navbar |
| On Primary | `light-on-primary` | `#FFFFFF` | Teks dan ikon di atas latar navy |
| On Primary Container | `light-on-primary-container` | `#E0EAFF` | Teks sekunder di atas `primary-container` |
| Gold Accent | `gold-accent` | `#C6972C` | Aksen kehormatan, garis bawah banner, penanda S2/S3 & akreditasi |
| Secondary | `light-secondary` | `#7A5900` | Aksen emas gelap untuk teks/ikon kontras tinggi |
| Secondary Container | `light-secondary-container` | `#FFDEA2` | Latar lencana aksen emas (`on`: `#402D00`) |
| Background / Surface | `light-surface` | `#FAF9FC` | Latar dasar halaman |
| Surface Container Lowest | `light-surface-container-lowest` | `#FFFFFF` | Latar kartu, tabel, dan blok konten bersih |
| Surface Container Low | `light-surface-container-low` | `#F5F3F6` | Pembeda latar section bergantian |
| Surface Variant | `light-surface-variant` | `#E0E2EB` | Elemen pembatas / variasi permukaan |
| On Surface | `light-on-surface` | `#1B1B1E` | Teks isi utama |
| On Surface Variant | `light-on-surface-variant` | `#44474E` | Teks keterangan / metadata |
| Outline / Variant | `light-outline` / `light-outline-variant` | `#74777F` / `#C4C6CF` | Garis tepi halus dan pemisah section |
| Success | `success` / `success-container` / `on-success-container` | `#1B6E3A` / `#D8F3E1` / `#0F4523` | Status seminar `Pendaftaran Dibuka` |
| Warning | `warning` / `warning-container` / `on-warning-container` | `#8C5A00` / `#FFECD1` / `#5C3900` | Status seminar `Kuota Terbatas` |
| Error | `light-error` / `error-container` / `on-error-container` | `#BA1A1A` / `#FFDAD6` / `#93000A` | Penanda error / peringatan tinggi |

> Palet Dark Mode juga tersedia sebagai token cadangan di [stitch-design-system.md](stitch-design-system.md) (misalnya `background: #121316`, `primary: #B0C7F2`, `secondary: #F2BF51`), namun seluruh layar yang diekspor menggunakan Light Mode.

### Tipografi (Google Fonts)

| Peran | Font Family | Weight | Skala Ukuran Utama |
| --- | --- | --- | --- |
| Judul & Tajuk (`display`, `headline`) | **Libre Baskerville** | `700` | `display-lg`: `44px/54px` (`-0.5px`), `display-lg-mobile`: `28px/36px`, `headline-lg`: `32px/42px`, `headline-md`: `24px/32px`, `headline-sm`: `20px/28px` |
| Teks Isi, Navigasi, Label (`title`, `body`, `label`) | **Lato** | `400`, `700` | `title-lg`: `20px/28px`, `title-md`: `16px/24px`, `title-sm`: `14px/20px`, `body-lg`: `16px/26px`, `body-md`: `14px/22px`, `body-sm`: `12px/18px`, `label-lg`: `14px/20px`, `label-md`: `12px/16px`, `label-sm`: `12px/14px` |
| Monospace / Numerik Sejajar (`mono-sm`) | **Spline Sans Mono** | `500` | `12px/18px` (untuk tanggal/jam `tabular-nums`, kode, nomor SK/akreditasi) |
| Ikon | **Material Symbols Outlined** | `100..700` | Digunakan untuk ikon navigasi, kalender, jam, lokasi, status, dan fasilitas |

### Spasi, Bentuk, Elevasi, & Motion
- **Spasi (`spacing`)**: `gutter-xs: 4px`, `gutter-sm: 8px`, `gutter-md: 16px`, `gutter-lg: 24px`, `gutter-xl: 32px`, `section: 56px`, `section-mobile: 36px`, `page-margin: 24px`, `page-margin-mobile: 16px`.
- **Radius sudut (`rounded`)**: `sm: 6px`, `DEFAULT: 8px`, `md: 12px`, `lg: 16px`, `full: 9999px` (pill status).
- **Elevasi**: Lapisan tonal (`surface` → `surface-container-low` → `surface-container-lowest`) dengan garis tepi `outline-variant` dan bayangan ringan `shadow-sm`.
- **Motion**: `state-change` `150ms ease-out`, `surface-enter` `240ms cubic-bezier(0.2, 0, 0, 1)`, `surface-exit` `160ms cubic-bezier(0.3, 0, 1, 1)`.

---

## 5. Komponen UI yang Digunakan

Daftar komponen kanonik yang diekspor dari `manifestJson` sistem desain ke folder `design/components/`:

| Komponen | Kategori | File Referensi | Varian / ID Komponen |
| --- | --- | --- | --- |
| **Badge** | Feedback | [badge.html](components/badge.html) | `Status`: `badge-success`, `badge-warning`, `badge-status`, `badge-numeric` |
| **Button** | Actions | [button.html](components/button.html) | `Primary & Secondary`: `button-primary`, `button-secondary`, `button-accent`, `button-primary-disabled`; `Icon`: `button-icon`; `With Icon`: `button-with-icon` |
| **Card** | Containment | [card.html](components/card.html) | `Elevated`: `card-elevated`; `Action`: `card-action`; `Interactive`: `card-interactive`, `card-interactive-2` |
| **Table** | Navigation | [table.html](components/table.html) | `Standard`: `table-standard` |
| **Typography** | Components | [typography.html](components/typography.html) | `Display`: `typography-display`; `Body`: `typography-body`; `Label`: `typography-label` |

---

## 6. Perbedaan Tampilan Desktop dan Mobile

| Aspek | Desktop (`1366px`) | Mobile (`390px` di Stitch) |
| --- | --- | --- |
| **Grid & Lebar Kontainer** | Multi-kolom (`grid-cols-12`, `md:grid-cols-2`, `md:grid-cols-3`, `lg:grid-cols-4`) dengan kontainer `max-w-7xl` (token design system menyebut `max-w-[1240px]`). | Satu kolom penuh (`grid-cols-1` / flex vertikal) dengan padding horizontal `px-page-margin-mobile` (`16px`). |
| **Header & Navigasi** | Subjudul `"Portal Resmi Program Magister & Doktor"`; 5 tautan navigasi tampil langsung sebaris di header. | Subjudul ringkas `"Program S2 & S3"`; terdapat tombol hamburger `<button>` (`menu`) bersama daftar navigasi. |
| **Jarak Vertikal Section** | `py-section` (`56px`). | `py-section-mobile` (`36px`). |
| **Skala Judul Utama** | `display-lg` (`44px/54px`) melalui `lg:text-display-lg`. | `display-lg-mobile` (`28px/36px`). |
| **Beranda — Jumlah Konten** | 7 `<section>` terpisah; 5 gambar JPEG; menampilkan 3 kartu seminar, 2 berita, 3 pengumuman, 3 prodi, dan section fasilitas terpisah (`#fasilitas`). | 6 `<section>` (fasilitas berada di dalam `#program-studi`); 4 gambar JPEG; ringkasan lebih padat (2 seminar, 1 berita, 2 pengumuman, 2 fasilitas). |
| **Jadwal Seminar — Tampilan Data** | **Tabel `<table>` 5 kolom** (*Nama Seminar & Deskripsi*, *Tanggal*, *Waktu*, *Lokasi*, *Status*) dengan 5 baris contoh. | **Daftar kartu `<article>` vertikal** (4 kartu contoh) tanpa elemen `<table>`. |
| **Jadwal Seminar — Label Filter** | Label lengkap: `Semua Seminar`, `Pendaftaran Dibuka`, `Terbuka untuk Umum`, `Kuota Terbatas`, `Selesai`. | Label singkat: `Semua`, `Dibuka`, `Umum`, `Terbatas`, `Selesai`. |
| **Program S2 & S3 — Alur Pendaftaran** | Grid 4 kolom (`lg:grid-cols-4`) dengan 4 langkah terpisah. | Daftar vertikal dengan 3 langkah gabungan (*Verifikasi & Wawancara Akademik*). |
| **Footer** | Tata letak 3 kolom (identitas & jam layanan, navigasi portal, kontak telepon/pos-el) + hak cipta. | Tata letak ringkas satu blok (nama, alamat + telepon satu baris, dan hak cipta). |

> **Catatan kesesuaian proyek:** Ketentuan responsivitas di `AGENTS.md` menargetkan layar **`360px`** dan **`1366px`**, sedangkan kanvas mobile di Stitch berukuran **`390px`**. Saat implementasi ke Laravel Blade + Tailwind CSS nanti, pastikan tata letak mobile tetap aman tanpa *overflow* horizontal hingga lebar `360px`.
