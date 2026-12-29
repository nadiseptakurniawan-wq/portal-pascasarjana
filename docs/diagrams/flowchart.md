# Flowchart Sistem — Portal Sekolah Pascasarjana

Diagram alur ini menggambarkan perjalanan utama **Pengunjung** dan **Administrator** dalam menggunakan aplikasi Portal Sekolah Pascasarjana.

## 1. Alur Pengunjung (Halaman Publik)

```mermaid
flowchart TD
    Start(["Mulai"]) --> BukaPortal["Pengunjung membuka Portal (/)"]
    BukaPortal --> TampilBeranda["Tampil Beranda: Hero, Sambutan, Visi Misi, Berita, Pengumuman, Program Studi, Fasilitas"]
    TampilBeranda --> PilihInfo{"Pilih informasi"}

    PilihInfo -->|"Jadwal Seminar"| HalSeminar["Buka /jadwal-seminar"]
    HalSeminar --> FilterSeminar["Filter status seminar (Alpine.js)"]
    FilterSeminar --> EndPub(["Selesai"])

    PilihInfo -->|"Program S2/S3"| HalProgram["Buka /program-s2-s3"]
    HalProgram --> LihatSyarat["Lihat deskripsi & persyaratan S2/S3 + 4 tahap pendaftaran"]
    LihatSyarat --> EndPub

    PilihInfo -->|"Berita / Pengumuman / Prodi / Fasilitas"| ScrollBeranda["Lihat bagian terkait di Beranda"]
    ScrollBeranda --> EndPub
```

## 2. Alur Administrator (Login & CRUD)

```mermaid
flowchart TD
    StartAdmin(["Mulai"]) --> BukaLogin["Admin membuka /admin/login"]
    BukaLogin --> IsiKredensial["Masukkan Email & Password"]
    IsiKredensial --> Validasi{"Kredensial valid?"}

    Validasi -->|"Tidak"| PesanError["Tampilkan pesan error login"]
    PesanError --> IsiKredensial

    Validasi -->|"Ya"| BuatSesi["Regenerasi sesi & masuk Dashboard (/admin/dashboard)"]
    BuatSesi --> PilihModul{"Pilih modul pengelolaan"}

    PilihModul -->|"Seminar"| ModulSeminar["/admin/seminars"]
    PilihModul -->|"Program S2/S3"| ModulProgram["/admin/programs"]
    PilihModul -->|"Berita"| ModulBerita["/admin/news"]
    PilihModul -->|"Pengumuman"| ModulPengumuman["/admin/announcements"]

    ModulSeminar --> AksiCRUD{"Pilih aksi"}
    ModulProgram --> AksiCRUD
    ModulBerita --> AksiCRUD
    ModulPengumuman --> AksiCRUD

    AksiCRUD -->|"Lihat / Cari / Filter"| TampilData["Tampilkan daftar data dari database"]
    AksiCRUD -->|"Tambah"| FormTambah["Isi form & simpan data baru"]
    AksiCRUD -->|"Ubah"| FormEdit["Ubah data & simpan perubahan"]
    AksiCRUD -->|"Hapus"| KonfirmasiHapus["Konfirmasi & hapus data"]

    TampilData --> Lanjut{"Keluar atau lanjut?"}
    FormTambah --> Notif["Simpan ke database & tampilkan notifikasi sukses"]
    FormEdit --> Notif
    KonfirmasiHapus --> Notif
    Notif --> Lanjut

    Lanjut -->|"Lanjut"| PilihModul
    Lanjut -->|"Logout"| ProsesLogout["POST /admin/logout (invalidasi sesi & token CSRF)"]
    ProsesLogout --> EndAdmin(["Kembali ke /admin/login"])
```
