---
name: "Portal Pusat Karier & Alumni"
description: "Sistem desain bersih, profesional, dan ramah untuk Portal Pusat Karier dan Alumni perguruan tinggi berbahasa Indonesia dengan dominasi biru tua, aksen oranye, dan latar putih."
---

## Overview

Portal Pusat Karier dan Alumni dirancang untuk melayani mahasiswa, alumni, dan masyarakat umum (termasuk mitra industri) dengan kesan profesional, terpercaya, dan ramah. Mengusung gaya **Corporate / Modern** yang bersih dengan dominasi latar putih, aksen biru tua institusional yang berwibawa, serta sentuhan oranye hangat untuk panggilan aksi (CTA) utama dan sorotan penting.

## Colors

Palet warna menggunakan biru tua sebagai identitas utama perguruan tinggi, dipadukan dengan oranye sebagai aksen energi dan keterbukaan karier, di atas latar belakang putih bersih untuk keterbacaan optimal.

- **Primary (Biru Tua):** Mewakili kredibilitas akademik, profesionalisme, dan kepercayaan. Digunakan untuk navigasi utama, tajuk, tombol aksi sekunder/institusional, dan sidebar admin.
- **Secondary / Accent (Oranye):** Mewakili semangat karier dan peluang baru. Digunakan secara terukur pada tombol aksi utama ("Lihat Lowongan", "Lamar"), lencana status baru, dan indikator aktif.
- **Surface (Putih & Abu-abu Terang):** Latar putih bersih (`#FFFFFF`) sebagai kanvas utama kartu dan konten, dipadukan dengan latar halaman sejuk (`#F7F9FB`) untuk pemisahan area yang halus tanpa kebisingan visual.

```yaml
colors:
  accent: "#EA6B19"
  success: "#15803D"
  warning: "#B45309"
  light:
    primary: "#001D46"
    on-primary: "#FFFFFF"
    primary-container: "#143263"
    on-primary-container: "#D8E2FF"
    secondary: "#C65500"
    on-secondary: "#070707"
    secondary-container: "#FFEDE6"
    on-secondary-container: "#552000"
    tertiary: "#341600"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEDE4"
    on-tertiary-container: "#502500"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#191C1E"
    surface: "#F7F9FB"
    surface-dim: "#D8DADC"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F2F4F6"
    surface-container: "#ECEEF0"
    surface-container-high: "#E6E8EA"
    surface-container-highest: "#E0E3E5"
    on-surface: "#191C1E"
    surface-variant: "#E0E2ED"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2D3133"
    inverse-on-surface: "#EFF1F3"
    inverse-primary: "#ADC6FF"
    shadow: "#000000"
    scrim: "#000000"
  dark:
    primary: "#ADC6FF"
    on-primary: "#102F60"
    primary-container: "#143263"
    on-primary-container: "#D8E2FF"
    secondary: "#FFB691"
    on-secondary: "#552000"
    secondary-container: "#793100"
    on-secondary-container: "#FFEDE6"
    tertiary: "#FFB785"
    on-tertiary: "#502500"
    tertiary-container: "#542700"
    on-tertiary-container: "#FFDCC6"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#101415"
    on-background: "#E0E3E5"
    surface: "#101415"
    surface-dim: "#101415"
    surface-bright: "#363A3B"
    surface-container-lowest: "#0B0F10"
    surface-container-low: "#191C1E"
    surface-container: "#1D2022"
    surface-container-high: "#272A2C"
    surface-container-highest: "#323537"
    on-surface: "#E0E3E5"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E0E3E5"
    inverse-on-surface: "#2D3133"
    inverse-primary: "#445E91"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

Menggunakan **Plus Jakarta Sans** untuk seluruh tajuk dan isi teks karena memiliki keterbacaan tinggi pada layar desktop maupun ponsel, dengan proporsi huruf yang ramah dan modern untuk bahasa Indonesia. **Red Hat Mono** digunakan untuk angka statistik, tahun lulus, dan kode referensi agar tetap sejajar (`tabular-nums`).

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.2px
  mono-md:
    fontFamily: "Red Hat Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimum 1280px di dalam kanvas desktop 1366px) dengan 12 kolom dan jarak antar kolom 24px, serta **Fluid Grid** 4 kolom pada tampilan mobile (360px–390px) dengan margin halaman 16px. Skala jarak berbasis kelipatan 4px dan 8px menjaga ritme visual yang rapi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Menggunakan pendekatan **Low-contrast outlines & Tonal layers**. Kartu dan panel menggunakan latar putih murni (`surface-container-lowest`) di atas latar halaman abu-abu sangat terang (`surface`), dengan garis tepi tipis `outline-variant` (1px) dan bayangan sangat halus hanya pada elemen interaktif atau modal, menghindari bayangan berat.

## Shapes

Bentuk sudut membulat yang ramah namun tetap profesional: tombol dan input menggunakan radius `8px` (`DEFAULT`), kartu konten dan tabel menggunakan `12px` (`md`), sedangkan lencana (badge) dan filter chip menggunakan `9999px` (`full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat dan fungsional: perubahan status tombol atau hover kartu berlangsung 120ms, sedangkan kemunculan panel atau drawer mobile berlangsung 220ms dengan kurva deselerasi.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada suara:** Profesional, ramah, dan suportif—menggunakan bahasa Indonesia baku yang luwes (misalnya "Temukan Peluang Karier Anda", "Lamar Sekarang").
- **Kapitalisasi:** Sentence case untuk isi paragraf dan deskripsi; Title Case ringan untuk judul halaman dan navigasi utama.
- **Label tombol:** Menggunakan kata kerja aksi yang jelas seperti "Lihat Lowongan", "Lamar di Situs Perusahaan", "Tambah Lowongan", "Simpan Perubahan".
- **Privasi Alumni:** Tidak pernah menampilkan alamat email atau nomor telepon pribadi alumni di direktori publik maupun daftar ringkasan.
- **Format Tanggal & Angka:** Menggunakan format tanggal Indonesia (`28 Feb 2026`) dan angka tabular untuk statistik.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
