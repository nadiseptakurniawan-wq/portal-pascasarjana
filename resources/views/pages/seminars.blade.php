@extends('layouts.app')

@section('title', 'Jadwal Seminar — Portal Sekolah Pascasarjana')
@section('meta_description', 'Daftar lengkap jadwal seminar ilmiah, kolokium riset, dan sidang terbuka promosi doktor Sekolah Pascasarjana.')

@section('content')
    {{-- Page Header Banner --}}
    <section class="bg-light-primary-container text-light-on-primary py-gutter-lg md:py-gutter-xl border-b border-gold-accent">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xs md:gap-gutter-sm">
            <span class="font-body text-label-md text-light-secondary-container uppercase">Modul Khusus Agenda Akademik</span>
            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary">Jadwal Seminar Sekolah Pascasarjana</h1>
            <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose leading-relaxed">
                Daftar lengkap seminar ilmiah, kolokium riset, dan sidang terbuka promosi doktor yang dapat diikuti oleh mahasiswa pascasarjana maupun masyarakat umum.
            </p>
        </div>
    </section>

    {{-- Daftar Seminar (Filter Alpine.js + Tabel Desktop & Kartu Mobile) --}}
    <section
        x-data="{
            activeFilter: 'all',
            statuses: {{ Js::from(array_column($seminars, 'status')) }},
            get visibleCount() {
                if (this.activeFilter === 'all') {
                    return this.statuses.length;
                }
                return this.statuses.filter((status) => status === this.activeFilter).length;
            }
        }"
        class="py-section-mobile md:py-section bg-light-surface"
    >
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-lg">
            {{-- Bar Filter Status --}}
            <div class="flex flex-col md:flex-row md:flex-wrap md:items-center md:justify-between gap-gutter-sm md:gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Status Seminar">
                    @foreach ($filters as $filter)
                        <button
                            type="button"
                            @click="activeFilter = '{{ $filter['key'] }}'"
                            :aria-pressed="(activeFilter === '{{ $filter['key'] }}').toString()"
                            :class="activeFilter === '{{ $filter['key'] }}'
                                ? 'bg-light-primary text-light-on-primary border-light-primary'
                                : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:border-light-primary'"
                            class="min-h-[44px] px-gutter-md py-2 rounded-sm border font-body text-label-md md:text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                        >
                            <span class="sm:hidden">{{ $filter['short_label'] }}</span>
                            <span class="hidden sm:inline">{{ $filter['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <p class="font-body text-body-md text-light-on-surface-variant tabular-nums" aria-live="polite">
                    Menampilkan <span x-text="visibleCount">{{ count($seminars) }}</span> agenda seminar
                </p>
            </div>

            {{-- Tampilan Desktop: Tabel 5 Kolom (dengan info program studi terkait) --}}
            <div class="hidden md:block w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-primary text-light-on-primary border-b-2 border-gold-accent">
                        <tr>
                            <th scope="col" class="px-gutter-md py-4">
                                <span class="font-body text-label-md uppercase">Nama Seminar &amp; Deskripsi</span>
                            </th>
                            <th scope="col" class="px-gutter-md py-4 whitespace-nowrap">
                                <span class="font-body text-label-md uppercase">Tanggal</span>
                            </th>
                            <th scope="col" class="px-gutter-md py-4 whitespace-nowrap">
                                <span class="font-body text-label-md uppercase">Waktu</span>
                            </th>
                            <th scope="col" class="px-gutter-md py-4">
                                <span class="font-body text-label-md uppercase">Lokasi</span>
                            </th>
                            <th scope="col" class="px-gutter-md py-4 whitespace-nowrap">
                                <span class="font-body text-label-md uppercase">Status</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($seminars as $seminar)
                            <tr
                                x-show="activeFilter === 'all' || activeFilter === '{{ $seminar['status'] }}'"
                                class="hover:bg-light-surface-container-low transition-colors duration-state-change"
                            >
                                <td class="px-gutter-md py-5 align-top">
                                    <p class="font-headline text-title-md text-light-primary">{{ $seminar['title'] }}</p>
                                    <p class="font-body text-body-md text-light-on-surface-variant mt-1.5 leading-relaxed">{{ $seminar['description'] }}</p>
                                    <div class="inline-flex items-center gap-gutter-xs mt-2 font-body text-body-sm text-light-secondary">
                                        <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">school</span>
                                        <span>{{ $seminar['program'] }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-5 align-top tabular-nums whitespace-nowrap">
                                    <div class="flex items-center gap-gutter-xs font-body text-body-md text-light-on-surface">
                                        <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">calendar_today</span>
                                        <span>{{ $seminar['date'] }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-5 align-top tabular-nums whitespace-nowrap">
                                    <div class="flex items-center gap-gutter-xs font-mono text-mono-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">schedule</span>
                                        <span>{{ $seminar['time'] }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-5 align-top">
                                    <div class="flex items-start gap-gutter-xs font-body text-body-md text-light-on-surface">
                                        <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                                        <span>{{ $seminar['location'] }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-5 align-top whitespace-nowrap">
                                    <x-badge :variant="$seminar['badge_variant']">
                                        {{ $seminar['status_label'] }}
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Mobile: Daftar Kartu (5 agenda konsisten dengan desktop) --}}
            <div class="md:hidden flex flex-col gap-gutter-md">
                @foreach ($seminars as $seminar)
                    <article
                        x-show="activeFilter === 'all' || activeFilter === '{{ $seminar['status'] }}'"
                        class="w-full bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-primary rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md"
                    >
                        <div class="flex flex-col gap-gutter-xs">
                            <x-badge :variant="$seminar['badge_variant']" class="self-start">
                                {{ $seminar['status_label'] }}
                            </x-badge>
                            <h2 class="font-headline text-headline-sm text-light-primary">{{ $seminar['title'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">{{ $seminar['description'] }}</p>
                        </div>

                        <div class="p-gutter-sm rounded-sm bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface">
                            <div class="flex items-center gap-gutter-xs text-light-secondary">
                                <span class="material-symbols-outlined text-title-sm shrink-0" aria-hidden="true">school</span>
                                <span>{{ $seminar['program'] }}</span>
                            </div>
                            <div class="flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">calendar_today</span>
                                <span>{{ $seminar['date'] }}</span>
                            </div>
                            <div class="flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0" aria-hidden="true">schedule</span>
                                <span class="font-mono text-mono-sm tabular-nums">{{ $seminar['time'] }}</span>
                            </div>
                            <div class="flex items-start gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-sm text-light-secondary shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                                <span>{{ $seminar['location'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
