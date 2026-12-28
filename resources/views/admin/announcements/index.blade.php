@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page_title', 'Kelola Pengumuman')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        @if (session('success'))
            <div role="status" class="p-gutter-md rounded-sm bg-success-container text-on-success-container border border-success/20 font-body text-body-md flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined shrink-0" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Toolbar: Pencarian & Tombol Tambah --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm flex-1 max-w-lg">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari judul pengumuman..."
                        class="w-full min-h-[42px] pl-10 pr-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-md transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    <span>Cari</span>
                </button>

                @if ($search !== '')
                    <a
                        href="{{ route('admin.announcements.index') }}"
                        class="inline-flex items-center justify-center min-h-[42px] px-3 rounded-sm border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary font-body text-label-md transition-colors duration-state-change"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <a
                href="{{ route('admin.announcements.create') }}"
                class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-secondary text-light-on-secondary hover:bg-light-secondary-container hover:text-light-on-secondary-container font-body text-label-lg whitespace-nowrap transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Pengumuman</span>
            </a>
        </div>

        {{-- Tabel Data Pengumuman --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-primary text-light-on-primary border-b-2 border-gold-accent">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase">Judul &amp; Isi Pengumuman</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Tanggal Publikasi</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($announcements as $item)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-md py-4 align-top">
                                <p class="font-body text-title-sm text-light-primary">{{ $item->title }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5 line-clamp-2">{{ $item->content }}</p>
                            </td>
                            <td class="px-gutter-md py-4 align-top font-body text-body-md text-light-on-surface whitespace-nowrap tabular-nums">
                                {{ $item->published_at->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a
                                        href="{{ route('admin.announcements.edit', $item) }}"
                                        class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:border-light-primary font-body text-label-sm transition-colors duration-state-change"
                                        title="Edit pengumuman"
                                    >
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.announcements.destroy', $item) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-error hover:bg-light-error-container hover:text-light-on-error-container hover:border-light-error-container font-body text-label-sm transition-colors duration-state-change"
                                            title="Hapus pengumuman"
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
                            <td colspan="3" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                Tidak ada data pengumuman yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($announcements->hasPages())
            <div class="pt-gutter-xs">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
@endsection
