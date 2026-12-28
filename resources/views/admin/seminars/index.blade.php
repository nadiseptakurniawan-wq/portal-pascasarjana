@extends('layouts.admin')

@section('title', 'Kelola Jadwal Seminar')
@section('page_title', 'Kelola Jadwal Seminar')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        {{-- Notifikasi Keberhasilan --}}
        @if (session('success'))
            <div role="status" class="p-gutter-md rounded-sm bg-success-container text-on-success-container border border-success/20 font-body text-body-md flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined shrink-0" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Toolbar: Pencarian, Filter Status, & Tombol Tambah --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.seminars.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm flex-1">
                <div class="relative flex-1 min-w-[200px]">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari judul seminar..."
                        class="w-full min-h-[42px] pl-10 pr-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                    >
                </div>

                <select
                    name="status"
                    aria-label="Filter status seminar"
                    class="min-h-[42px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                >
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-md transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
                    <span>Terapkan</span>
                </button>

                @if ($search !== '' || $selectedStatus !== '')
                    <a
                        href="{{ route('admin.seminars.index') }}"
                        class="inline-flex items-center justify-center min-h-[42px] px-3 rounded-sm border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary font-body text-label-md transition-colors duration-state-change"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <a
                href="{{ route('admin.seminars.create') }}"
                class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-secondary text-light-on-secondary hover:bg-light-secondary-container hover:text-light-on-secondary-container font-body text-label-lg whitespace-nowrap transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Seminar</span>
            </a>
        </div>

        {{-- Tabel Data Seminar --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-primary text-light-on-primary border-b-2 border-gold-accent">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase">Judul &amp; Program</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Tanggal</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Waktu</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase">Lokasi</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Status</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($seminars as $seminar)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-md py-4 align-top">
                                <p class="font-body text-title-sm text-light-primary">{{ $seminar->title }}</p>
                                <p class="font-body text-body-sm text-light-secondary mt-0.5">{{ $seminar->program_name }}</p>
                            </td>
                            <td class="px-gutter-md py-4 align-top font-body text-body-md text-light-on-surface whitespace-nowrap tabular-nums">
                                {{ $seminar->seminar_date->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-gutter-md py-4 align-top font-mono text-mono-sm text-light-on-surface-variant whitespace-nowrap tabular-nums">
                                {{ $seminar->time_range }}
                            </td>
                            <td class="px-gutter-md py-4 align-top font-body text-body-md text-light-on-surface">
                                {{ $seminar->location }}
                            </td>
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                <x-badge :variant="$seminar->badge_variant">
                                    {{ $seminar->status_label }}
                                </x-badge>
                            </td>
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a
                                        href="{{ route('admin.seminars.edit', $seminar) }}"
                                        class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:border-light-primary font-body text-label-sm transition-colors duration-state-change"
                                        title="Edit seminar"
                                    >
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.seminars.destroy', $seminar) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus seminar ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-error hover:bg-light-error-container hover:text-light-on-error-container hover:border-light-error-container font-body text-label-sm transition-colors duration-state-change"
                                            title="Hapus seminar"
                                        >
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                Tidak ada data seminar yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($seminars->hasPages())
            <div class="pt-gutter-xs">
                {{ $seminars->links() }}
            </div>
        @endif
    </div>
@endsection
