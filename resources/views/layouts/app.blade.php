<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Sekolah Pascasarjana')</title>
    <meta name="description" content="@yield('meta_description', 'Portal informasi resmi Sekolah Pascasarjana untuk program Magister (S2), Doktor (S3), jadwal seminar, berita, pengumuman, dan fasilitas riset.')">

    {{-- Font lokal dari konfigurasi Vite (Libre Baskerville, Lato, Spline Sans Mono) --}}
    @fonts

    {{-- Asset Tailwind CSS v4, Material Symbols Outlined, dan Alpine.js --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col overflow-x-hidden">
    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
