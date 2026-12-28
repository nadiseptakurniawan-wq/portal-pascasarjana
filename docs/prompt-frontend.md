# Prompt Frontend: Portal Sekolah Pascasarjana

## 1. Tujuan Pembangunan Frontend
Membangun antarmuka pengguna (UI) portal informasi Sekolah Pascasarjana yang modern, bersih, profesional, dan responsif. Frontend bertujuan untuk menyajikan informasi institusi, program pendidikan (S2/S3), berita, pengumuman, dan jadwal seminar secara efisien agar mudah diakses dan dipahami oleh calon mahasiswa dan pengunjung, dengan mengacu sepenuhnya pada desain Google Stitch.

## 2. Teknologi yang Wajib Digunakan
- **Framework:** Laravel 13
- **Templating Engine:** Blade
- **CSS Framework:** Tailwind CSS
- **JavaScript:** Alpine.js

## 3. Struktur Halaman Publik (Referensi: Desain Google Stitch)
1. **Beranda:**
   - Hero Section.
   - Informasi Program S2 dan S3.
   - Jadwal Seminar Terdekat.
   - Sambutan Pimpinan.
   - Visi dan Misi.
   - Berita Terbaru.
   - Pengumuman.
   - Daftar Program Studi.
   - Informasi Fasilitas Penunjang Riset.
   - Footer.
2. **Jadwal Seminar:** Daftar seminar lengkap (mengikuti desain responsif desktop/mobile).
3. **Informasi Program:** Detail program S2 dan S3 (mengikuti desain responsif desktop/mobile).

## 4. Referensi Visual dan Komponen
- **Referensi Utama:** Implementasi WAJIB mengikuti file desain HTML Google Stitch yang tersedia di `design/screens/`.
- **Responsivitas:** Wajib mendukung ukuran layar 360px (mobile) dan 1366px (desktop).
- **Komponen UI:** Navigasi, Header, Footer, Kartu, Tabel, dan Tombol harus konsisten dengan *design-system.json*.

## 5. Implementasi Teknis
- **Data:** Gunakan **data statis (mockup)** selama fase pengembangan frontend. Belum diperlukan integrasi backend atau database.
- **Struktur File:** Gunakan *Components* di Blade untuk memecah UI (misalnya: `layouts.app`, `components.navbar`, `components.footer`, `components.card`).
- **Interaksi:** Gunakan Alpine.js untuk interaksi ringan (dropdown, tab, modal) sesuai desain.

## 6. Aksesibilitas dan UX
- Mempertahankan palet warna, tipografi, dan spasi sesuai pedoman *design-system.json*.
- Hierarki informasi yang jelas untuk kemudahan navigasi pengunjung.

## 7. Kriteria Keberhasilan
- Implementasi frontend presisi terhadap desain HTML Google Stitch.
- Halaman Beranda memuat seluruh 10 bagian yang ditentukan secara lengkap.
- Halaman Jadwal Seminar dan Informasi Program S2/S3 tampil optimal di mobile dan desktop.
- Kode bersih, terstruktur, dan menggunakan data statis yang valid.
- Tidak ada fitur tambahan di luar PRD.
