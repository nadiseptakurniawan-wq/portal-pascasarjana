{{-- Data alamat dan kontak menggunakan data sementara (mockup) dari referensi desain Google Stitch --}}
<footer class="bg-light-primary text-light-on-primary border-t border-gold-accent">
    {{-- Tampilan Mobile Ringkas --}}
    <div class="md:hidden px-page-margin-mobile py-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-secondary-container text-title-lg" aria-hidden="true">school</span>
            <span class="font-headline text-title-md text-light-on-primary">Sekolah Pascasarjana</span>
        </div>
        <p class="font-body text-body-md text-light-on-primary-container leading-relaxed">
            Jl. Pendidikan Tinggi No. 1, Kampus Terpadu Pascasarjana &bull; Telp: (0274) 550-120
        </p>
        <p class="font-body text-body-md text-light-on-primary-container border-t border-light-primary-container pt-gutter-sm">
            &copy; 2027 Sekolah Pascasarjana. Hak cipta dilindungi.
        </p>
    </div>

    {{-- Tampilan Desktop 3 Kolom --}}
    <div class="hidden md:block">
        <div class="max-w-7xl mx-auto px-page-margin py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg border-b border-light-primary-container">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-secondary-container text-headline-sm" aria-hidden="true">school</span>
                    <span class="font-headline text-title-lg text-light-on-primary">Sekolah Pascasarjana</span>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container max-w-prose leading-relaxed">
                    Jl. Pendidikan Tinggi No. 1, Kampus Terpadu Pascasarjana, Indonesia 55281
                </p>
                <p class="font-body text-body-md text-light-on-primary-container">
                    Layanan Akademik: Senin &ndash; Jumat, 08.00 &ndash; 16.00 WIB
                </p>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-body text-title-sm text-light-secondary-container uppercase">Navigasi Portal</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
                    <li>
                        <a href="{{ url('/') }}" class="inline-block py-1 hover:text-light-on-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/jadwal-seminar') }}" class="inline-block py-1 hover:text-light-on-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm">
                            Jadwal Seminar
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/program-s2-s3') }}" class="inline-block py-1 hover:text-light-on-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm">
                            Informasi Program S2/S3
                        </a>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-body text-title-sm text-light-secondary-container uppercase">Kontak Institusi</h3>
                <p class="font-body text-body-md text-light-on-primary-container">Telepon: (0274) 550-120</p>
                <p class="font-body text-body-md text-light-on-primary-container">Pos-el: info@pascasarjana.ac.id</p>
            </div>
        </div>

        <div class="bg-light-primary-container py-gutter-md">
            <div class="max-w-7xl mx-auto px-page-margin flex flex-wrap items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-primary-container">&copy; 2027 Sekolah Pascasarjana. Hak cipta dilindungi.</p>
                <p class="font-body text-body-md text-light-on-primary-container">Portal Informasi Akademik S2 &amp; S3</p>
            </div>
        </div>
    </div>
</footer>
