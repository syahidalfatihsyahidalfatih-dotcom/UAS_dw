# Prompt Desain untuk Google Stitch — Portal Universitas Maritim Nusantara

Dokumen ini berisi prompt siap tempel ke Google Stitch untuk merancang antarmuka portal institusi fiktif **Universitas Maritim Nusantara**. Acuan fitur dan konten ada di `docs/PRD.md`.

---

## 1. Prompt Utama (Tempel ke Google Stitch)

```text
Rancang UI/UX portal institusi universitas bernama "Universitas Maritim Nusantara" (fiktif). Semua teks antarmuka dalam Bahasa Indonesia.

GAYA VISUAL
- Palet warna: biru laut tua (#0B2545 / #13315C) sebagai warna utama, putih (#FFFFFF) sebagai latar utama, dan aksen emas (#C9A227 / #D4AF37) untuk tombol utama, garis aksen, ikon, dan highlight.
- Gaya bersih, formal, akademik, dan terpercaya. Banyak ruang putih, tipografi sans-serif rapi (judul tebal, isi nyaman dibaca), sudut kartu sedikit membulat, bayangan halus.
- Ornamen laut yang halus (garis gelombang, siluet kapal, motif garis pantai) boleh dipakai tipis di hero dan footer, tidak berlebihan.
- Bahasa ikon konsisten (outline tipis), tanpa ilustrasi kartun.
- Navigasi: header dengan logo/logogram "UMN" dan menu: Beranda, Berita, Pengumuman, Visi & Misi, Program Studi, Fasilitas, Pelatihan Bahari, Jadwal Kapal Latih. Di versi mobile menu dilipat menjadi tombol hamburger.
- Footer: nama institusi, alamat, email, telepon, tautan cepat, hak cipta.

RESPONSIF
Buat setiap halaman/layar dalam dua ukuran:
- Desktop 1366 px: konten terpusat dengan lebar maksimum nyaman, grid 3 kolom untuk kartu, navbar horizontal penuh.
- Mobile 360 px: satu kolom, tanpa scroll horizontal, tombol mudah disentuh, judul tidak terpotong, tabel admin bisa digulir horizontal.

HALAMAN YANG PERLU DIRANCANG
1. Beranda: hero besar biru laut tua dengan judul universitas, subjudul, dan dua tombol (Program Studi, Pelatihan Bahari); bagian sambutan rektor (foto bulat/persegi dengan bingkai emas, nama, kutipan); 3 kartu berita terbaru; 3 pengumuman terbaru; footer.
2. Daftar Berita: judul halaman, grid kartu berita (gambar sampul, tanggal, judul, ringkasan, tautan "Baca selengkapnya"), paginasi.
3. Detail Berita: judul, tanggal, penulis, gambar sampul lebar, isi artikel, berita lain sebagai tautan.
4. Daftar Pengumuman: daftar kartu/baris pengumuman (tanggal, judul, label prioritas "Penting" berwarna emas), paginasi.
5. Visi & Misi: kartu visi dan daftar misi bernomor dengan aksen emas.
6. Program Studi: grid kartu program studi (nama, jenjang D3/S1/S2, fakultas, deskripsi singkat).
7. Fasilitas: grid kartu dengan gambar fasilitas, nama, dan deskripsi.
8. Daftar Pelatihan Bahari: grid kartu pelatihan (gambar, nama, ringkasan, durasi dalam hari), paginasi.
9. Detail Pelatihan Bahari: nama pelatihan, deskripsi, durasi, persyaratan, dan tabel/daftar jadwal kapal latih terkait.
10. Jadwal Kapal Latih: panel filter (pilih bulan dan pilih status: Dijadwalkan, Berlangsung, Selesai, Dibatalkan), daftar/tabel jadwal (nama kapal, pelatihan, tanggal mulai–selesai, badge status), keadaan kosong "Belum ada jadwal", paginasi.
11. Login Admin: kartu login terpusat di latar biru laut tua, logo UMN, field Email dan Kata Sandi, tombol "Masuk" berwarna emas.
12. Dashboard Admin: sidebar kiri biru laut tua dengan menu Dasbor, Berita, Pengumuman, Program Studi, Fasilitas, Pelatihan Bahari, Jadwal Kapal Latih, Pengaturan, Pengguna; area utama berisi kartu ringkasan jumlah berita, pengumuman, pelatihan, jadwal mendatang, dan daftar konten terbaru.
13. Halaman Tabel CRUD: header halaman + tombol "Tambah", kolom pencarian, tabel (judul/nama, status, tanggal, aksi Ubah/Hapus), paginasi. Tampilkan contoh untuk daftar Berita dan daftar Pengguna.
14. Halaman Form CRUD: form tambah/ubah berita dengan field Judul, Slug, Ringkasan, Isi, Gambar Sampul, Status (Draf/Terbit), Tanggal Terbit; tombol Simpan dan Batal; tampilkan contoh pesan kesalahan validasi di bawah field.

KONSISTENSI
Gunakan komponen yang sama di semua halaman (warna, tombol, badge status, kartu, paginasi). Badge status: Draf abu-abu, Terbit hijau, Dijadwalkan biru, Berlangsung emas, Selesai hijau tua, Dibatalkan merah.
```

---

## 2. Prompt Pendukung per Layar (Opsional)

Gunakan bila ingin merancang layar satu per satu.

### 2.1 Beranda

```text
Desain beranda portal "Universitas Maritim Nusantara" ukuran desktop 1366 px dan mobile 360 px. Hero biru laut tua dengan aksen emas, judul "Universitas Maritim Nusantara", subjudul singkat, tombol "Jelajahi Program Studi" dan "Pelatihan Bahari". Di bawahnya sambutan rektor dengan foto dan kutipan, bagian "Berita Terbaru" (3 kartu), "Pengumuman Terbaru" (3 item dengan tanggal), lalu footer biru laut tua. Gaya bersih, formal, teks Bahasa Indonesia.
```

### 2.2 Daftar dan Detail Berita

```text
Desain halaman "Berita" portal universitas: grid 3 kolom (desktop 1366 px) dan 1 kolom (mobile 360 px) berisi kartu berita dengan gambar sampul, tanggal, judul, ringkasan, dan tautan. Sertakan paginasi bernomor. Lalu desain halaman detail berita: judul besar, metadata tanggal dan penulis, gambar sampul lebar, isi artikel nyaman dibaca, dan bagian "Berita Lainnya". Palet biru laut tua, putih, aksen emas.
```

### 2.3 Daftar Pengumuman dan Visi & Misi

```text
Desain halaman "Pengumuman" portal universitas: daftar kartu pengumuman dengan tanggal, judul, ringkasan, dan badge "Penting" berwarna emas untuk prioritas penting, plus paginasi. Lalu desain halaman "Visi & Misi": kartu visi besar dan daftar misi bernomor dengan aksen emas. Versi desktop 1366 px dan mobile 360 px, teks Bahasa Indonesia.
```

### 2.4 Program Studi dan Fasilitas

```text
Desain halaman "Program Studi" portal universitas: grid kartu berisi nama program studi, badge jenjang (D3/S1/S2), fakultas, dan deskripsi singkat, dengan aksen emas. Lalu desain halaman "Fasilitas": grid kartu bergambar fasilitas kampus maritim (laboratorium, perpustakaan, kapal latih, asrama) dengan nama dan deskripsi. Tersedia desktop 1366 px dan mobile 360 px, gaya bersih formal, biru laut tua, putih, emas.
```

### 2.5 Pelatihan Bahari (Daftar dan Detail)

```text
Desain halaman "Pelatihan Bahari" portal universitas: grid kartu pelatihan (gambar, nama pelatihan, ringkasan, durasi "14 hari", tautan detail), paginasi. Lalu desain halaman detail pelatihan: nama pelatihan, ringkasan, deskripsi lengkap, durasi, persyaratan peserta, dan tabel jadwal kapal latih terkait (kapal, tanggal mulai–selesai, status). Versi desktop 1366 px dan mobile 360 px, palet biru laut tua, putih, aksen emas, teks Bahasa Indonesia.
```

### 2.6 Jadwal Kapal Latih

```text
Desain halaman "Jadwal Kapal Latih" portal universitas. Bagian atas: panel filter berisi dropdown "Bulan" dan dropdown "Status" (Dijadwalkan, Berlangsung, Selesai, Dibatalkan) serta tombol "Terapkan Filter". Di bawahnya daftar jadwal dalam bentuk tabel di desktop dan kartu bertumpuk di mobile: nama kapal, nama pelatihan, tanggal mulai–selesai, badge status berwarna. Sertakan contoh keadaan kosong "Belum ada jadwal yang sesuai filter" dan paginasi. Versi 1366 px dan 360 px, warna biru laut tua, putih, emas.
```

### 2.7 Login Admin

```text
Desain layar login admin portal "Universitas Maritim Nusantara": latar biru laut tua polos dengan aksen garis gelombang halus, kartu putih di tengah berisi logo UMN, judul "Masuk ke Panel Admin", field Email, field Kata Sandi, tombol "Masuk" berwarna emas lebar penuh, dan tautan kecil "Kembali ke situs". Versi desktop 1366 px dan mobile 360 px, bersih dan formal, teks Bahasa Indonesia.
```

### 2.8 Dashboard Admin

```text
Desain dashboard panel admin portal universitas: sidebar kiri biru laut tua dengan logo UMN dan menu Dasbor, Berita, Pengumuman, Program Studi, Fasilitas, Pelatihan Bahari, Jadwal Kapal Latih, Pengaturan, Pengguna, plus tombol Keluar. Area utama berlatar abu-abu sangat muda berisi empat kartu ringkasan (Jumlah Berita, Pengumuman, Pelatihan, Jadwal Mendatang) dengan ikon beraksen emas, lalu tabel "Berita Terbaru" dan "Pengumuman Terbaru". Desktop 1366 px dengan sidebar penuh; mobile 360 px dengan sidebar yang bisa dibuka-tutup. Teks Bahasa Indonesia.
```

### 2.9 Tabel CRUD Admin

```text
Desain halaman daftar CRUD panel admin portal universitas dengan sidebar biru laut tua: judul halaman "Kelola Berita", tombol emas "+ Tambah Berita", kolom pencarian "Cari judul...", tabel dengan kolom Judul, Status (badge Draf abu-abu / Terbit hijau), Tanggal Terbit, dan Aksi (tautan Ubah, tombol Hapus merah). Sertakan paginasi dan keadaan kosong. Buat juga contoh untuk halaman "Kelola Pengguna" (Nama, Email, Peran, Aksi). Desktop 1366 px dan mobile 360 px (tabel dapat digulir horizontal), bersih dan formal, teks Bahasa Indonesia.
```

### 2.10 Form CRUD Admin

```text
Desain halaman form tambah/ubah berita di panel admin portal universitas (sidebar biru laut tua): kartu putih berisi field Judul, Slug, Ringkasan, Isi Berita (textarea besar), Gambar Sampul (area unggah), Status (radio Draf/Terbit), dan Tanggal Terbit. Tampilkan contoh pesan kesalahan validasi berwarna merah di bawah field Judul dan Slug. Tombol "Simpan" berwarna emas dan "Batal" berwarna netral. Buat juga variasi form untuk Pengumuman, Jadwal Kapal Latih, dan Pengguna. Desktop 1366 px dan mobile 360 px, teks Bahasa Indonesia.
```

---

## 3. Catatan Pemakaian

- Tempel **Prompt Utama** terlebih dahulu, lalu minta penyesuaian layar dengan prompt pendukung bila hasil belum lengkap.
- Pastikan setiap hasil desain diperiksa pada lebar **1366 px** dan **360 px**.
- Warna acuan: biru laut tua `#0B2545` / `#13315C`, putih `#FFFFFF`, emas `#C9A227` / `#D4AF37`.
- Nama universitas, berita, pengumuman, dan data contoh bersifat fiktif.
- Hasil desain dari Stitch hanya acuan visual; implementasi akhir tetap memakai Blade, Tailwind CSS, dan Alpine.js sesuai `AGENTS.md`.
