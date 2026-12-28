# AGENTS.md

## 1. Identitas Proyek

Nama proyek: Portal Sekolah Pascasarjana  
Nomor proyek: 18  
Mata kuliah: Interaksi Manusia dan Komputer (IMK)  
Program studi: D3 Teknik Informatika  
Semester: III  

Proyek ini merupakan pengembangan portal informasi Sekolah Pascasarjana sebagai bagian dari Ujian Akhir Semester Praktik IMK.

## 2. Tujuan Aplikasi

Membangun portal informasi Sekolah Pascasarjana berbasis web yang menyediakan informasi akademik, profil institusi, berita, pengumuman, serta informasi program pendidikan S2 dan S3.

Aplikasi memiliki dua bagian utama:
- Halaman publik yang dapat diakses oleh pengunjung tanpa login.
- Halaman admin untuk mengelola konten dan informasi portal.

## 3. Teknologi yang Digunakan

Gunakan teknologi berikut sesuai ketentuan UAS:

- Backend: Laravel 13.
- Bahasa pemrograman: PHP.
- Template: Blade.
- CSS Framework: Tailwind CSS.
- JavaScript: Alpine.js.
- Database lokal: MySQL.
- Database online: PostgreSQL melalui Supabase.
- IDE: Antigravity.
- Desain UI/UX: Google Stitch.
- AI Coding Agent: OpenCode.

Jangan mengganti teknologi utama tanpa persetujuan pengguna.

## 4. Struktur Halaman Publik

Halaman publik wajib memiliki bagian berikut:

1. Navbar: Logo, nama institusi, dan navigasi.
2. Hero Section: Tampilan utama portal dengan judul dan deskripsi.
3. Sambutan: Informasi sambutan pimpinan Sekolah Pascasarjana.
4. Berita: Daftar berita dan informasi terbaru.
5. Pengumuman: Informasi resmi dari institusi.
6. Visi dan Misi: Penjelasan visi dan misi institusi.
7. Program Studi: Informasi program pendidikan S2 dan S3.
8. Fasilitas: Informasi fasilitas pendukung akademik.
9. Modul Khusus: Jadwal seminar dan informasi program S2/S3.
10. Footer: Informasi kontak, alamat, dan tautan penting.

## 5. Modul Khusus Proyek

Modul khusus merupakan fitur pembeda utama proyek nomor 18.

### A. Jadwal Seminar

Halaman publik harus menampilkan informasi seminar, meliputi:
- Nama atau judul seminar.
- Deskripsi seminar.
- Tanggal pelaksanaan.
- Waktu pelaksanaan.
- Lokasi seminar.
- Program studi terkait.
- Status seminar.

Pengunjung dapat melihat daftar seminar dan informasi detailnya.

### B. Informasi Program S2/S3

Halaman publik harus menampilkan informasi program pendidikan:
- Nama program.
- Jenjang pendidikan (S2 atau S3).
- Deskripsi program.
- Informasi persyaratan.
- Informasi akademik terkait.

### C. Pengelolaan Admin

Admin harus dapat melakukan operasi CRUD (Create, Read, Update, Delete) terhadap:
- Data seminar.
- Data program pendidikan S2/S3.
- Berita.
- Pengumuman.

## 6. Hak Akses Pengguna

### Pengunjung
- Melihat halaman utama.
- Melihat profil institusi.
- Melihat berita dan pengumuman.
- Melihat informasi program S2/S3.
- Melihat jadwal dan detail seminar.

### Admin
- Login ke halaman admin.
- Mengelola data seminar.
- Mengelola program S2/S3.
- Mengelola berita.
- Mengelola pengumuman.
- Menambah, mengubah, melihat, dan menghapus data.

Pengunjung tidak memerlukan akun untuk mengakses informasi publik.

## 7. Ketentuan Desain UI/UX

- Desain harus modern, profesional, bersih, dan mudah digunakan.
- Gunakan identitas visual yang sesuai dengan lingkungan akademik.
- Navigasi harus jelas dan konsisten.
- Gunakan tipografi yang mudah dibaca.
- Perhatikan konsistensi warna, jarak, ukuran, dan komponen.
- Tampilan wajib responsif pada ukuran layar 360 px dan 1366 px.
- Prioritaskan pengalaman pengguna desktop dan mobile.
- Hindari desain yang terlalu ramai.

## 8. Ketentuan Pengembangan

- Gunakan struktur MVC Laravel.
- Gunakan Blade untuk membangun halaman.
- Gunakan Tailwind CSS untuk styling.
- Gunakan Alpine.js untuk interaksi frontend.
- Gunakan migration untuk mengelola struktur database.
- Gunakan model untuk berinteraksi dengan database.
- Gunakan controller untuk mengatur alur aplikasi.
- Gunakan validasi pada setiap formulir.
- Gunakan routing Laravel secara terstruktur.
- Pisahkan halaman publik dan admin.
- Jangan menumpuk seluruh kode dalam satu file.
- Hindari penggunaan library tambahan yang tidak diperlukan.

## 9. Ketentuan Database

Database lokal menggunakan MySQL.

Database online menggunakan PostgreSQL melalui Supabase.

Data utama aplikasi meliputi:
- seminars
- programs
- news
- announcements

Gunakan relasi database jika memang diperlukan dan sesuai kebutuhan aplikasi.

Pastikan struktur database konsisten dengan kebutuhan fitur dan PRD.

## 10. Keamanan

- Jangan menampilkan halaman admin tanpa autentikasi.
- Lindungi seluruh route khusus admin.
- Gunakan validasi input.
- Gunakan CSRF protection Laravel.
- Jangan menyimpan password dalam bentuk teks biasa.
- Jangan mengunggah file .env, API key, atau password ke GitHub.
- Jangan menuliskan informasi rahasia ke dalam kode sumber.

## 11. Aturan AI Agent

Saat membantu mengembangkan proyek:

1. Pahami struktur proyek sebelum melakukan perubahan.
2. Ikuti seluruh ketentuan dalam file AGENTS.md.
3. Jangan menghapus file yang sudah ada tanpa alasan dan persetujuan pengguna.
4. Jangan membuat fitur di luar ruang lingkup proyek tanpa persetujuan pengguna.
5. Gunakan kode yang sederhana dan mudah dipahami mahasiswa pemula.
6. Jelaskan fungsi kode yang dibuat atau diubah.
7. Jangan mengganti teknologi yang sudah ditentukan.
8. Jangan membuat data atau informasi institusi yang tidak diketahui sebagai fakta.
9. Pastikan setiap perubahan tidak merusak fitur yang sudah berjalan.
10. Kerjakan proyek secara bertahap sesuai instruksi pengguna.

## 12. Kriteria Penyelesaian

Proyek dianggap selesai apabila:

- Seluruh halaman publik tersedia.
- Modul khusus seminar dan program S2/S3 berfungsi.
- Admin dapat melakukan CRUD terhadap data yang ditentukan.
- Tampilan responsif pada desktop dan mobile.
- Database berjalan sesuai konfigurasi.
- Aplikasi dapat dijalankan secara lokal.
- Aplikasi dapat diakses secara online.
- Seluruh kode dapat dijelaskan dan dipahami oleh pengembang.