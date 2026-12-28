@extends('layouts.app')

@section('title', 'Beranda — Portal Sekolah Pascasarjana')
@section('meta_description', 'Portal informasi resmi Sekolah Pascasarjana untuk program Magister (S2), Doktor (S3), jadwal seminar ilmiah, sambutan pimpinan, berita, pengumuman, dan fasilitas riset.')

@section('content')
    {{-- 1. Hero Section --}}
    <section class="bg-light-primary-container text-light-on-primary py-section-mobile md:py-section">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <x-badge variant="status" icon="verified" class="self-start uppercase py-1.5 text-label-md whitespace-normal sm:whitespace-nowrap">
                    Terakreditasi Unggul &bull; Riset &amp; Inovasi
                </x-badge>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    Pusat Keunggulan Pendidikan Magister dan Doktor
                </h1>

                <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose text-pretty leading-relaxed">
                    Sekolah Pascasarjana menyediakan informasi akademik terpadu, jadwal seminar ilmiah terbuka, serta panduan lengkap program Magister (S2) dan Doktor (S3) bagi calon mahasiswa, mahasiswa aktif, dan masyarakat umum.
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm md:gap-gutter-md pt-gutter-xs md:pt-gutter-sm">
                    <x-button
                        variant="accent"
                        :href="route('seminars')"
                        icon="event"
                        class="hover:bg-light-secondary-container hover:text-light-on-secondary-container"
                    >
                        Lihat Jadwal Seminar
                    </x-button>

                    <x-button variant="outline-light" :href="route('programs')">
                        Informasi Program S2/S3
                    </x-button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-md overflow-hidden border-2 border-gold-accent shadow-sm">
                    <img
                        src="{{ asset('images/hero-gedung.jpg') }}"
                        alt="Gedung Sekolah Pascasarjana dengan arsitektur modern dan halaman kampus yang asri"
                        class="w-full h-56 sm:h-72 lg:h-80 object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Modul Khusus: Ringkasan Program S2/S3 & Jadwal Seminar Terdekat --}}
    <section class="py-section-mobile md:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
            {{-- Ringkasan Program S2 & S3 --}}
            <div class="lg:col-span-6 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm md:gap-gutter-md">
                    <div class="border-l-4 border-gold-accent pl-gutter-md">
                        <span class="font-body text-label-md text-light-secondary uppercase">Modul Khusus Akademik</span>
                        <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Program S2 &amp; S3</h2>
                    </div>

                    <a
                        href="{{ route('programs') }}"
                        class="inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest font-body text-label-lg text-light-primary hover:border-light-primary hover:text-light-secondary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                    >
                        <span>Selengkapnya</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md flex-1 items-stretch">
                    @foreach ($programSummaries as $program)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 {{ $program['accent_border'] }} rounded-md p-gutter-md md:p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-body text-label-md text-light-secondary uppercase">{{ $program['label'] }}</span>
                                    <h3 class="font-headline text-headline-sm text-light-primary">{{ $program['title'] }}</h3>
                                    <p class="font-body text-title-sm text-light-primary">{{ $program['meta'] }}</p>
                                </div>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">
                                    {{ $program['summary'] }}
                                </p>
                            </div>
                            <div class="pt-gutter-sm border-t border-light-outline-variant">
                                <a
                                    href="{{ route('programs') }}#{{ $program['anchor'] }}"
                                    class="inline-flex items-center justify-between w-full min-h-[44px] font-body text-label-lg text-light-primary hover:text-light-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm"
                                >
                                    <span>{{ $program['cta'] }}</span>
                                    <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Jadwal Seminar Terdekat --}}
            <div class="lg:col-span-6 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm md:gap-gutter-md">
                    <div class="border-l-4 border-gold-accent pl-gutter-md">
                        <span class="font-body text-label-md text-light-secondary uppercase">Modul Khusus Agenda</span>
                        <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Jadwal Seminar Terdekat</h2>
                    </div>

                    <a
                        href="{{ route('seminars') }}"
                        class="inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest font-body text-label-lg text-light-primary hover:border-light-primary hover:text-light-secondary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                    >
                        <span>Semua Jadwal</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-primary rounded-md shadow-sm divide-y divide-light-outline-variant flex-1 flex flex-col justify-between">
                    @foreach ($upcomingSeminars as $seminar)
                        <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex flex-wrap items-start justify-between gap-gutter-sm">
                                <h3 class="font-headline text-title-md md:text-title-lg text-light-primary flex-1 min-w-0">{{ $seminar['title'] }}</h3>
                                <x-badge :variant="$seminar['badge_variant']" class="shrink-0">
                                    {{ $seminar['status_label'] }}
                                </x-badge>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs sm:gap-gutter-sm pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
                                <div class="flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">calendar_today</span>
                                    <span>{{ $seminar['short_date'] }}</span>
                                </div>
                                <div class="flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">schedule</span>
                                    <span class="tabular-nums">{{ $seminar['time'] }}</span>
                                </div>
                                <div class="flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">location_on</span>
                                    <span>{{ $seminar['short_location'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Sambutan Pimpinan --}}
    <section class="py-section-mobile md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="bg-light-surface-container-lowest p-gutter-sm border border-light-outline-variant rounded-md shadow-sm">
                    <img
                        src="{{ asset('images/sambutan-direktur.jpg') }}"
                        alt="Prof. Dr. Ir. Hendrawan Kusuma, M.Sc., Direktur Sekolah Pascasarjana"
                        class="w-full h-72 md:h-80 object-cover object-top rounded-sm"
                    >
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md min-w-0">
                <div class="border-l-4 border-gold-accent pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary uppercase">Sambutan Pimpinan</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary text-balance">
                        Membangun Tradisi Riset Lintas Disiplin yang Berdampak
                    </h2>
                </div>

                <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">
                    &ldquo;Selamat datang di portal resmi Sekolah Pascasarjana. Kami berkomitmen mendampingi setiap mahasiswa Magister dan Doktor untuk menghasilkan karya ilmiah bermutu tinggi yang menjawab tantangan pembangunan nasional dan global melalui kolaborasi riset yang terbuka.&rdquo;
                </p>

                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                    <p class="font-body text-title-md text-light-primary">Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.</p>
                    <p class="font-body text-body-md text-light-on-surface-variant">Direktur Sekolah Pascasarjana</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Visi & Misi --}}
    <section class="py-section-mobile md:py-section bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="border-l-4 border-light-secondary-container pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary-container uppercase">Arah Pengembangan</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-on-primary">Visi &amp; Misi</h2>
                </div>

                <div class="p-gutter-md md:p-gutter-lg rounded-md bg-light-primary-container border border-gold-accent">
                    <h3 class="font-body text-title-md text-light-secondary-container mb-gutter-sm">Visi Sekolah Pascasarjana</h3>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-primary text-pretty leading-relaxed">
                        Menjadi pusat pendidikan pascasarjana terkemuka di tingkat nasional dan regional dalam pengembangan ilmu pengetahuan, teknologi, dan kebijakan berbasis riset interdisipliner pada tahun 2035.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md justify-center">
                <h3 class="font-body text-title-md text-light-secondary-container">Misi Utama</h3>
                <ul class="grid grid-cols-1 gap-gutter-sm md:gap-gutter-md">
                    <li class="flex items-start gap-gutter-sm md:gap-gutter-md p-gutter-md rounded-sm bg-light-primary-container">
                        <span class="material-symbols-outlined text-light-secondary-container text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container leading-relaxed">
                            Menyelenggarakan pendidikan program Magister (S2) dan Doktor (S3) yang adaptif terhadap perkembangan keilmuan global.
                        </p>
                    </li>
                    <li class="flex items-start gap-gutter-sm md:gap-gutter-md p-gutter-md rounded-sm bg-light-primary-container">
                        <span class="material-symbols-outlined text-light-secondary-container text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container leading-relaxed">
                            Mengembangkan budaya riset kolaboratif, publikasi ilmiah bereputasi, serta seminar akademik yang terbuka bagi masyarakat luas.
                        </p>
                    </li>
                    <li class="flex items-start gap-gutter-sm md:gap-gutter-md p-gutter-md rounded-sm bg-light-primary-container">
                        <span class="material-symbols-outlined text-light-secondary-container text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container leading-relaxed">
                            Menghadirkan tata kelola layanan akademik yang transparan, profesional, dan berorientasi pada keberhasilan studi mahasiswa.
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- 5. Berita Terbaru & Pengumuman --}}
    <section class="py-section-mobile md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            {{-- Berita Terbaru --}}
            <div class="lg:col-span-8 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <div class="border-l-4 border-gold-accent pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary uppercase">Kabar Kampus</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Berita Terbaru</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md md:gap-gutter-lg items-stretch">
                    @foreach ($newsItems as $news)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
                            @if (! empty($news['image_url']))
                                <img
                                    src="{{ $news['image_url'] }}"
                                    alt="{{ $news['image_alt'] }}"
                                    class="w-full h-44 object-cover"
                                >
                            @endif
                            <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-body text-label-md text-light-secondary uppercase">{{ $news['category'] }} &bull; {{ $news['date'] }}</span>
                                    <h3 class="font-headline text-headline-sm text-light-primary text-balance">{{ $news['title'] }}</h3>
                                </div>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">
                                    {{ $news['excerpt'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Pengumuman --}}
            <aside class="lg:col-span-4 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <div class="border-l-4 border-gold-accent pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary uppercase">Informasi Resmi</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Pengumuman</h2>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm divide-y divide-light-outline-variant">
                    @foreach ($announcements as $item)
                        <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs">
                            <span class="font-mono text-mono-sm text-light-secondary tabular-nums">{{ $item['date'] }}</span>
                            <h3 class="font-body text-title-md text-light-primary">{{ $item['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">{{ $item['excerpt'] }}</p>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    {{-- 6. Daftar Program Studi --}}
    <section id="program-studi" class="scroll-mt-24 py-section-mobile md:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-md md:gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-sm md:gap-gutter-md">
                <div class="border-l-4 border-gold-accent pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary uppercase">Bidang Keilmuan</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Daftar Program Studi</h2>
                </div>

                <a
                    href="{{ route('programs') }}"
                    class="inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest font-body text-label-lg text-light-primary hover:border-light-primary hover:text-light-secondary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                >
                    <span>Lihat Detail Persyaratan</span>
                    <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
                @foreach ($studyProgramGroups as $group)
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                        <span class="font-body text-label-md text-light-secondary uppercase">{{ $group['cluster'] }}</span>
                        <h3 class="font-headline text-headline-sm text-light-primary">{{ $group['title'] }}</h3>
                        <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant leading-relaxed">
                            @foreach ($group['programs'] as $programName)
                                <li>&bull; {{ $programName }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Informasi Fasilitas Penunjang Riset --}}
    <section id="fasilitas" class="scroll-mt-24 py-section-mobile md:py-section bg-light-surface border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md md:gap-gutter-lg min-w-0">
                <div class="border-l-4 border-gold-accent pl-gutter-md">
                    <span class="font-body text-label-md text-light-secondary uppercase">Sarana Akademik</span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Informasi Fasilitas Penunjang Riset</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="p-gutter-md md:p-gutter-lg bg-light-surface-container-low rounded-md border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="material-symbols-outlined text-light-primary text-headline-sm" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <h3 class="font-body text-title-md text-light-primary">{{ $facility['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">{{ $facility['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm">
                    <img
                        src="{{ asset('images/perpustakaan-riset.jpg') }}"
                        alt="Interior Perpustakaan Riset Sekolah Pascasarjana"
                        class="w-full h-64 sm:h-80 lg:h-96 object-cover"
                    >
                </div>
            </div>
        </div>
    </section>
@endsection
