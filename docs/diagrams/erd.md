# Entity Relationship Diagram (ERD) — Portal Sekolah Pascasarjana

Diagram ini disusun berdasarkan struktur migration dan model Eloquent aktual di proyek Laravel 13 (`database/migrations/` dan `app/Models/`).

> **Catatan Relasi:**
> Keempat tabel inti konten (`seminars`, `programs`, `news`, `announcements`) sengaja dirancang berdiri sendiri tanpa *foreign key* agar struktur tetap sederhana dan mendukung seminar lintas jenjang (S2 & S3). Kolom `sessions.user_id` merupakan *nullable indexed column* untuk menyimpan sesi pengguna yang sedang login.

```mermaid
erDiagram
    users {
        BIGINT id PK
        VARCHAR name
        VARCHAR email UK
        TIMESTAMP email_verified_at "nullable"
        VARCHAR password
        VARCHAR remember_token "nullable"
        TIMESTAMP created_at "nullable"
        TIMESTAMP updated_at "nullable"
    }

    sessions {
        VARCHAR id PK
        BIGINT user_id "nullable, indexed"
        VARCHAR ip_address "nullable"
        TEXT user_agent "nullable"
        TEXT payload
        INTEGER last_activity "indexed"
    }

    seminars {
        BIGINT id PK
        VARCHAR title
        TEXT description
        VARCHAR program_name
        DATE seminar_date
        VARCHAR time_range
        VARCHAR location
        VARCHAR short_location "nullable"
        VARCHAR status "default: dibuka"
        TIMESTAMP created_at "nullable"
        TIMESTAMP updated_at "nullable"
    }

    programs {
        BIGINT id PK
        VARCHAR slug UK
        VARCHAR degree UK "S2 / S3"
        VARCHAR level_label
        VARCHAR title
        VARCHAR short_title
        VARCHAR accreditation "default: Akreditasi Unggul"
        VARCHAR duration
        VARCHAR program_count
        TEXT summary
        TEXT description
        JSON requirements
        TIMESTAMP created_at "nullable"
        TIMESTAMP updated_at "nullable"
    }

    news {
        BIGINT id PK
        VARCHAR title
        VARCHAR category
        TEXT excerpt
        TEXT content "nullable"
        VARCHAR image "nullable"
        VARCHAR image_alt "nullable"
        DATE published_at
        TIMESTAMP created_at "nullable"
        TIMESTAMP updated_at "nullable"
    }

    announcements {
        BIGINT id PK
        VARCHAR title
        TEXT content
        DATE published_at
        TIMESTAMP created_at "nullable"
        TIMESTAMP updated_at "nullable"
    }

    users ||--o{ sessions : "memiliki sesi"
```

## Ringkasan Tabel Pendukung Bawaan Laravel
Selain tabel utama di atas, migration bawaan Laravel 13 juga menyediakan:
- `password_reset_tokens` (reset password)
- `cache` dan `cache_locks` (cache driver `database`)
- `jobs`, `job_batches`, dan `failed_jobs` (queue driver `database`)
- `migrations` (pencatatan batch migration)
