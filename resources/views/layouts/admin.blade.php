<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Administrator') — Portal Sekolah Pascasarjana</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex" x-data="{ sidebarOpen: false }">
    {{-- Overlay Mobile --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-light-primary/60 lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Sidebar Navigasi --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-light-primary text-light-on-primary flex flex-col shrink-0 transition-transform duration-surface-enter ease-surface-enter border-r border-light-primary-container"
    >
        <div class="h-16 px-gutter-md flex items-center justify-between border-b border-light-primary-container">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm min-w-0">
                <div class="w-9 h-9 rounded-sm bg-light-secondary flex items-center justify-center text-light-on-secondary shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-sm text-light-on-primary truncate">Admin Portal</span>
                    <span class="font-body text-label-sm text-light-on-primary-container truncate">Pascasarjana</span>
                </div>
            </a>

            <button
                type="button"
                @click="sidebarOpen = false"
                aria-label="Tutup menu sidebar"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-sm text-light-on-primary-container hover:text-light-on-primary"
            >
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>

        <nav aria-label="Navigasi Administrator" class="flex-1 p-gutter-md flex flex-col gap-gutter-xs overflow-y-auto">
            <span class="px-3 pb-1 font-body text-label-sm text-light-secondary-container uppercase tracking-wider">Menu Utama</span>

            <a
                href="{{ route('admin.dashboard') }}"
                @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-light-primary-container text-light-on-primary border-l-4 border-gold-accent' : 'text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                <span>Dashboard</span>
            </a>

            <span class="px-3 pt-gutter-md pb-1 font-body text-label-sm text-light-secondary-container uppercase tracking-wider">Pengelolaan Konten</span>

            <a
                href="{{ route('admin.seminars.index') }}"
                @if (request()->routeIs('admin.seminars.*')) aria-current="page" @endif
                class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.seminars.*') ? 'bg-light-primary-container text-light-on-primary border-l-4 border-gold-accent' : 'text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event</span>
                <span>Jadwal Seminar</span>
            </a>

            <a
                href="{{ route('admin.programs.index') }}"
                @if (request()->routeIs('admin.programs.*')) aria-current="page" @endif
                class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.programs.*') ? 'bg-light-primary-container text-light-on-primary border-l-4 border-gold-accent' : 'text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu_book</span>
                <span>Program S2/S3</span>
            </a>

            <a
                href="{{ route('admin.news.index') }}"
                @if (request()->routeIs('admin.news.*')) aria-current="page" @endif
                class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.news.*') ? 'bg-light-primary-container text-light-on-primary border-l-4 border-gold-accent' : 'text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
                <span>Berita</span>
            </a>

            <a
                href="{{ route('admin.announcements.index') }}"
                @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif
                class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.announcements.*') ? 'bg-light-primary-container text-light-on-primary border-l-4 border-gold-accent' : 'text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                <span>Pengumuman</span>
            </a>

            <div class="mt-auto pt-gutter-md border-t border-light-primary-container flex flex-col gap-gutter-xs">
                <a
                    href="{{ route('home') }}"
                    class="min-h-[44px] flex items-center gap-gutter-sm px-3 rounded-sm font-body text-label-lg text-light-on-primary-container hover:bg-light-primary-container/60 hover:text-light-on-primary transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
            </div>
        </nav>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Header Dashboard --}}
        <header class="sticky top-0 z-20 h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-page-margin-mobile md:px-page-margin flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    aria-label="Buka menu sidebar"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-sm border border-light-outline-variant text-light-primary shrink-0"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                </button>
                <h1 class="font-headline text-title-md md:text-headline-sm text-light-primary truncate">@yield('page_title', 'Dashboard Administrator')</h1>
            </div>

            <div class="flex items-center gap-gutter-sm md:gap-gutter-md shrink-0">
                <div class="hidden sm:flex flex-col text-right leading-tight">
                    <span class="font-body text-title-sm text-light-primary">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ auth()->user()->email ?? '' }}</span>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-gutter-xs min-h-[40px] px-3 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-error-container hover:text-light-on-error-container hover:border-light-error-container font-body text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-page-margin-mobile md:p-page-margin max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>
