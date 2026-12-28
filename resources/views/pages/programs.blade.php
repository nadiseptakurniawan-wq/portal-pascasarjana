@extends('layouts.app')

@section('title', 'Program S2 & S3 — Portal Sekolah Pascasarjana')
@section('meta_description', 'Informasi lengkap program pendidikan Magister (S2) dan Doktor (S3), persyaratan akademik, serta empat tahapan pendaftaran di Sekolah Pascasarjana.')

@section('content')
    {{-- Page Header Banner --}}
    <section class="bg-light-primary-container text-light-on-primary py-gutter-lg md:py-gutter-xl border-b border-gold-accent">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xs md:gap-gutter-sm">
            <span class="font-body text-label-md text-light-secondary-container uppercase">Modul Khusus Pendidikan Lanjut</span>
            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary">Informasi Program Magister (S2) &amp; Doktor (S3)</h1>
            <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose leading-relaxed">
                Panduan lengkap jenjang pendidikan pascasarjana, persyaratan akademik, serta gambaran tahapan proses pendaftaran bagi calon mahasiswa baru.
            </p>
        </div>
    </section>

    {{-- Kartu Detail Program S2 & S3 --}}
    <section class="py-section-mobile md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            @foreach ($programs as $program)
                <article
                    id="{{ $program['id'] }}"
                    class="scroll-mt-24 lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant border-t-4 {{ $program['accent_border'] }} rounded-md p-gutter-md md:p-gutter-xl shadow-sm flex flex-col justify-between gap-gutter-lg"
                >
                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                            <span class="font-body text-label-md text-light-secondary uppercase">{{ $program['level_label'] }}</span>
                            <x-badge variant="status">{{ $program['accreditation'] }}</x-badge>
                        </div>

                        <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">{{ $program['title'] }}</h2>

                        <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">
                            {{ $program['description'] }}
                        </p>

                        <div class="p-gutter-md rounded-sm bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                            <h3 class="font-body text-title-md text-light-primary">{{ $program['requirements_title'] }}</h3>
                            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant leading-relaxed">
                                @foreach ($program['requirements'] as $req)
                                    <li>&bull; {{ $req }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                        <x-button
                            variant="primary"
                            href="#proses-pendaftaran"
                            icon="arrow_forward"
                            iconPosition="right"
                            class="w-full sm:w-auto"
                        >
                            Lihat Informasi Lebih Lanjut
                        </x-button>

                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $program['program_count'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Gambaran Proses Pendaftaran (4 Tahapan Konsisten di Desktop & Mobile) --}}
    <section id="proses-pendaftaran" class="scroll-mt-24 py-section-mobile md:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-md md:gap-gutter-lg">
            <div class="border-l-4 border-gold-accent pl-gutter-md">
                <span class="font-body text-label-md text-light-secondary uppercase">Alur Penerimaan Mahasiswa Baru</span>
                <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Gambaran Proses Pendaftaran S2 &amp; S3</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md md:gap-gutter-lg items-stretch">
                @foreach ($admissionSteps as $step)
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                        <span class="font-mono text-mono-sm text-light-secondary">{{ $step['step'] }}</span>
                        <h3 class="font-body text-title-md text-light-primary">{{ $step['title'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
