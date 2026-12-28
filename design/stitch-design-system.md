---
name: "Portal Sekolah Pascasarjana"
description: "Sistem desain akademis modern bernuansa navy blue, putih bersih, dan aksen emas untuk portal informasi Sekolah Pascasarjana."
---

## Overview

Sistem desain **Portal Sekolah Pascasarjana** dirancang untuk memancarkan otoritas akademis, keterbukaan informasi, dan kemudahan navigasi bagi calon mahasiswa, mahasiswa aktif pascasarjana, serta masyarakat umum. Mengusung gaya **Corporate / Modern** dengan sentuhan editorial klasik perguruan tinggi, antarmuka memadukan latar putih bersih yang lapang dengan biru navy mendalam sebagai jangkar struktur dan aksen emas yang digunakan secara terukur untuk penanda prestasi, status penting, dan ajakan bertindak utama.

## Colors

Palet warna menggunakan **Navy Blue** (`#102A4C` / `#001531`) sebagai warna utama yang merepresentasikan integritas akademis dan ketenangan intelektual, dipadukan dengan latar **Putih Bersih** (`#FFFFFF` / `#FAF9FC`) agar informasi padat tetap nyaman dibaca. Warna **Emas** (`#C6972C` / `#7A5900`) berfungsi sebagai aksen kehormatan yang digunakan secukupnya pada penanda program S2/S3, lencana status, dan garis aksen struktural.

- **Primary & Primary Container:** Digunakan untuk navbar utama, hero banner, header tabel, dan tombol aksi utama.
- **Secondary / Gold Accent:** Digunakan secara hemat untuk highlight informasi strategis, lencana akreditasi, dan penekanan jadwal seminar.
- **Surface Hierarchy:** Menggunakan lapisan putih murni (`surface-container-lowest`) di atas latar abu-abu sangat muda (`surface`) untuk memisahkan kartu berita, pengumuman, dan modul seminar tanpa perlu garis tepi yang ramai.

```yaml
colors:
  gold-accent: "#C6972C"
  success: "#1B6E3A"
  on-success: "#FFFFFF"
  success-container: "#D8F3E1"
  on-success-container: "#0F4523"
  warning: "#8C5A00"
  on-warning: "#FFFFFF"
  warning-container: "#FFECD1"
  on-warning-container: "#5C3900"
  light:
    primary: "#001531"
    on-primary: "#FFFFFF"
    primary-container: "#102A4C"
    on-primary-container: "#E0EAFF"
    secondary: "#7A5900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFDEA2"
    on-secondary-container: "#402D00"
    tertiary: "#251000"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#422200"
    on-tertiary-container: "#FFDCC0"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FC"
    on-background: "#1B1B1E"
    surface: "#FAF9FC"
    surface-dim: "#DBD9DD"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F5F3F6"
    surface-container: "#EFEDF1"
    surface-container-high: "#E9E7EB"
    surface-container-highest: "#E3E2E5"
    on-surface: "#1B1B1E"
    surface-variant: "#E0E2EB"
    on-surface-variant: "#44474E"
    outline: "#74777F"
    outline-variant: "#C4C6CF"
    inverse-surface: "#2F3033"
    inverse-on-surface: "#F2F0F3"
    inverse-primary: "#B0C7F2"
  dark:
    primary: "#B0C7F2"
    on-primary: "#183153"
    primary-container: "#102A4C"
    on-primary-container: "#D5E3FF"
    secondary: "#F2BF51"
    on-secondary: "#402D00"
    secondary-container: "#B7891E"
    on-secondary-container: "#180F00"
    tertiary: "#F3BB8A"
    on-tertiary: "#4A2804"
    tertiary-container: "#422200"
    on-tertiary-container: "#FFDCC0"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E5"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1B1B1E"
    surface-container: "#1F2022"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343537"
    on-surface: "#E3E2E5"
    surface-variant: "#44474E"
    on-surface-variant: "#C4C6CF"
    outline: "#8E9099"
    outline-variant: "#44474E"
    inverse-surface: "#E3E2E5"
    inverse-on-surface: "#2F3033"
    inverse-primary: "#485F84"
```

## Typography

Tipografi menggabungkan **Libre Baskerville** untuk judul utama dan tajuk bagian guna menghadirkan wibawa akademis, serta **Lato** untuk teks isi, navigasi, tabel jadwal, dan metadata agar keterbacaan tetap tinggi pada layar desktop `1366px` maupun mobile `360px`. **Spline Sans Mono** digunakan untuk kode mata kuliah, tanggal/jam numerik yang sejajar (`tabular-nums`), dan nomor SK/akreditasi.

```yaml
typography:
  display-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Libre Baskerville"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Libre Baskerville"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Libre Baskerville"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Lato"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0.1px
  title-sm:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0.15px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.2px
  body-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.25px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.25px
  label-md:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.4px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.5px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (`max-w-[1240px]` di dalam viewport desktop `1366px` dengan margin samping `64px` / `24px` pada tablet) dan **Fluid Single-Column Grid** dengan padding horizontal `16px` pada viewport mobile `360px`–`390px`. Skala jarak berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antar bagian tetap lega dan tidak sesak.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  section-mobile: 36px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **tonal layers** (`surface` → `surface-container-low` → `surface-container-lowest`) yang dipadukan dengan garis tepi halus (`outline-variant`) beropasitas rendah. Kartu interaktif menggunakan bayangan ambient sangat lembut (`shadow-sm`) hanya saat dibutuhkan untuk membedakan blok konten utama dari latar halaman, menghindari efek bayangan berat atau blur dekoratif.

## Shapes

Bahasa bentuk bersifat tegas dan terstruktur seperti dokumen akademis modern. Kartu dan kontainer tabel menggunakan sudut membulat `8px` (`DEFAULT`) atau `12px` (`md`), sedangkan tombol, input, dan lencana status menggunakan `6px` (`sm`) hingga `9999px` (`full`) khusus untuk pill status seminar.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, cepat, dan fungsional. Transisi warna dan elevasi tombol/tautan berlangsung singkat agar responsif, sementara panel tab atau menu navigasi mobile bergerak halus tanpa efek memantul.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 160ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

Bahasa antarmuka menggunakan **Bahasa Indonesia baku, formal, namun ramah dan informatif**.
- **Kapitalisasi:** *Title Case* untuk nama program studi, judul halaman, dan label navigasi utama; *Sentence case* untuk paragraf deskripsi, pengumuman, dan keterangan seminar.
- **Label Aksi:** Gunakan kata kerja yang jelas dan spesifik hasil, seperti `"Lihat Jadwal Seminar"`, `"Pelajari Program S2"`, atau `"Unduh Panduan Pendaftaran"`.
- **Format Tanggal & Waktu:** Gunakan format Indonesia standar (`14 Januari 2027`, `09.00 – 11.30 WIB`) dengan angka tabular (`tabular-nums`) pada tabel jadwal.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
