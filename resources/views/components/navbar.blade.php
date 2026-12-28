@php
    $navItems = [
        [
            'label' => 'Beranda',
            'href' => url('/'),
            'active' => request()->is('/'),
        ],
        [
            'label' => 'Jadwal Seminar',
            'href' => url('/jadwal-seminar'),
            'active' => request()->is('jadwal-seminar*'),
        ],
        [
            'label' => 'Program S2/S3',
            'href' => url('/program-s2-s3'),
            'active' => request()->is('program-s2-s3*'),
        ],
        [
            'label' => 'Program Studi',
            'href' => url('/#program-studi'),
            'active' => false,
        ],
        [
            'label' => 'Fasilitas',
            'href' => url('/#fasilitas'),
            'active' => false,
        ],
    ];
@endphp

<header
    x-data="{ mobileOpen: false }"
    @click.outside="mobileOpen = false"
    @keydown.escape.window="mobileOpen = false"
    class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-light-primary-container"
>
    <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin h-16 md:h-auto md:min-h-20 md:py-3 flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
        {{-- Logo dan Identitas Institusi --}}
        <a href="{{ url('/') }}" class="flex items-center gap-gutter-sm md:gap-gutter-md min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm">
            <div class="w-9 h-9 md:w-10 md:h-10 rounded-sm bg-light-secondary flex items-center justify-center text-light-on-secondary shrink-0">
                <span class="material-symbols-outlined text-title-lg md:text-headline-sm" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-sm md:text-title-md text-light-on-primary truncate">Sekolah Pascasarjana</span>
                <span class="font-body text-label-sm text-light-on-primary-container truncate md:hidden">Program S2 &amp; S3</span>
                <span class="hidden md:block font-body text-label-sm text-light-on-primary-container truncate">Portal Resmi Program Magister &amp; Doktor</span>
            </div>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden md:flex flex-wrap items-center gap-gutter-md lg:gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="inline-flex items-center min-h-[44px] px-1 font-body text-label-lg border-b-2 transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent {{ $item['active'] ? 'text-light-on-primary border-gold-accent' : 'text-light-on-primary-container hover:text-light-on-primary border-transparent hover:border-light-secondary-container' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Tombol Menu Mobile --}}
        <button
            type="button"
            @click="mobileOpen = !mobileOpen"
            :aria-expanded="mobileOpen.toString()"
            aria-controls="mobile-nav"
            aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-sm border border-light-primary-container bg-light-primary-container text-light-on-primary shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent transition-colors duration-state-change ease-state-change"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    {{-- Navigasi Mobile (Alpine.js) --}}
    <nav
        id="mobile-nav"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-exit duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Navigasi Mobile"
        class="md:hidden bg-light-primary-container border-t border-gold-accent px-page-margin-mobile py-gutter-md flex flex-col gap-gutter-xs"
    >
        @foreach ($navItems as $item)
            <a
                href="{{ $item['href'] }}"
                @click="mobileOpen = false"
                @if ($item['active']) aria-current="page" @endif
                class="min-h-[44px] flex items-center px-3 font-body text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent {{ $item['active'] ? 'border-l-4 border-gold-accent bg-light-primary/40 rounded-r-sm text-light-secondary-container' : 'rounded-sm text-light-on-primary-container hover:text-light-on-primary hover:bg-light-primary/30' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
