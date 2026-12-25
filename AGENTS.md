# Aturan Kerja Agen — Portal Universitas Maritim Nusantara

Dokumen ini wajib dibaca dan dipatuhi setiap agen yang bekerja di repositori ini. Acuan produk lengkap ada di `docs/PRD.md`.

## 1. Stack yang Dipakai

- **Backend**: Laravel 13 (PHP).
- **Tampilan**: Blade, Tailwind CSS, Alpine.js.
- **Basis data**: MySQL lokal, PostgreSQL (Supabase) di produksi.
- **Penyimpanan berkas**: disk lokal Laravel, Supabase Storage di produksi.
- **Hosting produksi**: Vercel.

**Dilarang** memakai React, Vue, Livewire, Filament, Inertia, atau framework/komponen UI lain di luar stack di atas. Jangan menambah paket composer/npm yang menarik salah satu teknologi terlarang tersebut.

## 2. Konvensi Laravel

- **Routing**: gunakan resource controller (`Route::resource`) untuk modul CRUD admin. Aksi `destroy` hanya lewat `DELETE`.
- **Controller**: tipis. Tidak ada logika bisnis berat di controller; pindahkan ke Model, Form Request, atau Service sederhana bila perlu.
- **Validasi**: selalu lewat **Form Request** (`app/Http/Requests`), bukan `$request->validate()` di dalam controller.
- **Data**: gunakan **Eloquent** (relasi, scope, accessor) dan query builder. Hindari query mentah.
- **Otorisasi**: gunakan **Policy** dan/atau **Gate** serta middleware peran. Pemeriksaan akses wajib di server, bukan sekadar menyembunyikan menu.
  - Admin: semua modul.
  - Editor: hanya CRUD berita (`posts`) dan pengumuman (`announcements`).
  - Editor pada modul lain (termasuk `/admin/users`) harus mendapat **403**.
- **Keamanan**: gunakan mass assignment yang aman (`$fillable`), escaping Blade (`{{ }}`), proteksi CSRF, dan hashing password.
- **Berkas**: semua unggahan dan pembacaan gambar melalui abstraksi Storage Laravel (`Storage::disk(...)`), jangan hardcode path publik.
- **Bahasa**: nama tabel, kolom, dan route mengikuti `docs/PRD.md`. Teks antarmuka dan pesan validasi berbahasa Indonesia.

## 3. Sederhanakan Kode

Kode harus **sederhana dan mudah dijelaskan mahasiswa semester 3**:

- Utamakan solusi lugas yang mudah dibaca daripada abstraksi berlapis.
- Hindari pola rumit (repository pattern berlebihan, event sourcing, macro, magic method, atau hirarki kelas dalam) bila tidak benar-benar perlu.
- Nama variabel dan method deskriptif; pisahkan logika panjang menjadi method kecil yang jelas.
- Beri komentar singkat hanya pada bagian yang tidak langsung terlihat maksudnya.
- Satu controller per resource; satu Form Request per aksi simpan/ubah.

## 4. Kompatibel MySQL dan PostgreSQL

Kode dan migrasi harus berjalan di **MySQL maupun PostgreSQL**:

- **Pencarian** wajib memakai `whereLike()` (Laravel 11+) atau `LIKE` lewat query builder; jangan memakai `LIKE` biner MySQL, `FULLTEXT`, `REGEXP` khusus MySQL, `ILIKE` khusus PostgreSQL, atau fungsi SQL vendor lain.
- Jangan menulis SQL mentah yang spesifik salah satu database (mis. `DATE_FORMAT`, `TO_CHAR`, `YEAR()`, `MONTH()`). Untuk filter bulan, gunakan rentang tanggal (`whereBetween` pada `start_date`) yang portabel.
- Di migrasi, gunakan tipe kolom Blueprint standar; jangan memakai `enum` database, `unsigned` yang bermasalah, atau `jsonb` khusus PostgreSQL. Validasi daftar nilai cukup di Form Request (`Rule::in`).
- Perhatikan batas panjang indeks unik (aman di bawah 255 karakter) dan hindari `orderByRaw` vendor-spesifik.
- Uji query di MySQL lokal; pastikan tidak ada fitur yang hanya jalan di salah satu engine.

## 5. Rahasia dan Berkas Lingkungan

- **Jangan pernah membaca, menampilkan, menyalin, atau membocorkan isi `.env`** atau berkas rahasia lain (`.env.*`, kredensial, API key).
- Jangan meng-commit `.env` atau berkas berisi rahasia. Jika butuh variabel baru, tambahkan hanya **nama kunci** (tanpa nilai) ke `.env.example` dan dokumentasikan.
- Saat memeriksa konfigurasi, cukup gunakan nama kunci atau nilai non-rahasia.

## 6. Alur Kerja

1. **Baca `docs/PRD.md`** dan periksa kode yang relevan sebelum mengubah apa pun.
2. **Jika perubahan menyentuh banyak berkas** (lebih dari sekitar 2–3 berkas, atau mencakup migrasi + model + controller + view), **tulis rencana terlebih dahulu** ke pengguna (daftar berkas dan langkah), lalu kerjakan setelah rencana jelas.
3. Kerjakan perubahan secara bertahap dan konsisten dengan struktur yang sudah ada.
4. **Setelah selesai**, jelaskan **berkas apa saja yang berubah** beserta ringkasan perubahannya.
5. **Jalankan `php artisan test`** dan laporkan hasilnya. Jika ada tes yang gagal, perbaiki dulu atau jelaskan penyebabnya.
6. Untuk perubahan tampilan, pastikan rapi di lebar **360 px** dan **1366 px**.
7. Tambah atau perbarui feature test bila mengubah perilaku. Minimal 5 feature test harus selalu lulus, termasuk editor ditolak 403 pada manajemen pengguna.

## 7. Perintah Penting

```sh
php artisan migrate:fresh --seed   # siapkan database lokal
php artisan test                   # jalankan feature test
npm run dev                        # kompilasi aset saat pengembangan
npm run build                      # build aset produksi
```

## 8. Ringkasan Aturan Cepat

| Aturan | Ketentuan |
| --- | --- |
| Stack | Laravel 13, Blade, Tailwind, Alpine.js |
| Terlarang | React, Vue, Livewire, Filament |
| CRUD | Resource controller + Form Request + Eloquent |
| Hak akses | Policy/Gate; editor hanya berita & pengumuman, lainnya 403 |
| Database | MySQL & PostgreSQL; pencarian `whereLike()` |
| Rahasia | Jangan baca/commit `.env` |
| Perubahan besar | Tulis rencana dulu |
| Setelah selesai | Jelaskan berkas yang berubah + `php artisan test` |
