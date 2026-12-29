# Use Case Diagram — Portal Sekolah Pascasarjana

Diagram ini menggambarkan interaksi dua aktor aktual (**Pengunjung** dan **Administrator**) terhadap fitur-fitur Portal Sekolah Pascasarjana.

```mermaid
flowchart LR
    Pengunjung(("Pengunjung"))
    Admin(("Administrator"))

    subgraph Portal["Sistem Portal Sekolah Pascasarjana"]
        subgraph Publik["Akses Publik (Tanpa Login)"]
            UC1["Melihat Halaman Beranda"]
            UC2["Melihat Jadwal Seminar & Filter Status"]
            UC3["Melihat Informasi Program S2 & S3"]
            UC4["Melihat Berita Terbaru"]
            UC5["Melihat Pengumuman Resmi"]
        end

        subgraph Autentikasi["Autentikasi Admin"]
            UC6["Login Administrator"]
            UC7["Logout Administrator"]
            UC8["Melihat Dashboard Ringkasan Data"]
        end

        subgraph Manajemen["Pengelolaan Konten (CRUD - Wajib Login)"]
            UC9["Mengelola Data Seminar"]
            UC10["Mengelola Program S2 & S3"]
            UC11["Mengelola Berita & Upload Gambar"]
            UC12["Mengelola Pengumuman"]
        end
    end

    Pengunjung --> UC1
    Pengunjung --> UC2
    Pengunjung --> UC3
    Pengunjung --> UC4
    Pengunjung --> UC5

    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
```

## Keterangan Aktor
- **Pengunjung:** Dapat mengakses seluruh halaman informasi publik (`/`, `/jadwal-seminar`, `/program-s2-s3`) tanpa memerlukan akun.
- **Administrator:** Wajib melakukan autentikasi melalui `/admin/login` (dilindungi middleware `auth`) untuk mengakses dashboard dan melakukan operasi CRUD (Create, Read, Update, Delete) pada 4 modul konten.
