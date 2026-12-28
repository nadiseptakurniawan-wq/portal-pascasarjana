# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# PORTAL SEKOLAH PASCASARJANA

## 1. Informasi Proyek

- Nama Proyek: Portal Sekolah Pascasarjana
- Jenis Aplikasi: Website Portal Institusi Perguruan Tinggi
- Institusi: Sekolah Pascasarjana
- Framework: Laravel 13
- Bahasa Pemrograman: PHP
- Frontend: Blade, Tailwind CSS, Alpine.js
- Database: MySQL
- Target Pengguna: Pengunjung dan Administrator

## 2. Deskripsi Proyek

Portal Sekolah Pascasarjana merupakan website informasi yang dibuat untuk menyediakan informasi mengenai profil institusi, program pendidikan, berita, pengumuman, fasilitas, serta jadwal seminar.

Website ini bertujuan mempermudah masyarakat, khususnya calon mahasiswa dan mahasiswa pascasarjana, dalam memperoleh informasi akademik dan kegiatan yang diselenggarakan oleh Sekolah Pascasarjana.

Website memiliki dua bagian utama, yaitu halaman publik yang dapat diakses oleh semua pengunjung dan halaman administrator yang digunakan untuk mengelola informasi website.

## 3. Tujuan Sistem

1. Menyediakan pusat informasi resmi Sekolah Pascasarjana.
2. Mempermudah pengunjung memperoleh informasi program pendidikan S2 dan S3.
3. Menyediakan informasi jadwal seminar secara terstruktur.
4. Mempermudah administrator mengelola konten website.
5. Menampilkan informasi institusi melalui website yang responsif.

## 4. Pengguna dan Hak Akses

### 4.1 Pengunjung

Pengunjung merupakan pengguna yang mengakses halaman publik website.

Hak akses:
- Melihat halaman utama.
- Melihat sambutan institusi.
- Melihat berita.
- Melihat pengumuman.
- Melihat visi dan misi.
- Melihat informasi program studi.
- Melihat informasi fasilitas.
- Melihat jadwal seminar.
- Melihat informasi program S2 dan S3.

### 4.2 Administrator

Administrator merupakan pengguna yang bertanggung jawab mengelola konten website.

Hak akses:
- Login ke halaman administrator.
- Melihat dashboard.
- Menambah, melihat, mengubah, dan menghapus berita.
- Mengelola pengumuman.
- Mengelola informasi program studi.
- Mengelola jadwal seminar.
- Mengelola informasi fasilitas.
- Mengelola informasi institusi.
- Logout dari sistem.

## 5. Kebutuhan Fungsional

### 5.1 Halaman Publik

1. Beranda
   - Menampilkan hero section.
   - Menampilkan sambutan institusi.
   - Menampilkan berita terbaru.
   - Menampilkan pengumuman.
   - Menampilkan ringkasan informasi institusi.

2. Profil Institusi
   - Menampilkan sejarah singkat.
   - Menampilkan visi dan misi.
   - Menampilkan informasi institusi.

3. Program Studi
   - Menampilkan informasi pendidikan S2.
   - Menampilkan informasi pendidikan S3.
   - Menampilkan deskripsi program studi.

4. Berita
   - Menampilkan daftar berita.
   - Menampilkan detail berita.

5. Pengumuman
   - Menampilkan daftar pengumuman.
   - Menampilkan detail pengumuman.

6. Fasilitas
   - Menampilkan informasi fasilitas yang tersedia.

7. Jadwal Seminar
   - Menampilkan daftar seminar.
   - Menampilkan judul seminar.
   - Menampilkan tanggal dan waktu.
   - Menampilkan lokasi.
   - Menampilkan deskripsi seminar.

### 5.2 Halaman Administrator

1. Login
   - Administrator dapat masuk menggunakan email dan password.

2. Dashboard
   - Menampilkan ringkasan informasi website.

3. Manajemen Berita
   - Menambah berita.
   - Mengubah berita.
   - Menghapus berita.
   - Melihat daftar berita.

4. Manajemen Pengumuman
   - Menambah pengumuman.
   - Mengubah pengumuman.
   - Menghapus pengumuman.

5. Manajemen Program Studi
   - Menambah informasi program studi.
   - Mengubah informasi program studi.
   - Menghapus informasi program studi.

6. Manajemen Seminar
   - Menambah jadwal seminar.
   - Mengubah jadwal seminar.
   - Menghapus jadwal seminar.
   - Melihat daftar seminar.

7. Manajemen Fasilitas
   - Menambah informasi fasilitas.
   - Mengubah informasi fasilitas.
   - Menghapus informasi fasilitas.

## 6. Kebutuhan Data

Data utama yang digunakan dalam sistem meliputi:

1. Users
   - id
   - name
   - email
   - password

2. News
   - id
   - title
   - content
   - image
   - published_at

3. Announcements
   - id
   - title
   - content
   - published_at

4. Study Programs
   - id
   - name
   - degree
   - description

5. Seminars
   - id
   - title
   - description
   - date
   - time
   - location

6. Facilities
   - id
   - name
   - description
   - image

7. Institution Profiles
   - id
   - history
   - vision
   - mission

## 7. Kebutuhan Nonfungsional

1. Website harus responsif pada ukuran layar 360 px dan 1366 px.
2. Website menggunakan tampilan yang sederhana dan mudah dipahami.
3. Halaman administrator hanya dapat diakses setelah login.
4. Password administrator harus disimpan dalam bentuk hash.
5. Website harus memiliki navigasi yang jelas.
6. Data yang dikelola administrator harus tersimpan di database.

## 8. Kriteria Selesai

Proyek dinyatakan selesai apabila:

1. Halaman publik dapat diakses tanpa login.
2. Seluruh fitur dasar portal dapat ditampilkan.
3. Informasi program S2 dan S3 tersedia.
4. Jadwal seminar dapat ditampilkan.
5. Administrator dapat login dan logout.
6. Administrator dapat melakukan CRUD pada data yang dikelola.
7. Website dapat menampilkan data dari database.
8. Tampilan website responsif pada desktop dan mobile.
9. Website dapat dijalankan secara online.

## 9. Batasan Sistem

1. Website berfokus pada penyampaian informasi Sekolah Pascasarjana.
2. Sistem tidak mencakup proses pendaftaran mahasiswa secara online.
3. Sistem tidak mencakup pembayaran biaya pendidikan.
4. Pengelolaan konten dilakukan oleh administrator.
5. Pengunjung hanya dapat melihat informasi yang tersedia.