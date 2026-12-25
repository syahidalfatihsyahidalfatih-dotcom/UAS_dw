---
name: "Universitas Maritim Nusantara — Design System"
description: "Sistem desain formal dan akademik untuk portal institusi Universitas Maritim Nusantara dengan palet biru laut tua, putih bersih, dan aksen emas."
---

## Overview

Portal **Universitas Maritim Nusantara (UMN)** dirancang dengan karakter **akademik, formal, dan terpercaya**. Antarmuka mengutamakan kejelasan informasi, ruang putih yang lega, dan hierarki tipografi yang tegas untuk melayani calon mahasiswa, sivitas akademika, peserta pelatihan bahari, serta administrator portal.

Gaya visual memadukan pendekatan **Corporate / Modern** dengan identitas bahari yang halus: bidang biru laut tua yang berwibawa pada hero, header, footer, dan sidebar admin, dipadukan dengan latar putih bersih untuk kenyamanan baca jangka panjang, serta aksen emas terukur pada tombol aksi utama, garis pemisah, dan penanda prioritas. Ornamen laut (garis gelombang halus, siluet kapal, dan motif garis pantai tipis) hanya digunakan secara subtil di area hero dan footer.

## Colors

Palet warna berpusat pada biru laut tua (`#0B2545` dan `#13315C`) sebagai jangkar institusional, putih (`#FFFFFF`) sebagai latar utama, serta emas (`#C9A227` dan `#D4AF37`) untuk tombol aksi utama, garis aksen, ikon, dan lencana penting. Semua pasangan latar dan teks memenuhi rasio kontras minimum WCAG AA (4.5:1).

- **Brand & Surface:** `navy-deep` (`#0B2545`) untuk hero, footer, dan sidebar admin; `navy-royal` (`#13315C`) untuk elevasi sekunder bernuansa laut; `surface` (`#FFFFFF`) untuk latar halaman dan kartu utama.
- **Gold Accent:** `gold` (`#C9A227`) dan `gold-bright` (`#D4AF37`) untuk tombol utama (berpasangan dengan teks `on-gold` biru laut tua), garis aksen tipis, serta ikon fitur.
- **Status Badges:** Warna semantik konsisten untuk seluruh halaman publik dan panel admin: Draf (abu-abu), Terbit (hijau), Dijadwalkan (biru), Berlangsung (emas), Selesai (hijau tua), dan Dibatalkan (merah).

```yaml
colors:
  navy-deep: "#0B2545"
  on-navy-deep: "#FFFFFF"
  navy-royal: "#13315C"
  on-navy-royal: "#FFFFFF"
  gold: "#C9A227"
  on-gold: "#0B2545"
  gold-bright: "#D4AF37"
  on-gold-bright: "#0B2545"
  gold-container: "#FFEFCE"
  on-gold-container: "#3D2E00"
  primary: "#0B2545"
  on-primary: "#FFFFFF"
  primary-container: "#13315C"
  on-primary-container: "#D5E3FF"
  secondary: "#445F8C"
  on-secondary: "#FFFFFF"
  secondary-container: "#EBF1FF"
  on-secondary-container: "#13315C"
  surface: "#FFFFFF"
  surface-dim: "#F2F0F3"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F8F9FB"
  surface-container: "#EFF0F9"
  surface-container-high: "#E3E2E5"
  on-surface: "#181C22"
  on-surface-variant: "#44474E"
  outline: "#74777F"
  outline-variant: "#E0E2EB"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  status-draft: "#E3E2E5"
  on-status-draft: "#303033"
  status-published: "#DCFCE7"
  on-status-published: "#14532D"
  status-scheduled: "#D5E3FF"
  on-status-scheduled: "#0B2545"
  status-ongoing: "#FFEFCE"
  on-status-ongoing: "#584400"
  status-completed: "#14532D"
  on-status-completed: "#FFFFFF"
  status-cancelled: "#FFDAD6"
  on-status-cancelled: "#93000A"
```

## Typography

Tipografi menggunakan pasangan sans-serif yang bersih dan berwibawa: **Red Hat Text** untuk judul dan navigasi agar tampil tegas dan geometris, dipadukan dengan **Instrument Sans** untuk paragraf, ringkasan berita, serta label antarmuka agar nyaman dibaca di layar desktop maupun seluler. **Red Hat Mono** digunakan untuk angka tabel, kode, dan tanggal yang membutuhkan perataan tabular.

Ikonografi menggunakan **Material Symbols Outlined** dengan bobot tipis/reguler yang seragam tanpa ilustrasi kartun.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Red Hat Text"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

Tata letak portal publik menggunakan kontainer terpusat dengan lebar maksimum `1200px` di dalam viewport desktop (`1366px`), grid 3 kolom dengan jarak `24px` untuk daftar kartu berita, program studi, fasilitas, dan pelatihan. Pada viewport mobile (`360px`–`390px`), seluruh grid beralih menjadi 1 kolom penuh tanpa gulir horizontal, sementara tabel admin dapat digulir secara horizontal di dalam wadahnya.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dijaga terutama melalui ruang putih dan garis tepi tipis (`1px` menggunakan `outline-variant`) di atas permukaan putih bersih. Kartu interaktif memakai bayangan ambien yang sangat halus (`shadow-sm`) agar terasa rapi dan tidak berat.

## Shapes

Sudut komponen sedikit membulat untuk kesan modern namun tetap formal dan akademik. Kartu dan kontainer menggunakan radius `12px`, tombol dan input menggunakan `8px`, sedangkan lencana status menggunakan `9999px` (pill) atau `6px` untuk tag kompak.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung singkat dan terukur tanpa animasi berlebihan. Perubahan status hover tombol dan tautan selesai dalam `120ms`, sedangkan panel menu mobile terbuka halus dalam `220ms`.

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

- **Bahasa & Nada:** Seluruh teks antarmuka menggunakan Bahasa Indonesia baku yang formal, jelas, dan informatif. Hindari slogan berlebihan atau istilah informal.
- **Kapitalisasi:** Gunakan *Title Case* untuk nama institusi, menu navigasi, dan judul halaman utama; gunakan *Sentence case* untuk ringkasan, label formulir, dan deskripsi.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas seperti *Jelajahi Program Studi*, *Lihat Jadwal Kapal*, *Baca selengkapnya*, atau *Simpan Perubahan*.
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`18 Desember 2026`) dan angka tabular untuk jadwal serta statistik.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
