<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator — Portal Sekolah Pascasarjana</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col">
    <div class="flex-1 flex items-center justify-center px-page-margin-mobile py-gutter-xl">
        <div class="w-full max-w-md flex flex-col gap-gutter-lg">
            {{-- Identitas Portal --}}
            <div class="flex flex-col items-center text-center gap-gutter-sm">
                <div class="w-12 h-12 rounded-sm bg-light-primary flex items-center justify-center text-light-secondary-container border-2 border-gold-accent shadow-sm">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md text-light-primary">Panel Administrator</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Portal Sekolah Pascasarjana</p>
                </div>
            </div>

            {{-- Kartu Form Login --}}
            <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-gold-accent rounded-md shadow-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-body text-title-lg text-light-primary">Masuk ke Akun Admin</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Silakan masukkan email dan password administrator untuk melanjutkan.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="p-gutter-sm rounded-sm bg-success-container text-on-success-container font-body text-body-md flex items-start gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-sm shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="p-gutter-sm rounded-sm bg-light-error-container text-light-on-error-container font-body text-body-md flex items-start gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-sm shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-gutter-md" novalidate>
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-body text-label-lg text-light-primary">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@pascasarjana.ac.id"
                            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                        >
                        @error('email')
                            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="password" class="font-body text-label-lg text-light-primary">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                        >
                        @error('password')
                            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface-variant cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-gold-accent"
                        >
                        <span>Ingat saya</span>
                    </label>

                    <button
                        type="submit"
                        class="w-full min-h-[44px] px-gutter-lg py-3 rounded-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-lg inline-flex items-center justify-center gap-gutter-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </button>
                </form>
            </div>

            {{-- Tautan Kembali --}}
            <div class="text-center">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent rounded-sm px-2 py-1"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
