@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        @if (session('success'))
            <div role="status" class="p-gutter-md rounded-sm bg-success-container text-on-success-container border border-success/20 font-body text-body-md flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined shrink-0" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Toolbar: Pencarian, Filter Kategori, & Tombol Tambah --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm flex-1">
                <div class="relative flex-1 min-w-[200px]">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari judul berita..."
                        class="w-full min-h-[42px] pl-10 pr-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                    >
                </div>

                <select
                    name="category"
                    aria-label="Filter kategori berita"
                    class="min-h-[42px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-md transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
                    <span>Terapkan</span>
                </button>

                @if ($search !== '' || $selectedCategory !== '')
                    <a
                        href="{{ route('admin.news.index') }}"
                        class="inline-flex items-center justify-center min-h-[42px] px-3 rounded-sm border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary font-body text-label-md transition-colors duration-state-change"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <a
                href="{{ route('admin.news.create') }}"
                class="inline-flex items-center justify-center gap-gutter-xs min-h-[42px] px-gutter-md rounded-sm bg-light-secondary text-light-on-secondary hover:bg-light-secondary-container hover:text-light-on-secondary-container font-body text-label-lg whitespace-nowrap transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Berita</span>
            </a>
        </div>

        {{-- Tabel Data Berita --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-primary text-light-on-primary border-b-2 border-gold-accent">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Gambar</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase">Judul &amp; Ringkasan</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase whitespace-nowrap">Tanggal Publikasi</th>
                        <th scope="col" class="px-gutter-md py-3 font-body text-label-md uppercase text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($newsItems as $item)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                @if ($item->image_url)
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->image_alt ?: $item->title }}"
                                        class="w-20 h-14 object-cover rounded-sm border border-light-outline-variant"
                                    >
                                @else
                                    <div class="w-20 h-14 rounded-sm bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">image</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-gutter-md py-4 align-top">
                                <p class="font-body text-title-sm text-light-primary">{{ $item->title }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5 line-clamp-2">{{ $item->excerpt }}</p>
                            </td>
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                <x-badge variant="status">{{ $item->category }}</x-badge>
                            </td>
                            <td class="px-gutter-md py-4 align-top font-body text-body-md text-light-on-surface whitespace-nowrap tabular-nums">
                                {{ $item->published_at->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-gutter-md py-4 align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a
                                        href="{{ route('admin.news.edit', $item) }}"
                                        class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:border-light-primary font-body text-label-sm transition-colors duration-state-change"
                                        title="Edit berita"
                                    >
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.news.destroy', $item) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 min-h-[36px] px-2.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-error hover:bg-light-error-container hover:text-light-on-error-container hover:border-light-error-container font-body text-label-sm transition-colors duration-state-change"
                                            title="Hapus berita"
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
                            <td colspan="5" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                Tidak ada data berita yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($newsItems->hasPages())
            <div class="pt-gutter-xs">
                {{ $newsItems->links() }}
            </div>
        @endif
    </div>
@endsection
