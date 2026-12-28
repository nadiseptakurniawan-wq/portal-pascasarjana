@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        {{-- Sambutan Singkat --}}
        <section class="bg-light-primary-container text-light-on-primary rounded-md p-gutter-lg border-b-4 border-gold-accent shadow-sm">
            <span class="font-body text-label-md text-light-secondary-container uppercase">Panel Pengelolaan</span>
            <h2 class="font-headline text-headline-sm md:text-headline-md text-light-on-primary mt-1">
                Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}
            </h2>
            <p class="font-body text-body-md text-light-on-primary-container mt-1 max-w-prose">
                Berikut ringkasan data portal Sekolah Pascasarjana yang tersimpan langsung di database MySQL.
            </p>
        </section>

        {{-- Ringkasan Jumlah Data --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-primary rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <span class="font-body text-label-md text-light-on-surface-variant uppercase">Total Seminar</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">event</span>
                </div>
                <p class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stats['seminars'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Agenda seminar terdaftar</p>
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-gold-accent rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <span class="font-body text-label-md text-light-on-surface-variant uppercase">Total Program</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">menu_book</span>
                </div>
                <p class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stats['programs'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Jenjang S2 &amp; S3 aktif</p>
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-primary rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <span class="font-body text-label-md text-light-on-surface-variant uppercase">Total Berita</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">newspaper</span>
                </div>
                <p class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stats['news'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Publikasi berita kampus</p>
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-gold-accent rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <span class="font-body text-label-md text-light-on-surface-variant uppercase">Total Pengumuman</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">campaign</span>
                </div>
                <p class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stats['announcements'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Pengumuman resmi aktif</p>
            </div>
        </section>

        {{-- Navigasi Modul Pengelolaan Konten --}}
        <section class="flex flex-col gap-gutter-md">
            <div class="border-l-4 border-gold-accent pl-gutter-md">
                <span class="font-body text-label-md text-light-secondary uppercase">Modul Konten</span>
                <h2 class="font-headline text-headline-sm text-light-primary">Pengelolaan Informasi Portal</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <a
                    href="{{ route('admin.seminars.index') }}"
                    class="group bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-lg shadow-sm flex items-start gap-gutter-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                >
                    <div class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">event</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs flex-1">
                        <h3 class="font-body text-title-md text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">Jadwal Seminar</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kelola agenda seminar, tanggal, waktu, lokasi, program studi terkait, dan status.</p>
                        <span class="self-start mt-1 inline-flex items-center gap-1 font-body text-label-sm text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                            <span>Kelola Seminar</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </a>

                <a
                    href="{{ route('admin.programs.index') }}"
                    class="group bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-lg shadow-sm flex items-start gap-gutter-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                >
                    <div class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs flex-1">
                        <h3 class="font-body text-title-md text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">Program S2 &amp; S3</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kelola informasi jenjang Magister dan Doktor beserta akreditasi dan persyaratan.</p>
                        <span class="self-start mt-1 inline-flex items-center gap-1 font-body text-label-sm text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                            <span>Kelola Program</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </a>

                <a
                    href="{{ route('admin.news.index') }}"
                    class="group bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-lg shadow-sm flex items-start gap-gutter-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                >
                    <div class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs flex-1">
                        <h3 class="font-body text-title-md text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">Berita</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kelola berita terbaru, kategori, ringkasan, gambar, dan tanggal publikasi.</p>
                        <span class="self-start mt-1 inline-flex items-center gap-1 font-body text-label-sm text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                            <span>Kelola Berita</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </a>

                <a
                    href="{{ route('admin.announcements.index') }}"
                    class="group bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-lg shadow-sm flex items-start gap-gutter-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                >
                    <div class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs flex-1">
                        <h3 class="font-body text-title-md text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">Pengumuman</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kelola informasi dan pengumuman resmi Sekolah Pascasarjana.</p>
                        <span class="self-start mt-1 inline-flex items-center gap-1 font-body text-label-sm text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                            <span>Kelola Pengumuman</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </a>
            </div>
        </section>
    </div>
@endsection
