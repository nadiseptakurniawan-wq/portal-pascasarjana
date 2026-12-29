-- =============================================================================
-- Portal Sekolah Pascasarjana — PostgreSQL (Supabase) Schema & Initial Data
-- Berdasarkan 7 migration Laravel 13 & 4 seeder aktual pada repositori.
-- Jalankan melalui Supabase SQL Editor (schema: public).
-- =============================================================================

BEGIN;

-- -----------------------------------------------------------------------------
-- 1. Tabel migrations (pencatatan migration Laravel)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "migrations" (
    "id" SERIAL PRIMARY KEY,
    "migration" VARCHAR(255) NOT NULL,
    "batch" INTEGER NOT NULL
);

-- -----------------------------------------------------------------------------
-- 2. 0001_01_01_000000_create_users_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "users" (
    "id" BIGSERIAL PRIMARY KEY,
    "name" VARCHAR(255) NOT NULL,
    "email" VARCHAR(255) NOT NULL,
    "email_verified_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "password" VARCHAR(255) NOT NULL,
    "remember_token" VARCHAR(100) NULL,
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    CONSTRAINT "users_email_unique" UNIQUE ("email")
);

CREATE TABLE IF NOT EXISTS "password_reset_tokens" (
    "email" VARCHAR(255) PRIMARY KEY,
    "token" VARCHAR(255) NOT NULL,
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

CREATE TABLE IF NOT EXISTS "sessions" (
    "id" VARCHAR(255) PRIMARY KEY,
    "user_id" BIGINT NULL,
    "ip_address" VARCHAR(45) NULL,
    "user_agent" TEXT NULL,
    "payload" TEXT NOT NULL,
    "last_activity" INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS "sessions_user_id_index" ON "sessions" ("user_id");
CREATE INDEX IF NOT EXISTS "sessions_last_activity_index" ON "sessions" ("last_activity");

-- -----------------------------------------------------------------------------
-- 3. 0001_01_01_000001_create_cache_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "cache" (
    "key" VARCHAR(255) PRIMARY KEY,
    "value" TEXT NOT NULL,
    "expiration" BIGINT NOT NULL
);

CREATE INDEX IF NOT EXISTS "cache_expiration_index" ON "cache" ("expiration");

CREATE TABLE IF NOT EXISTS "cache_locks" (
    "key" VARCHAR(255) PRIMARY KEY,
    "owner" VARCHAR(255) NOT NULL,
    "expiration" BIGINT NOT NULL
);

CREATE INDEX IF NOT EXISTS "cache_locks_expiration_index" ON "cache_locks" ("expiration");

-- -----------------------------------------------------------------------------
-- 4. 0001_01_01_000002_create_jobs_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "jobs" (
    "id" BIGSERIAL PRIMARY KEY,
    "queue" VARCHAR(255) NOT NULL,
    "payload" TEXT NOT NULL,
    "attempts" SMALLINT NOT NULL,
    "reserved_at" INTEGER NULL,
    "available_at" INTEGER NOT NULL,
    "created_at" INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS "jobs_queue_index" ON "jobs" ("queue");

CREATE TABLE IF NOT EXISTS "job_batches" (
    "id" VARCHAR(255) PRIMARY KEY,
    "name" VARCHAR(255) NOT NULL,
    "total_jobs" INTEGER NOT NULL,
    "pending_jobs" INTEGER NOT NULL,
    "failed_jobs" INTEGER NOT NULL,
    "failed_job_ids" TEXT NOT NULL,
    "options" TEXT NULL,
    "cancelled_at" INTEGER NULL,
    "created_at" INTEGER NOT NULL,
    "finished_at" INTEGER NULL
);

CREATE TABLE IF NOT EXISTS "failed_jobs" (
    "id" BIGSERIAL PRIMARY KEY,
    "uuid" VARCHAR(255) NOT NULL,
    "connection" VARCHAR(255) NOT NULL,
    "queue" VARCHAR(255) NOT NULL,
    "payload" TEXT NOT NULL,
    "exception" TEXT NOT NULL,
    "failed_at" TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT "failed_jobs_uuid_unique" UNIQUE ("uuid")
);

CREATE INDEX IF NOT EXISTS "failed_jobs_connection_queue_failed_at_index"
    ON "failed_jobs" ("connection", "queue", "failed_at");

-- -----------------------------------------------------------------------------
-- 5. 2026_12_28_183620_create_seminars_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "seminars" (
    "id" BIGSERIAL PRIMARY KEY,
    "title" VARCHAR(255) NOT NULL,
    "description" TEXT NOT NULL,
    "program_name" VARCHAR(255) NOT NULL,
    "seminar_date" DATE NOT NULL,
    "time_range" VARCHAR(50) NOT NULL,
    "location" VARCHAR(255) NOT NULL,
    "short_location" VARCHAR(100) NULL,
    "status" VARCHAR(20) NOT NULL DEFAULT 'dibuka',
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

-- -----------------------------------------------------------------------------
-- 6. 2026_12_28_183621_create_programs_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "programs" (
    "id" BIGSERIAL PRIMARY KEY,
    "slug" VARCHAR(50) NOT NULL,
    "degree" VARCHAR(10) NOT NULL,
    "level_label" VARCHAR(100) NOT NULL,
    "title" VARCHAR(255) NOT NULL,
    "short_title" VARCHAR(100) NOT NULL,
    "accreditation" VARCHAR(100) NOT NULL DEFAULT 'Akreditasi Unggul',
    "duration" VARCHAR(100) NOT NULL,
    "program_count" VARCHAR(100) NOT NULL,
    "summary" TEXT NOT NULL,
    "description" TEXT NOT NULL,
    "requirements" JSON NOT NULL,
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    CONSTRAINT "programs_slug_unique" UNIQUE ("slug"),
    CONSTRAINT "programs_degree_unique" UNIQUE ("degree")
);

-- -----------------------------------------------------------------------------
-- 7. 2026_12_28_183622_create_news_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "news" (
    "id" BIGSERIAL PRIMARY KEY,
    "title" VARCHAR(255) NOT NULL,
    "category" VARCHAR(100) NOT NULL,
    "excerpt" TEXT NOT NULL,
    "content" TEXT NULL,
    "image" VARCHAR(255) NULL,
    "image_alt" VARCHAR(255) NULL,
    "published_at" DATE NOT NULL,
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

-- -----------------------------------------------------------------------------
-- 8. 2026_12_28_183623_create_announcements_table.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS "announcements" (
    "id" BIGSERIAL PRIMARY KEY,
    "title" VARCHAR(255) NOT NULL,
    "content" TEXT NOT NULL,
    "published_at" DATE NOT NULL,
    "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

-- -----------------------------------------------------------------------------
-- 9. Pencatatan Batch 1 pada tabel migrations
-- -----------------------------------------------------------------------------
INSERT INTO "migrations" ("migration", "batch")
VALUES
    ('0001_01_01_000000_create_users_table', 1),
    ('0001_01_01_000001_create_cache_table', 1),
    ('0001_01_01_000002_create_jobs_table', 1),
    ('2026_12_28_183620_create_seminars_table', 1),
    ('2026_12_28_183621_create_programs_table', 1),
    ('2026_12_28_183622_create_news_table', 1),
    ('2026_12_28_183623_create_announcements_table', 1);

-- -----------------------------------------------------------------------------
-- 10. Data Awal (sesuai SeminarSeeder, ProgramSeeder, NewsSeeder, AnnouncementSeeder)
-- -----------------------------------------------------------------------------
INSERT INTO "seminars" ("title", "description", "program_name", "seminar_date", "time_range", "location", "short_location", "status", "created_at", "updated_at")
VALUES
    (
        'Seminar Nasional Ketahanan Pangan Berkelanjutan',
        'Pembahasan strategi adaptasi iklim dan inovasi teknologi pertanian bersama guru besar Ilmu Lingkungan.',
        'Magister & Doktor Ilmu Lingkungan',
        '2027-01-15',
        '09.00 – 11.30 WIB',
        'Auditorium Lt. 3 Gedung Pascasarjana',
        'Auditorium Lt. 3',
        'dibuka',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Kolokium Riset Kebijakan Energi Terbarukan',
        'Pemaparan hasil penelitian mahasiswa Magister Teknik Sistem Energi mengenai transisi energi daerah.',
        'Magister Teknik Sistem Energi',
        '2027-01-22',
        '13.30 – 15.30 WIB',
        'Ruang Sidang Utama Lt. 2 & Daring',
        'Ruang Sidang Lt. 2',
        'umum',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Sidang Terbuka Promosi Doktor Ilmu Manajemen',
        'Ujian terbuka disertasi bertopik transformasi tata kelola lembaga keuangan syariah di era digital.',
        'Doktor Ilmu Manajemen',
        '2027-01-29',
        '10.00 – 12.00 WIB',
        'Ruang Promosi Doktor Gedung B',
        'Ruang Promosi Gd. B',
        'terbatas',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Lokakarya Penulisan Artikel Jurnal Internasional Q1',
        'Pendampingan teknis metodologi dan struktur publikasi ilmiah bagi mahasiswa S2 dan S3.',
        'Lintas Program Studi S2 & S3',
        '2027-02-05',
        '09.00 – 14.00 WIB',
        'Lab Riset Digital Lt. 4',
        'Lab Riset Lt. 4',
        'dibuka',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Simposium Internasional Riset Iklim & Kebijakan Publik',
        'Forum tahunan diseminasi hasil riset kolaboratif lintas program studi pascasarjana.',
        'Lintas Program Studi Pascasarjana',
        '2026-12-20',
        '08.30 – 16.00 WIB',
        'Auditorium Utama Pascasarjana',
        'Auditorium Utama',
        'selesai',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    );

INSERT INTO "programs" ("slug", "degree", "level_label", "title", "short_title", "accreditation", "duration", "program_count", "summary", "description", "requirements", "created_at", "updated_at")
VALUES
    (
        'magister',
        'S2',
        'Jenjang Strata Dua',
        'Program Magister (S2)',
        'Program Magister',
        'Akreditasi Unggul',
        '4 Semester',
        '12 Program Studi',
        'Pendalaman keilmuan terapan dan riset strategis untuk pengembangan karier profesional maupun akademik.',
        'Program Magister dirancang untuk memperdalam penguasaan teori dan metodologi riset terapan selama 4 semester (36–42 SKS), mempersiapkan lulusan sebagai peneliti, akademisi, maupun pemimpin profesional.',
        '["Ijazah dan transkrip nilai Sarjana (S1) dari program studi terakreditasi (IPK min. 3,00).","Sertifikat kemampuan bahasa Inggris (TOEFL ITP/setara min. 475) & Tes Potensi Akademik.","Surat rekomendasi akademik dari dua dosen atau pimpinan instansi terkait."]'::json,
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'doktor',
        'S3',
        'Jenjang Strata Tiga',
        'Program Doktor (S3)',
        'Program Doktor',
        'Akreditasi Unggul',
        '6 Semester',
        '6 Program Studi',
        'Riset orisinal tingkat lanjut dan publikasi bereputasi internasional di bawah bimbingan guru besar.',
        'Program Doktor berfokus pada pengembangan kebaruan keilmuan melalui penelitian disertasi mandiri selama 6 semester, dengan luaran publikasi pada jurnal ilmiah internasional bereputasi.',
        '["Ijazah dan transkrip nilai Magister (S2) sebidang atau serumpun (IPK min. 3,25).","Proposal rencana penelitian disertasi yang selaras dengan peta jalan riset promotor.","Sertifikat kemampuan bahasa Inggris (TOEFL ITP/IELTS setara min. 500) & TPA."]'::json,
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    )
ON CONFLICT ("slug") DO NOTHING;

INSERT INTO "news" ("title", "category", "excerpt", "content", "image", "image_alt", "published_at", "created_at", "updated_at")
VALUES
    (
        'Simposium Internasional Riset Iklim & Kebijakan Publik 2026',
        'Simposium',
        'Lebih dari 180 peneliti dan mahasiswa pascasarjana mempresentasikan hasil riset lintas negara di Auditorium Utama.',
        'Lebih dari 180 peneliti dan mahasiswa pascasarjana mempresentasikan hasil riset lintas negara di Auditorium Utama.',
        'images/berita-simposium.jpg',
        'Suasana Simposium Internasional Pascasarjana di auditorium kampus',
        '2026-12-20',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Perluasan Akses Jurnal Ilmiah & Ruang Riset Digital',
        'Akademik',
        'Mahasiswa S2 dan S3 kini dapat mengakses 14 basis data jurnal internasional langsung melalui portal perpustakaan terpadu.',
        'Mahasiswa S2 dan S3 kini dapat mengakses 14 basis data jurnal internasional langsung melalui portal perpustakaan terpadu.',
        'images/perpustakaan-riset.jpg',
        'Ruang Perpustakaan Riset Pascasarjana yang tenang dan terang',
        '2026-12-14',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    );

INSERT INTO "announcements" ("title", "content", "published_at", "created_at", "updated_at")
VALUES
    (
        'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I TA 2027/2028',
        'Pendaftaran program Magister dan Doktor dibuka mulai 4 Januari hingga 28 Februari 2027.',
        '2026-12-24',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Jadwal Pengisian KRS Semester Genap 2026/2027',
        'Mahasiswa aktif diharapkan berkonsultasi dengan pembimbing akademik sebelum 12 Januari 2027.',
        '2026-12-18',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    ),
    (
        'Batas Akhir Unggah Draft Disertasi & Tesis Wisuda Periode II',
        'Penyerahan berkas yudisium dilakukan melalui sekretariat program studi masing-masing.',
        '2026-12-10',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    );

COMMIT;
