<?php

use Illuminate\Support\Facades\Route;

// Data sementara (mockup statis) untuk fase frontend Portal Sekolah Pascasarjana.
// Seluruh data di bawah mengikuti referensi desain Google Stitch dan akan diganti
// dengan data database pada tahap backend berikutnya.

$seminarData = [
    [
        'title' => 'Seminar Nasional Ketahanan Pangan Berkelanjutan',
        'description' => 'Pembahasan strategi adaptasi iklim dan inovasi teknologi pertanian bersama guru besar Ilmu Lingkungan.',
        'program' => 'Magister & Doktor Ilmu Lingkungan',
        'date' => '15 Januari 2027',
        'short_date' => '15 Jan 2027',
        'time' => '09.00 – 11.30 WIB',
        'location' => 'Auditorium Lt. 3 Gedung Pascasarjana',
        'short_location' => 'Auditorium Lt. 3',
        'status' => 'dibuka',
        'status_label' => 'Pendaftaran Dibuka',
        'badge_variant' => 'success',
    ],
    [
        'title' => 'Kolokium Riset Kebijakan Energi Terbarukan',
        'description' => 'Pemaparan hasil penelitian mahasiswa Magister Teknik Sistem Energi mengenai transisi energi daerah.',
        'program' => 'Magister Teknik Sistem Energi',
        'date' => '22 Januari 2027',
        'short_date' => '22 Jan 2027',
        'time' => '13.30 – 15.30 WIB',
        'location' => 'Ruang Sidang Utama Lt. 2 & Daring',
        'short_location' => 'Ruang Sidang Lt. 2',
        'status' => 'umum',
        'status_label' => 'Terbuka untuk Umum',
        'badge_variant' => 'status',
    ],
    [
        'title' => 'Sidang Terbuka Promosi Doktor Ilmu Manajemen',
        'description' => 'Ujian terbuka disertasi bertopik transformasi tata kelola lembaga keuangan syariah di era digital.',
        'program' => 'Doktor Ilmu Manajemen',
        'date' => '29 Januari 2027',
        'short_date' => '29 Jan 2027',
        'time' => '10.00 – 12.00 WIB',
        'location' => 'Ruang Promosi Doktor Gedung B',
        'short_location' => 'Ruang Promosi Gd. B',
        'status' => 'terbatas',
        'status_label' => 'Kuota Terbatas',
        'badge_variant' => 'warning',
    ],
    [
        'title' => 'Lokakarya Penulisan Artikel Jurnal Internasional Q1',
        'description' => 'Pendampingan teknis metodologi dan struktur publikasi ilmiah bagi mahasiswa S2 dan S3.',
        'program' => 'Lintas Program Studi S2 & S3',
        'date' => '05 Februari 2027',
        'short_date' => '05 Feb 2027',
        'time' => '09.00 – 14.00 WIB',
        'location' => 'Lab Riset Digital Lt. 4',
        'short_location' => 'Lab Riset Lt. 4',
        'status' => 'dibuka',
        'status_label' => 'Pendaftaran Dibuka',
        'badge_variant' => 'success',
    ],
    [
        'title' => 'Simposium Internasional Riset Iklim & Kebijakan Publik',
        'description' => 'Forum tahunan diseminasi hasil riset kolaboratif lintas program studi pascasarjana.',
        'program' => 'Lintas Program Studi Pascasarjana',
        'date' => '20 Desember 2026',
        'short_date' => '20 Des 2026',
        'time' => '08.30 – 16.00 WIB',
        'location' => 'Auditorium Utama Pascasarjana',
        'short_location' => 'Auditorium Utama',
        'status' => 'selesai',
        'status_label' => 'Selesai',
        'badge_variant' => 'neutral',
    ],
];

Route::get('/', function () use ($seminarData) {
    $programSummaries = [
        [
            'label' => 'Magister (S2)',
            'title' => 'Program Magister',
            'meta' => '4 Semester • 12 Program Studi',
            'summary' => 'Pendalaman keilmuan terapan dan riset strategis untuk pengembangan karier profesional maupun akademik.',
            'cta' => 'Pelajari Program S2',
            'anchor' => 'magister',
            'accent_border' => 'border-t-light-primary',
        ],
        [
            'label' => 'Doktor (S3)',
            'title' => 'Program Doktor',
            'meta' => '6 Semester • 6 Program Studi',
            'summary' => 'Riset orisinal tingkat lanjut dan publikasi bereputasi internasional di bawah bimbingan guru besar.',
            'cta' => 'Pelajari Program S3',
            'anchor' => 'doktor',
            'accent_border' => 'border-t-gold-accent',
        ],
    ];

    $newsItems = [
        [
            'image' => 'berita-simposium.jpg',
            'image_alt' => 'Suasana Simposium Internasional Pascasarjana di auditorium kampus',
            'category' => 'Simposium',
            'date' => '20 Desember 2026',
            'title' => 'Simposium Internasional Riset Iklim & Kebijakan Publik 2026',
            'excerpt' => 'Lebih dari 180 peneliti dan mahasiswa pascasarjana mempresentasikan hasil riset lintas negara di Auditorium Utama.',
        ],
        [
            'image' => 'perpustakaan-riset.jpg',
            'image_alt' => 'Ruang Perpustakaan Riset Pascasarjana yang tenang dan terang',
            'category' => 'Akademik',
            'date' => '14 Desember 2026',
            'title' => 'Perluasan Akses Jurnal Ilmiah & Ruang Riset Digital',
            'excerpt' => 'Mahasiswa S2 dan S3 kini dapat mengakses 14 basis data jurnal internasional langsung melalui portal perpustakaan terpadu.',
        ],
    ];

    $announcements = [
        [
            'date' => '24 Des 2026',
            'title' => 'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I TA 2027/2028',
            'excerpt' => 'Pendaftaran program Magister dan Doktor dibuka mulai 4 Januari hingga 28 Februari 2027.',
        ],
        [
            'date' => '18 Des 2026',
            'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
            'excerpt' => 'Mahasiswa aktif diharapkan berkonsultasi dengan pembimbing akademik sebelum 12 Januari 2027.',
        ],
        [
            'date' => '10 Des 2026',
            'title' => 'Batas Akhir Unggah Draft Disertasi & Tesis Wisuda Periode II',
            'excerpt' => 'Penyerahan berkas yudisium dilakukan melalui sekretariat program studi masing-masing.',
        ],
    ];

    $studyProgramGroups = [
        [
            'cluster' => 'Rumpun Sains & Lingkungan',
            'title' => 'Ilmu Lingkungan & Sumber Daya',
            'programs' => [
                'Magister Ilmu Lingkungan (S2)',
                'Magister Pengelolaan Sumber Daya Alam (S2)',
                'Doktor Ilmu Lingkungan (S3)',
            ],
        ],
        [
            'cluster' => 'Rumpun Kebijakan & Sosial',
            'title' => 'Kebijakan Publik & Manajemen',
            'programs' => [
                'Magister Administrasi & Kebijakan Publik (S2)',
                'Magister Manajemen Strategis (S2)',
                'Doktor Ilmu Manajemen (S3)',
            ],
        ],
        [
            'cluster' => 'Rumpun Teknologi & Rekayasa',
            'title' => 'Teknologi Informasi & Sistem',
            'programs' => [
                'Magister Teknologi Informasi (S2)',
                'Magister Teknik Sistem Energi (S2)',
                'Doktor Ilmu Komputer & Sistem (S3)',
            ],
        ],
    ];

    $facilities = [
        [
            'icon' => 'menu_book',
            'title' => 'Perpustakaan Riset',
            'description' => 'Koleksi tesis, disertasi, dan ruang baca tenang berkapasitas 120 kursi.',
        ],
        [
            'icon' => 'biotech',
            'title' => 'Laboratorium Terpadu',
            'description' => 'Fasilitas uji analisis dan komputasi untuk riset mahasiswa S2 dan S3.',
        ],
        [
            'icon' => 'co_present',
            'title' => 'Auditorium & Ruang Seminar',
            'description' => 'Ruang seminar modern berkapasitas 250 peserta dengan sistem konferensi hibrida.',
        ],
        [
            'icon' => 'groups',
            'title' => 'Ruang Diskusi Kolaboratif',
            'description' => 'Area bimbingan akademik dan diskusi kelompok riset antarprogram studi.',
        ],
    ];

    return view('pages.home', [
        'programSummaries' => $programSummaries,
        'upcomingSeminars' => array_slice($seminarData, 0, 3),
        'newsItems' => $newsItems,
        'announcements' => $announcements,
        'studyProgramGroups' => $studyProgramGroups,
        'facilities' => $facilities,
    ]);
})->name('home');

Route::get('/jadwal-seminar', function () use ($seminarData) {
    $filters = [
        ['key' => 'all', 'label' => 'Semua Seminar', 'short_label' => 'Semua'],
        ['key' => 'dibuka', 'label' => 'Pendaftaran Dibuka', 'short_label' => 'Dibuka'],
        ['key' => 'umum', 'label' => 'Terbuka untuk Umum', 'short_label' => 'Umum'],
        ['key' => 'terbatas', 'label' => 'Kuota Terbatas', 'short_label' => 'Terbatas'],
        ['key' => 'selesai', 'label' => 'Selesai', 'short_label' => 'Selesai'],
    ];

    return view('pages.seminars', [
        'seminars' => $seminarData,
        'filters' => $filters,
    ]);
})->name('seminars');

Route::get('/program-s2-s3', function () {
    $programs = [
        [
            'id' => 'magister',
            'level_label' => 'Jenjang Strata Dua',
            'accreditation' => 'Akreditasi Unggul',
            'title' => 'Program Magister (S2)',
            'description' => 'Program Magister dirancang untuk memperdalam penguasaan teori dan metodologi riset terapan selama 4 semester (36–42 SKS), mempersiapkan lulusan sebagai peneliti, akademisi, maupun pemimpin profesional.',
            'requirements_title' => 'Persyaratan Utama Magister (S2)',
            'requirements' => [
                'Ijazah dan transkrip nilai Sarjana (S1) dari program studi terakreditasi (IPK min. 3,00).',
                'Sertifikat kemampuan bahasa Inggris (TOEFL ITP/setara min. 475) & Tes Potensi Akademik.',
                'Surat rekomendasi akademik dari dua dosen atau pimpinan instansi terkait.',
            ],
            'program_count' => '12 Program Studi',
            'accent_border' => 'border-t-light-primary',
        ],
        [
            'id' => 'doktor',
            'level_label' => 'Jenjang Strata Tiga',
            'accreditation' => 'Akreditasi Unggul',
            'title' => 'Program Doktor (S3)',
            'description' => 'Program Doktor berfokus pada pengembangan kebaruan keilmuan melalui penelitian disertasi mandiri selama 6 semester, dengan luaran publikasi pada jurnal ilmiah internasional bereputasi.',
            'requirements_title' => 'Persyaratan Utama Doktor (S3)',
            'requirements' => [
                'Ijazah dan transkrip nilai Magister (S2) sebidang atau serumpun (IPK min. 3,25).',
                'Proposal rencana penelitian disertasi yang selaras dengan peta jalan riset promotor.',
                'Sertifikat kemampuan bahasa Inggris (TOEFL ITP/IELTS setara min. 500) & TPA.',
            ],
            'program_count' => '6 Program Studi',
            'accent_border' => 'border-t-gold-accent',
        ],
    ];

    $admissionSteps = [
        [
            'step' => 'Tahap 1',
            'title' => 'Registrasi & Unggah Berkas',
            'description' => 'Calon mahasiswa melengkapi formulir daring dan mengunggah ijazah, transkrip, sertifikat TPA/TOEFL, serta proposal riset (khusus S3).',
        ],
        [
            'step' => 'Tahap 2',
            'title' => 'Verifikasi Administrasi',
            'description' => 'Tim sekretariat akademik memeriksa kelengkapan dan keabsahan seluruh dokumen persyaratan sesuai ketentuan program studi.',
        ],
        [
            'step' => 'Tahap 3',
            'title' => 'Wawancara Akademik',
            'description' => 'Uji substansi keilmuan dan kesiapan riset bersama tim penguji serta calon pembimbing atau promotor program studi.',
        ],
        [
            'step' => 'Tahap 4',
            'title' => 'Pengumuman & Registrasi Ulang',
            'description' => 'Hasil seleksi diumumkan secara resmi melalui portal dan peserta yang lolos melakukan registrasi ulang sesuai jadwal.',
        ],
    ];

    return view('pages.programs', [
        'programs' => $programs,
        'admissionSteps' => $admissionSteps,
    ]);
})->name('programs');
