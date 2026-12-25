# PRD — Portal Institusi Universitas Maritim Nusantara

| Atribut | Nilai |
| --- | --- |
| Nama produk | Portal Institusi Universitas Maritim Nusantara (UMN) |
| Versi dokumen | 1.0 |
| Status | Draf untuk direview |
| Tanggal | 25 Desember 2026 |
| Sifat institusi | Fiktif (kebutuhan akademik / portofolio) |
| Bahasa antarmuka | Indonesia |

---

## 1. Tujuan

Portal ini menjadi kanal informasi resmi Universitas Maritim Nusantara bagi publik (calon mahasiswa, mahasiswa, orang tua, mitra, dan masyarakat umum) sekaligus alat kerja bagi staf untuk mengelola konten tanpa menyentuh kode.

Tujuan yang ingin dicapai:

1. **Menyediakan informasi publik yang terstruktur** tentang profil, berita, pengumuman, program studi, fasilitas, pelatihan bahari, dan jadwal kapal latih dalam satu portal dengan identitas visual yang konsisten.
2. **Memungkinkan pengelolaan konten mandiri** oleh dua peran internal (admin dan editor) melalui panel admin, dengan pembatasan hak akses yang tegas.
3. **Menjaga kualitas dan keamanan data** melalui validasi di sisi server, slug yang unik, dan paginasi pada semua daftar.
4. **Menjaga pengalaman baca yang nyaman** di layar sempit (360 px) maupun desktop (1366 px).
5. **Menyiapkan jalur pengembangan** dari lingkungan lokal (MySQL) ke produksi (PostgreSQL Supabase, Supabase Storage, Vercel) tanpa mengubah kontrak fitur.

### 1.1 Sasaran terukur

| Sasaran | Ukuran keberhasilan |
| --- | --- |
| Akses publik lengkap | Semua halaman publik pada Bagian 4 dapat diakses tanpa login |
| Pemisahan hak akses | Editor mendapat HTTP 403 pada seluruh modul di luar berita dan pengumuman |
| Kualitas data | Tidak ada penyimpanan yang lolos tanpa validasi server; slug konten publik unik |
| Keterbacaan mobile | Tidak ada horizontal overflow pada lebar 360 px; tata letak rapi pada 1366 px |
| Cakupan pengujian | Minimal 5 feature test lulus, termasuk skenario editor ditolak 403 pada manajemen pengguna |

---

## 2. Pengguna dan Peran

### 2.1 Persona pengguna

| Persona | Kebutuhan utama | Akses |
| --- | --- | --- |
| Pengunjung publik (calon mahasiswa, mahasiswa, orang tua, masyarakat) | Melihat profil, berita, pengumuman, program studi, fasilitas, pelatihan bahari, dan jadwal kapal latih | Halaman publik tanpa login |
| Editor | Menulis, mengubah, dan menghapus berita serta pengumuman | Panel admin, hanya modul Berita dan Pengumuman |
| Admin | Mengelola seluruh konten, pengaturan situs, dan pengguna | Panel admin penuh |

### 2.2 Peran

| Peran | Kode | Ringkasan hak |
| --- | --- | --- |
| Admin | `admin` | Semua modul termasuk manajemen pengguna dan pengaturan situs |
| Editor | `editor` | Hanya CRUD `posts` (berita) dan `announcements` (pengumuman); modul lain ditolak dengan 403 |

Peran disimpan pada kolom `users.role`. Pengguna yang belum login diarahkan ke halaman login ketika mengakses panel admin.

---

## 3. Stack Teknologi

| Lapisan | Lokal | Produksi |
| --- | --- | --- |
| Backend | Laravel 13 (PHP) | Laravel 13 di Vercel |
| Tampilan | Blade + Tailwind CSS + Alpine.js | Sama |
| Basis data | MySQL lokal | PostgreSQL (Supabase) |
| Penyimpanan berkas | Disk lokal Laravel | Supabase Storage |
| Hosting | — | Vercel |

Catatan kompatibilitas:

- Kode tidak boleh bergantung pada fitur SQL yang hanya ada di MySQL atau hanya di PostgreSQL. Gunakan query builder / Eloquent dan migrasi yang portabel.
- Semua akses berkas (gambar berita, galeri fasilitas, dsb.) melewati abstraksi disk Laravel agar mudah dipindahkan ke Supabase Storage.
- Kolom `json`/`jsonb` hanya dipakai untuk data yang memang tidak terstruktur; utamakan kolom bertipe standar.

---

## 4. Daftar Halaman dan URL

### 4.1 Halaman publik

| Halaman | URL | Metode | Keterangan |
| --- | --- | --- | --- |
| Beranda | `/` | GET | Hero, sambutan rektor, berita terbaru, pengumuman terbaru, tautan cepat |
| Daftar berita | `/berita` | GET | Paginasi, urut terbaru |
| Detail berita | `/berita/{slug}` | GET | 404 bila slug tidak ada |
| Daftar pengumuman | `/pengumuman` | GET | Paginasi, urut terbaru |
| Detail pengumuman | `/pengumuman/{slug}` | GET | 404 bila slug tidak ada |
| Visi & Misi | `/visi-misi` | GET | Konten dari `settings` |
| Program studi | `/program-studi` | GET | Daftar dari `study_programs` |
| Fasilitas | `/fasilitas` | GET | Daftar dari `facilities` |
| Pelatihan bahari | `/pelatihan-bahari` | GET | Daftar dari `maritime_courses`, paginasi |
| Detail pelatihan bahari | `/pelatihan-bahari/{slug}` | GET | Detail kursus + jadwal kapal latih terkait |
| Jadwal kapal latih | `/jadwal-kapal-latih` | GET | Filter bulan dan status, paginasi |
| Login admin | `/admin/login` | GET/POST | Autentikasi staf |

### 4.2 Halaman panel admin

Prefix URL: `/admin`. Seluruhnya memerlukan login.

| Modul | URL | Admin | Editor |
| --- | --- | --- | --- |
| Dasbor | `/admin` | Ya | Ya (ringkasan berita & pengumuman) |
| Berita — daftar | `/admin/posts` | Ya | Ya |
| Berita — tambah | `/admin/posts/create` | Ya | Ya |
| Berita — ubah | `/admin/posts/{id}/edit` | Ya | Ya |
| Pengumuman — daftar | `/admin/announcements` | Ya | Ya |
| Pengumuman — tambah | `/admin/announcements/create` | Ya | Ya |
| Pengumuman — ubah | `/admin/announcements/{id}/edit` | Ya | Ya |
| Program studi | `/admin/study-programs` | Ya | 403 |
| Fasilitas | `/admin/facilities` | Ya | 403 |
| Pelatihan bahari | `/admin/maritime-courses` | Ya | 403 |
| Jadwal kapal latih | `/admin/training-ship-schedules` | Ya | 403 |
| Pengaturan situs | `/admin/settings` | Ya | 403 |
| Manajemen pengguna | `/admin/users` | Ya | 403 |

Catatan: for URL `/admin/{modul}/{id}` gunakan metode resource standar Laravel (`index`, `create`, `store`, `edit`, `update`, `destroy`). Aksi `destroy` hanya menerima `DELETE` dan tidak tersedia lewat `GET`.

---

## 5. Fitur Publik

### 5.1 Beranda (`/`)
- **Hero**: judul utama, subjudul singkat, gambar latar, dan tombol aksi menuju bagian penting (mis. Program Studi / Pelatihan Bahari).
- **Sambutan rektor**: nama rektor, foto, dan kutipan sambutan (sumber: `settings`).
- **Berita terbaru**: 3 berita terbaru dengan judul, tanggal, dan gambar sampul; tautan "Lihat semua".
- **Pengumuman terbaru**: 3 pengumuman terbaru; tautan "Lihat semua".

### 5.2 Berita
- **Daftar** (`/berita`): paginasi (default 9 per halaman), urut `published_at` terbaru; hanya berita berstatus terbit yang tampil.
- **Detail** (`/berita/{slug}`): judul, tanggal terbit, penulis, gambar sampul, isi; berita terbaru lain sebagai tautan. Slug tidak ditemukan → 404.
- Judul dan ringkasan tampil rapi di 360 px (tanpa overflow).

### 5.3 Pengumuman
- **Daftar** (`/pengumuman`): paginasi (default 10 per halaman), urut terbaru.
- **Detail** (`/pengumuman/{slug}`): judul, tanggal, isi, kategori/prioritas bila ada. Slug tidak ditemukan → 404.

### 5.4 Visi & Misi (`/visi-misi`)
- Menampilkan visi dan butir-butir misi dari `settings` (kunci `visi`, `misi`). Konten dikelola admin.

### 5.5 Program Studi (`/program-studi`)
- Daftar program studi aktif: nama, jenjang, fakultas, deskripsi singkat, dan tautan eksternal bila ada.
- Urut berdasarkan kolom `sort_order`.

### 5.6 Fasilitas (`/fasilitas`)
- Daftar fasilitas aktif: nama, deskripsi, gambar (dari storage), dan urutan `sort_order`.

### 5.7 Pelatihan Bahari
- **Daftar** (`/pelatihan-bahari`): kartu pelatihan berisi nama, ringkasan, durasi, dan status aktif; paginasi (default 9).
- **Detail** (`/pelatihan-bahari/{slug}`): deskripsi lengkap, durasi, persyaratan, dan daftar jadwal kapal latih milik pelatihan tersebut.

### 5.8 Jadwal Kapal Latih
- **Daftar** (`/jadwal-kapal-latih`):
  - Menampilkan nama kapal, pelatihan terkait, tanggal mulai–selesai, dan status.
  - **Filter bulan**: pilih bulan (format `YYYY-MM`) untuk menyaring jadwal yang dimulai pada bulan tersebut; kosong = semua.
  - **Filter status**: `dijadwalkan`, `berlangsung`, `selesai`, `dibatalkan`; kosong = semua.
  - Filter dapat digabung; parameter tidak valid diabaikan/dianggap kosong dan tidak menimbulkan error.
  - Paginasi (default 10) dengan tautan yang mempertahankan parameter filter.
  - Bila tidak ada hasil, tampilkan keadaan kosong yang jelas.

### 5.9 Footer
- Nama dan alamat institusi, kontak (email, telepon), tautan cepat ke halaman publik utama, dan hak cipta tahun berjalan.

### 5.10 Perilaku umum
- Navigasi responsif dengan Alpine.js (menu lipat di mobile).
- Semua halaman publik memakai layout dan komponen Blade yang sama.
- Tanggal ditampilkan dalam format Indonesia yang mudah dibaca.

---

## 6. Fitur Admin

### 6.1 Autentikasi
- Login staf pada `/admin/login` menggunakan email dan kata sandi.
- Pengguna non-staf atau tidak login dialihkan ke halaman login saat mengakses `/admin/*`.
- Logout mengakhiri sesi.

### 6.2 Berita (admin & editor)
- CRUD penuh: daftar berpaginasi + pencarian judul, tambah, ubah, hapus.
- Kolom: judul, slug (diisi otomatis dari judul, dapat disunting; harus unik), ringkasan, isi, gambar sampul (opsional), status (`draft`/`published`), `published_at`.
- Editor tidak dapat mengakses modul selain berita dan pengumuman.

### 6.3 Pengumuman (admin & editor)
- CRUD penuh: daftar berpaginasi, tambah, ubah, hapus.
- Kolom: judul, slug unik, isi, status (`draft`/`published`), `published_at`, opsional prioritas (`normal`/`penting`).

### 6.4 Program Studi (admin)
- CRUD `study_programs`: nama, slug unik, jenjang, fakultas, deskripsi, `is_active`, `sort_order`.

### 6.5 Fasilitas (admin)
- CRUD `facilities`: nama, slug unik, deskripsi, gambar, `is_active`, `sort_order`.

### 6.6 Pelatihan Bahari (admin)
- CRUD `maritime_courses`: nama, slug unik, ringkasan, deskripsi, durasi (hari), persyaratan, gambar, `is_active`.

### 6.7 Jadwal Kapal Latih (admin)
- CRUD `training_ship_schedules`: pilih pelatihan (`maritime_course_id`), nama kapal, tanggal mulai, tanggal selesai, status, catatan.
- Validasi bahwa `end_date` tidak lebih awal dari `start_date`.

### 6.8 Pengaturan Situs (admin)
- Form untuk mengubah konten beranda dan profil: judul hero, subjudul hero, nama rektor, sambutan rektor, foto rektor, visi, misi, alamat, email, telepon, dan tautan media sosial.
- Disimpan sebagai pasangan `key`–`value` di `settings`.

### 6.9 Manajemen Pengguna (admin)
- Daftar berpaginasi pengguna staf, tambah pengguna (nama, email, kata sandi, peran), ubah peran/data, hapus pengguna (tidak dapat menghapus akun sendiri).
- Editor yang mengakses `/admin/users` (dan aksi turunannya) mendapat **HTTP 403**.

### 6.10 Dasbor
- Ringkasan jumlah berita, pengumuman, pelatihan, dan jadwal mendatang.

---

## 7. Tabel Hak Akses

Keterangan: ✅ = diizinkan, ❌ = ditolak 403, 🔒 = diarahkan ke login bila belum masuk.

| Kemampuan | Tamu | Editor | Admin |
| --- | --- | --- | --- |
| Melihat semua halaman publik | ✅ | ✅ | ✅ |
| Login panel admin | 🔒 | ✅ | ✅ |
| Dasbor admin | ❌ | ✅ | ✅ |
| CRUD Berita (`posts`) | ❌ | ✅ | ✅ |
| CRUD Pengumuman (`announcements`) | ❌ | ✅ | ✅ |
| CRUD Program Studi | ❌ | ❌ | ✅ |
| CRUD Fasilitas | ❌ | ❌ | ✅ |
| CRUD Pelatihan Bahari | ❌ | ❌ | ✅ |
| CRUD Jadwal Kapal Latih | ❌ | ❌ | ✅ |
| Mengubah Pengaturan Situs | ❌ | ❌ | ✅ |
| Manajemen Pengguna (`/admin/users`) | ❌ | ❌ | ✅ |
| Menghapus akun sendiri | ❌ | ❌ | ❌ |

Aturan penegakan:
- Otorisasi diperiksa di sisi server (middleware peran dan/atau policy), bukan hanya menyembunyikan tautan di tampilan.
- Respons untuk akses terlarang adalah halaman 403, bukan redirect diam-diam.

---

## 8. Rancangan Data

Semua tabel memakai primary key `id` (big integer auto-increment) kecuali disebut lain. Kolom `created_at` dan `updated_at` (timestamp, nullable) ada di semua tabel.

### 8.1 `users` (sudah ada, ditambah kolom peran)

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| name | varchar(255) | tidak | Nama pengguna |
| email | varchar(255) | tidak | Unik |
| password | varchar(255) | tidak | Hash kata sandi |
| role | varchar(20) | tidak | `admin` / `editor`, default `editor` |
| remember_token | varchar(100) | ya | Bawaan Laravel |
| created_at, updated_at | timestamp | ya | |

### 8.2 `posts` (berita)

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| user_id | bigint unsigned | tidak | FK → `users.id` (penulis), on delete restrict |
| title | varchar(255) | tidak | Judul |
| slug | varchar(255) | tidak | Unik |
| excerpt | text | ya | Ringkasan |
| body | longtext | tidak | Isi berita |
| cover_image | varchar(255) | ya | Path di storage |
| status | varchar(20) | tidak | `draft` / `published`, default `draft` |
| published_at | timestamp | ya | Tanggal terbit |
| created_at, updated_at | timestamp | ya | |

Indeks: unique `slug`, index `(status, published_at)`.

### 8.3 `announcements` (pengumuman)

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| user_id | bigint unsigned | tidak | FK → `users.id` (penulis) |
| title | varchar(255) | tidak | Judul |
| slug | varchar(255) | tidak | Unik |
| body | longtext | tidak | Isi pengumuman |
| priority | varchar(20) | tidak | `normal` / `penting`, default `normal` |
| status | varchar(20) | tidak | `draft` / `published`, default `draft` |
| published_at | timestamp | ya | Tanggal terbit |
| created_at, updated_at | timestamp | ya | |

Indeks: unique `slug`, index `(status, published_at)`.

### 8.4 `study_programs`

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| name | varchar(255) | tidak | Nama program studi |
| slug | varchar(255) | tidak | Unik |
| degree | varchar(20) | tidak | Jenjang: `D3`, `S1`, `S2` |
| faculty | varchar(255) | tidak | Fakultas |
| description | text | ya | Deskripsi |
| is_active | boolean | tidak | default `true` |
| sort_order | integer | tidak | default `0` |
| created_at, updated_at | timestamp | ya | |

### 8.5 `facilities`

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| name | varchar(255) | tidak | Nama fasilitas |
| slug | varchar(255) | tidak | Unik |
| description | text | ya | Deskripsi |
| image | varchar(255) | ya | Path di storage |
| is_active | boolean | tidak | default `true` |
| sort_order | integer | tidak | default `0` |
| created_at, updated_at | timestamp | ya | |

### 8.6 `settings`

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| key | varchar(100) | tidak | Unik, mis. `hero_title`, `rector_name`, `visi`, `misi`, `address` |
| value | text | ya | Nilai pengaturan |
| created_at, updated_at | timestamp | ya | |

### 8.7 `maritime_courses` (pelatihan bahari)

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| name | varchar(255) | tidak | Nama pelatihan |
| slug | varchar(255) | tidak | Unik |
| summary | text | ya | Ringkasan |
| description | longtext | tidak | Deskripsi lengkap |
| duration_days | integer | ya | Durasi dalam hari, ≥ 1 |
| requirements | text | ya | Persyaratan peserta |
| image | varchar(255) | ya | Path di storage |
| is_active | boolean | tidak | default `true` |
| created_at, updated_at | timestamp | ya | |

### 8.8 `training_ship_schedules` (jadwal kapal latih)

| Kolom | Tipe | Null | Keterangan |
| --- | --- | --- | --- |
| id | bigint unsigned | tidak | Primary key |
| maritime_course_id | bigint unsigned | tidak | FK → `maritime_courses.id`, on delete cascade |
| ship_name | varchar(255) | tidak | Nama kapal latih |
| start_date | date | tidak | Tanggal mulai |
| end_date | date | tidak | Tanggal selesai, ≥ `start_date` |
| status | varchar(20) | tidak | `dijadwalkan` / `berlangsung` / `selesai` / `dibatalkan` |
| notes | text | ya | Catatan tambahan |
| created_at, updated_at | timestamp | ya | |

Indeks: index `(start_date, status)`, index `maritime_course_id`.

### 8.9 Relasi

```
users (1) ──< posts (N)                 [posts.user_id]
users (1) ──< announcements (N)         [announcements.user_id]
maritime_courses (1) ──< training_ship_schedules (N)   [training_ship_schedules.maritime_course_id]
```

- Satu `maritime_course` memiliki banyak `training_ship_schedules`; setiap jadwal wajib terhubung ke tepat satu pelatihan.
- Menghapus pelatihan akan menghapus jadwal terkait (cascade) dan admin diberi peringatan sebelum menghapus.
- Berita/pengumuman yang penulisnya akan dihapus tidak boleh yatim: penghapusan pengguna ditolak bila masih memiliki konten, atau konten dialihkan ke admin lain (keputusan implementasi: tolak dengan pesan jelas).

---

## 9. Aturan Validasi

Semua validasi dijalankan di server (Form Request Laravel). Validasi sisi klien hanya pelengkap.

### 9.1 Aturan umum

- Slug dibentuk dari judul (huruf kecil, tanda hubung) bila kosong; selalu diperiksa unik. Saat mengubah data, slug milik record yang sama diabaikan pada aturan unik.
- Semua field teks dibersihkan dari spasi berlebih di awal/akhir.
- String dengan batas panjang divalidasi `max` sesuai kolom.
- Nilai status/peran hanya boleh dari daftar yang diizinkan (gunakan aturan `in:`).
- Pesan kesalahan ditampilkan di dekat field terkait dan input sebelumnya dipertahankan.

### 9.2 Berita (`posts`)

| Field | Aturan |
| --- | --- |
| title | wajib, string, max 255 |
| slug | opsional (diisi otomatis), string, max 255, regex `^[a-z0-9]+(?:-[a-z0-9]+)*$`, unik di `posts` |
| excerpt | opsional, string, max 1000 |
| body | wajib, string |
| cover_image | opsional, gambar (jpg/jpeg/png/webp), max 2 MB |
| status | wajib, `in:draft,published` |
| published_at | opsional, date; wajib bila status `published` |

### 9.3 Pengumuman (`announcements`)

| Field | Aturan |
| --- | --- |
| title | wajib, string, max 255 |
| slug | opsional, string, max 255, regex slug, unik di `announcements` |
| body | wajib, string |
| priority | wajib, `in:normal,penting` |
| status | wajib, `in:draft,published` |
| published_at | opsional, date; wajib bila status `published` |

### 9.4 Program studi (`study_programs`)

| Field | Aturan |
| --- | --- |
| name | wajib, string, max 255 |
| slug | opsional, string, max 255, regex slug, unik di `study_programs` |
| degree | wajib, `in:D3,S1,S2` |
| faculty | wajib, string, max 255 |
| description | opsional, string |
| is_active | boolean |
| sort_order | integer, min 0 |

### 9.5 Fasilitas (`facilities`)

| Field | Aturan |
| --- | --- |
| name | wajib, string, max 255 |
| slug | opsional, string, max 255, regex slug, unik di `facilities` |
| description | opsional, string |
| image | opsional, gambar (jpg/jpeg/png/webp), max 2 MB |
| is_active | boolean |
| sort_order | integer, min 0 |

### 9.6 Pelatihan bahari (`maritime_courses`)

| Field | Aturan |
| --- | --- |
| name | wajib, string, max 255 |
| slug | opsional, string, max 255, regex slug, unik di `maritime_courses` |
| summary | opsional, string, max 1000 |
| description | wajib, string |
| duration_days | opsional, integer, min 1, max 365 |
| requirements | opsional, string |
| image | opsional, gambar (jpg/jpeg/png/webp), max 2 MB |
| is_active | boolean |

### 9.7 Jadwal kapal latih (`training_ship_schedules`)

| Field | Aturan |
| --- | --- |
| maritime_course_id | wajib, integer, `exists:maritime_courses,id` |
| ship_name | wajib, string, max 255 |
| start_date | wajib, date |
| end_date | wajib, date, `after_or_equal:start_date` |
| status | wajib, `in:dijadwalkan,berlangsung,selesai,dibatalkan` |
| notes | opsional, string, max 1000 |

### 9.8 Pengaturan situs

| Field | Aturan |
| --- | --- |
| hero_title, hero_subtitle | wajib, string, max 255 |
| rector_name | wajib, string, max 255 |
| rector_welcome | wajib, string |
| rector_photo | opsional, gambar, max 2 MB |
| visi | wajib, string |
| misi | wajib, string (satu butir per baris) |
| address | wajib, string, max 500 |
| email | wajib, email, max 255 |
| phone | wajib, string, max 30 |
| social_* | opsional, url, max 255 |

### 9.9 Pengguna (admin)

| Field | Aturan |
| --- | --- |
| name | wajib, string, max 255 |
| email | wajib, email, max 255, unik di `users` |
| password | wajib saat tambah, `confirmed`, min 8; opsional saat ubah |
| role | wajib, `in:admin,editor` |

### 9.10 Filter publik

| Parameter | Aturan |
| --- | --- |
| `month` (jadwal) | opsional, cocok pola `^\d{4}-(0[1-9]|1[0-2])$`; jika tidak valid dianggap kosong |
| `status` (jadwal) | opsional, `in:dijadwalkan,berlangsung,selesai,dibatalkan`; jika tidak valid dianggap kosong |
| `q` (pencarian admin) | opsional, string, max 100 |
| `page` | integer ≥ 1; nilai tidak valid jatuh ke halaman 1 |

### 9.11 Paginasi

- Halaman publik: berita 9/halaman, pengumuman 10/halaman, pelatihan 9/halaman, jadwal 10/halaman.
- Halaman admin: 15/halaman untuk semua daftar.
- Tautan paginasi mempertahankan query string filter yang aktif.

---

## 10. Kebutuhan Non-Fungsional

- **Responsif**: diuji pada lebar 360 px dan 1366 px. Tidak boleh ada scroll horizontal; tombol dan tautan cukup besar untuk disentuh; tabel admin dapat digulir horizontal di layar sempit.
- **Keamanan**: autentikasi sesi Laravel, password di-hash, proteksi CSRF, escaping Blade, otorisasi server-side, validasi unggahan berkas (MIME + ukuran).
- **Keterlihatan (SEO) dasar**: `<title>` dan meta description per halaman, URL slug yang ramah.
- **Kinerja**: query daftar memakai eager loading relasi yang ditampilkan untuk menghindari N+1.
- **Portabilitas**: migrasi dan query berjalan di MySQL maupun PostgreSQL.

---

## 11. Strategi Pengujian (Feature Test)

Minimal 5 feature test yang wajib ada:

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Tamu mengakses beranda dan daftar berita | 200, konten tampil |
| 2 | Tamu membuka detail berita dengan slug tidak ada | 404 |
| 3 | Admin membuat berita dengan data valid | Tersimpan di `posts`, slug unik terbentuk |
| 4 | Editor mengakses `/admin/users` | **403** |
| 5 | Editor membuat pengumuman | Tersimpan di `announcements` |
| 6 | Tamu mengakses `/admin/posts` | Dialihkan ke login |
| 7 | Filter jadwal berdasarkan bulan dan status | Hanya jadwal yang cocok yang tampil |
| 8 | Validasi: jadwal dengan `end_date` sebelum `start_date` | Gagal validasi, tidak tersimpan |
| 9 | Validasi: slug duplikat ditolak | Gagal validasi |
| 10 | Editor mengakses `/admin/settings` | **403** |

---

## 12. Kriteria Selesai (Definition of Done)

### Halaman publik
- [ ] Beranda menampilkan hero, sambutan rektor, berita terbaru, dan pengumuman terbaru dari data dinamis.
- [ ] `/berita` dan `/berita/{slug}` berfungsi, berpaginasi, dan mengembalikan 404 untuk slug tak dikenal.
- [ ] `/pengumuman` dan `/pengumuman/{slug}` berfungsi, berpaginasi, dan mengembalikan 404 untuk slug tak dikenal.
- [ ] `/visi-misi` menampilkan visi dan misi dari `settings`.
- [ ] `/program-studi` menampilkan program studi aktif terurut `sort_order`.
- [ ] `/fasilitas` menampilkan fasilitas aktif terurut `sort_order`.
- [ ] `/pelatihan-bahari` dan `/pelatihan-bahari/{slug}` berfungsi; detail menampilkan jadwal terkait.
- [ ] `/jadwal-kapal-latih` mendukung filter bulan dan status yang dapat digabung, mempertahankan filter pada paginasi, dan menampilkan keadaan kosong yang jelas.
- [ ] Footer tampil konsisten di semua halaman publik.

### Autentikasi dan hak akses
- [ ] Login dan logout staf berfungsi.
- [ ] Tamu yang mengakses `/admin/*` dialihkan ke halaman login.
- [ ] Admin dapat mengakses semua modul admin.
- [ ] Editor hanya dapat CRUD berita dan pengumuman.
- [ ] Editor mendapat 403 pada program studi, fasilitas, pelatihan bahari, jadwal kapal latih, pengaturan, dan manajemen pengguna (termasuk `/admin/users`).
- [ ] Admin tidak dapat menghapus akunnya sendiri.

### CRUD admin
- [ ] CRUD berita, pengumuman, program studi, fasilitas, pelatihan bahari, dan jadwal kapal latih berfungsi penuh.
- [ ] Pengaturan situs dapat diubah admin dan perubahannya tampil di halaman publik.
- [ ] Manajemen pengguna (tambah, ubah, hapus, atur peran) berfungsi.

### Data dan validasi
- [ ] Semua tabel pada Bagian 8 dibuat melalui migrasi dan berjalan di MySQL lokal.
- [ ] Relasi `maritime_courses` → `training_ship_schedules` berfungsi (satu pelatihan banyak jadwal).
- [ ] Semua aturan validasi Bagian 9 diterapkan di server.
- [ ] Slug unik pada semua konten publik (berita, pengumuman, program studi, fasilitas, pelatihan bahari).
- [ ] Semua daftar publik dan admin berpaginasi.

### Kualitas dan pengujian
- [ ] Minimal 5 feature test lulus, termasuk editor ditolak 403 pada manajemen pengguna.
- [ ] Halaman publik dan admin rapi pada lebar 360 px tanpa scroll horizontal.
- [ ] Halaman publik dan admin rapi pada lebar 1366 px.
- [ ] Tidak ada error konsol di halaman utama.

### Kesiapan produksi
- [ ] Migrasi dan query dapat dijalankan di PostgreSQL Supabase.
- [ ] Berkas unggahan menggunakan abstraksi disk sehingga dapat dipindahkan ke Supabase Storage.
- [ ] Aplikasi dapat di-deploy dan berjalan di Vercel dengan konfigurasi lingkungan produksi.

---

## 13. Di Luar Cakupan

Hal-hal berikut tidak dikerjakan pada versi ini:

- Pendaftaran mahasiswa baru, formulir pendaftaran pelatihan, dan pembayaran daring.
- Akun publik untuk pengunjung, komentar, atau sistem umpan balik.
- Pencarian global lintas konten publik dan fitur multi-bahasa.
- Manajemen media terpusat (pustaka unggahan dengan antarmuka khusus); unggahan dilakukan langsung per form.
- Integrasi kalender eksternal, notifikasi email, atau broadcast pengumuman.
- Role tambahan selain admin dan editor, serta izin granular per pengguna.
- API publik/JSON resmi untuk pihak ketiga.
- Import/ekspor data massal (CSV/Excel).
- Pemantauan, analitik, dan audit log rinci.
- Optimasi lanjutan seperti CDN gambar, pencarian teks penuh, atau cache berlapis.
