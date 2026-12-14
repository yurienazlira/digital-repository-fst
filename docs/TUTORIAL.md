# Tutorial Implementasi Digital Repository FST UIN Jakarta

Modul tutorial untuk memahami, menjalankan, dan mengembangkan aplikasi **Digital Repository FST UIN Jakarta** (Laravel 13, PHP 8.5, Blade + CSS statis).

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Kebutuhan Sistem](#2-kebutuhan-sistem)
3. [Persiapan dan Instalasi](#3-persiapan-dan-instalasi)
4. [Struktur Proyek](#4-struktur-proyek)
5. [Desain Basis Data](#5-desain-basis-data)
6. [Migrations dan Models](#6-migrations-dan-models)
7. [Autentikasi dan Role](#7-autentikasi-dan-role)
8. [Registrasi Mahasiswa](#8-registrasi-mahasiswa)
9. [Upload Dokumen](#9-upload-dokumen)
10. [CRUD Dokumen](#10-crud-dokumen)
11. [Pencarian dan Filter](#11-pencarian-dan-filter)
12. [Preview dan Download PDF](#12-preview-dan-download-pdf)
13. [Moderasi Dokumen](#13-moderasi-dokumen)
14. [Bookmark dan Riwayat Membaca](#14-bookmark-dan-riwayat-membaca)
15. [Language Switcher](#15-language-switcher)
16. [Statistik Repository](#16-statistik-repository)
17. [Pengujian](#17-pengujian)
18. [Menjalankan dan Demonstrasi](#18-menjalankan-demonstrasi)

---

## 1. Pendahuluan

Digital Repository FST UIN Jakarta adalah aplikasi repository karya ilmiah untuk sivitas akademika Fakultas Sains dan Teknologi UIN Syarif Hidayatullah Jakarta. Aplikasi menyimpan PDF beserta metadata, memoderasi dokumen, lalu mempublikasikan dokumen yang disetujui.

### 1.1 Tujuan aplikasi

- Menyediakan akses terbuka terhadap skripsi, jurnal, penelitian, artikel, dan laporan ilmiah yang telah disetujui.
- Menyimpan karya ilmiah secara terpusat dengan metadata dan penulis yang lengkap.
- Menyediakan alur moderasi agar hanya dokumen layak yang tampil publik.
- Memberikan fitur personal: dokumen favorit dan riwayat membaca.
- Menyediakan antarmuka dua bahasa (Indonesia dan Inggris).

### 1.2 Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13.44 |
| Bahasa | PHP 8.5 |
| Tampilan | Blade + CSS statis (`public/css`) |
| Basis data | SQLite (default) / MySQL / PostgreSQL |
| Pengujian | PHPUnit 12 |
| PDF | Disimpan di disk `local`, disajikan melalui controller |

> Catatan: proyek **tidak** memakai framework frontend tambahan. Seluruh CSS berada di `public/css` dan tidak membutuhkan build Vite untuk berjalan.

### 1.3 Aktor dan peran

| Role | Kemampuan utama |
|---|---|
| Admin | Moderasi dokumen, manajemen pengguna, mengelola seluruh dokumen. |
| Dosen | Unggah, edit, hapus dokumen miliknya; melihat dokumen approved. |
| Mahasiswa | Unggah, edit, hapus dokumen miliknya; melihat dokumen approved. |
| Staff | Dashboard umum tanpa akses dokumen. |
| Publik | Cari, baca, pratinjau, dan unduh dokumen approved. |

---

## 2. Kebutuhan Sistem

- PHP **8.3+** (proyek diuji pada PHP 8.5.13).
- Composer 2.
- SQLite (default), MySQL, atau PostgreSQL.
- Node.js/NPM **opsional** — hanya jika ingin memakai Vite. Aplikasi berjalan tanpa `npm install`.
- Ekstensi PHP: `pdo`, `pdo_sqlite` atau `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`.

Periksa versi:

```bash
php -v
composer --version
```

---

## 3. Persiapan dan Instalasi

### 3.1 Clone dan dependency

```bash
composer install
copy .env.example .env      # Windows
cp .env.example .env        # Linux/macOS
php artisan key:generate
```

### 3.2 Konfigurasi database

SQLite (default):

```env
DB_CONNECTION=sqlite
# DB_DATABASE=/path/absolut/database/database.sqlite
```

Jika file database belum ada, buat lalu jalankan migration:

```bash
php artisan migrate --seed
```

> **Penting:** jangan menjalankan `migrate:fresh` pada database yang sudah berisi data. Gunakan `php artisan migrate` untuk menerapkan migration baru.

### 3.3 Akun admin awal

Seeder admin membaca password dari environment:

```env
ADMIN_PASSWORD=password_aman_anda
```

Jalankan:

```bash
php artisan db:seed --class=UserAdminSeeder
```

Email admin: `admin@fst.uinjkt.ac.id`.

### 3.4 Menjalankan server

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### 3.5 Konfigurasi bahasa

`.env.example` memakai `APP_LOCALE=id` dan `APP_FALLBACK_LOCALE=id`. Middleware `SetLocale` membaca pilihan bahasa dari session dan default ke `id`, sehingga aplikasi tampil berbahasa Indonesia pada kunjungan pertama.

---

## 4. Struktur Proyek

```
app/
  Http/
    Controllers/
      Auth/LoginController.php
      Auth/RegisterController.php
      Admin/DocumentModerationController.php
      Admin/UserManagementController.php
      BookmarkController.php
      DashboardController.php
      DocumentController.php
      HomeController.php
      LocaleController.php
      ReadingHistoryController.php
      RepositoryController.php
    Middleware/SetLocale.php
  Models/
    Announcement.php  Author.php  Bookmark.php  Category.php
    Document.php  DocumentAuthor.php  DocumentView.php  DownloadLog.php
    ProgramStudi.php  User.php
  Policies/DocumentPolicy.php
database/
  migrations/
  seeders/
  factories/
lang/
  id/ui.php
  en/ui.php
public/css/
  app.css  repository.css  library.css  documents.css  panel.css  users.css
resources/views/
  home.blade.php
  layouts/            app, auth, panel
  partials/           navbar, footer, alerts, pagination, bookmark-button
  repository/         index, show, categories, category, program-studis,
                      program-studi, statistics, about, guide
  documents/          index, create, edit, show, partials
  admin/              documents/moderation, users
  auth/               login, register
  bookmarks/          index
  history/            index
routes/web.php
tests/Feature/
```

Alur request umum:

```
Route → Middleware (auth/role/locale) → Controller → Model/Eloquent → Blade View
```

---

## 5. Desain Basis Data

### 5.1 Relasi utama

```
users 1 ──── * documents (uploaded_by)
users 1 ──── * bookmarks * ──── 1 documents
users 1 ──── * document_views * ──── 1 documents
users 1 ──── * download_logs * ──── 1 documents
categories 1 ──── * documents
program_studis 1 ──── * documents
documents * ──── * authors  (pivot document_authors + peran)
```

### 5.2 Tabel `users`

Kolom tambahan di atas tabel bawaan Laravel:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `role` | string(20) | `admin`, `dosen`, `mahasiswa`, `staff`. |
| `nim_nip` | string(30), nullable | Identitas akademik. |
| `program_studi_id` | FK nullable | `nullOnDelete`. |
| `avatar` | string(500), nullable | Path avatar. |

### 5.3 Tabel `documents`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `judul` | string(500) | Judul dokumen. |
| `slug` | string(520), unique | URL publik. |
| `abstrak`, `kata_kunci` | text/string | Metadata. |
| `category_id`, `program_studi_id` | FK | Wajib, `restrictOnDelete`. |
| `tahun_terbit` | unsignedSmallInteger | Tahun publikasi. |
| `bahasa` | string(20) | `indonesia`, `inggris`, `arab`, `lainnya`. |
| `halaman`, `isbn_issn`, `penerbit`, `volume`, `nomor`, `doi` | nullable | Metadata opsional. |
| `file_path`, `file_size`, `cover_path` | — | Lokasi dan ukuran PDF. |
| `status` | string(20), index | `draft`, `pending`, `approved`, `rejected`. |
| `view_count`, `download_count` | unsignedInteger | Counter denormalisasi. |
| `uploaded_by` | FK | `restrictOnDelete`. |
| `approved_by`, `approved_at`, `rejected_reason` | nullable | Jejak moderasi. |
| `deleted_at` | timestamp | Soft delete. |

### 5.4 Tabel `authors` dan `document_authors`

`authors` menyimpan identitas penulis (boleh tanpa akun): `user_id` nullable, `nama`, `email`, `nim_nip`, `jenis`, `program_studi_id`, `instansi`.

Pivot `document_authors` menyimpan `document_id`, `author_id`, `peran` (`utama`, `pendamping`, `pembimbing`, `penguji`), dan `urutan`.

### 5.5 Tabel `bookmarks`

| Kolom | Keterangan |
|---|---|
| `user_id` | FK `users`, cascade delete. |
| `document_id` | FK `documents`, cascade delete. |
| `unique(user_id, document_id)` | Mencegah duplikasi favorit. |

### 5.6 Tabel `document_views`

`document_id`, `user_id` (nullable), `ip_address`, `created_at`. Index komposit `(document_id, ip_address, created_at)` mempercepat deduplikasi kunjungan.

### 5.7 Tabel `download_logs`

Mencatat `document_id`, `user_id` (nullable), `ip_address`, `user_agent`, `created_at`.

---

## 6. Migrations dan Models

### 6.1 Menambah migration baru

Selalu buat migration baru, jangan mengubah migration yang sudah dijalankan:

```bash
php artisan make:migration create_bookmarks_table --no-interaction
```

Contoh isi (sudah diterapkan pada proyek):

```php
Schema::create('bookmarks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
    $table->timestamps();
    $table->unique(['user_id', 'document_id']);
});
```

Terapkan:

```bash
php artisan migrate
```

### 6.2 Model `Document`

Poin penting:

- `$fillable` membatasi mass assignment.
- Scope `approved()` memfilter status `approved`.
- `recordView()` mencatat kunjungan:
  - Tamu: deduplikasi per IP dalam 24 jam.
  - User login: deduplikasi per `user_id` + `document_id`; kunjungan ulang memperbarui `created_at`.
- `recordDownload()` mencatat log unduhan dan menaikkan `download_count`.
- Relasi: `category`, `programStudi`, `uploader`, `approver`, `authors`, `bookmarks`, `views`, `downloads`.
- `isBookmarkedBy(?User $user)` untuk tombol favorit.
- Soft delete + `deleting` handler membersihkan pivot dan PDF yang tidak lagi dipakai.

### 6.3 Model `User`

- `ROLE_LABELS`, `roleLabel()`, `isAdmin()`, `isDosen()`, `isMahasiswa()`, `isStaff()`.
- Relasi `programStudi`, `documents`, `bookmarks`, `documentViews`.

### 6.4 Model `Bookmark`

- `$fillable = ['user_id', 'document_id']`.
- Relasi `user()` dan `document()`.

---

## 7. Autentikasi dan Role

### 7.1 Login

`Auth\LoginController` memvalidasi email/password, meregenerasi session, lalu mengarahkan sesuai role:

| Role | Redirect |
|---|---|
| Admin | `admin.dashboard` |
| Dosen | `dosen.dashboard` |
| Mahasiswa | `mahasiswa.dashboard` |
| Staff | `dashboard` |

Route login memakai throttle untuk mencegah brute force.

### 7.2 Proteksi route

Route privat memakai middleware `auth`; route admin memakai middleware role. Otorisasi per dokumen memakai `DocumentPolicy`:

```php
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...)->name('dashboard');
    Route::resource('documents', DocumentController::class);
    Route::get('/bookmarks', ...)->name('bookmarks.index');
    Route::get('/history', ...)->name('history.index');
});
```

### 7.3 Policy dokumen

| Aksi | Aturan |
|---|---|
| `view` | Approved untuk publik; pending/rejected hanya pemilik/admin. |
| `create` | Dosen dan mahasiswa. |
| `update` | Pemilik saat draft/rejected, atau admin. |
| `delete` | Pemilik saat draft/rejected, atau admin. |

---

## 8. Registrasi Mahasiswa

Registrasi publik hanya membuat akun **mahasiswa**. Role tidak diambil dari input.

### 8.1 Route

```php
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});
```

### 8.2 Validasi (`RegisterRequest`)

- `name` wajib, maksimal 255 karakter.
- `email` wajib, format email, unik di tabel `users`.
- `program_studi_id` wajib dan harus program studi aktif.
- `password` minimal 8 karakter dan harus dikonfirmasi.
- `role` diabaikan; controller memaksa `mahasiswa`.

### 8.3 Alur

1. Guest membuka `/register` dari tautan navbar atau halaman login.
2. Form dikirim dengan CSRF.
3. Validasi gagal → kembali dengan pesan error yang jelas.
4. Validasi lolos → user dibuat, password di-hash, lalu langsung login.
5. Redirect ke dashboard mahasiswa.

### 8.4 Pengujian

`tests/Feature/RegisterTest.php` mencakup:

- Registrasi sukses dan langsung login.
- Email duplikat ditolak.
- Password lemah/tidak cocok ditolak.
- Percobaan eskalasi role tetap menjadi mahasiswa.
- User login tidak dapat membuka halaman register.

---

## 9. Upload Dokumen

### 9.1 Hak akses

Hanya dosen dan mahasiswa yang dapat membuka form upload. Admin tidak mengunggah, tetapi memoderasi.

### 9.2 Form

`resources/views/documents/partials/form.blade.php` terdiri dari empat bagian:

1. Informasi utama: judul, abstrak, kata kunci, kategori, prodi, tahun, bahasa, halaman.
2. Informasi publikasi: ISBN/ISSN, penerbit, volume, nomor, DOI.
3. Informasi penulis: minimal satu penulis, maksimal 20, dengan jenis dan peran.
4. File PDF: wajib saat membuat, opsional saat edit.

### 9.3 Validasi upload

- `judul`: wajib, maksimal 500 karakter.
- `category_id`, `program_studi_id`: wajib, harus ada.
- `tahun_terbit`: 1900 sampai tahun berjalan.
- `file`: `mimes:pdf`, `mimetypes:application/pdf`, `extensions:pdf`, maksimal 20 MB (20480 KB).
- `authors`: array wajib; setiap `nama`, `jenis`, dan `peran` divalidasi.
- Metadata opsional dibatasi panjangnya.

### 9.4 Penyimpanan file

File disimpan di disk `local` (folder `storage/app/private/documents`), bukan `public`, sehingga tidak dapat diakses langsung lewat URL. Nama file dibuat unik. Setelah file tersimpan dan database berhasil dibuat, barulah response sukses dikirim.

### 9.5 Status awal

Semua dokumen baru berstatus `pending` dan menunggu moderasi admin.

---

## 10. CRUD Dokumen

### 10.1 Read

- `documents.index` menampilkan dokumen milik user; admin melihat seluruh dokumen.
- `documents.show` menampilkan detail, metadata, penulis, status, dan PDF.
- Repository publik menampilkan hanya dokumen `approved`.

### 10.2 Update

- Pemilik dapat mengedit dokumen `draft`/`rejected`.
- Admin dapat mengedit semua dokumen.
- Jika PDF diganti, file baru disimpan lalu file lama dihapus setelah update database berhasil.
- Dokumen `rejected` yang disimpan kembali berubah menjadi `pending` (resubmission).

### 10.3 Delete

Saat dokumen dihapus:

1. Policy `delete` diperiksa.
2. Pivot `document_authors` dilepas.
3. Author yang tidak dipakai dokumen lain dihapus.
4. Dokumen di-soft delete.
5. PDF dihapus hanya jika tidak direferensikan dokumen lain.
6. User mendapat notifikasi.

### 10.4 Status dokumen

```
Upload ──► pending ──► approved  (tampil publik)
                │
                └────► rejected ──► diperbaiki pemilik ──► pending
```

---

## 11. Pencarian dan Filter

### 11.1 Pencarian

Parameter `q` mencocokkan:

- `judul`
- `abstrak`
- `kata_kunci`
- nama penulis (`authors.nama`)

Gunakan `LIKE` dengan binding Eloquent:

```php
$query->where(function (Builder $query) use ($keyword): void {
    $query->where('judul', 'like', "%{$keyword}%")
        ->orWhere('abstrak', 'like', "%{$keyword}%")
        ->orWhere('kata_kunci', 'like', "%{$keyword}%")
        ->orWhereHas('authors', fn (Builder $author) =>
            $author->where('nama', 'like', "%{$keyword}%"));
});
```

### 11.2 Filter

| Parameter | Nilai |
|---|---|
| `category` | slug kategori |
| `prodi` | kode program studi |
| `tahun` | tahun terbit |

Filter dapat dikombinasikan. Pagination memakai `withQueryString()` agar filter tidak hilang saat pindah halaman.

### 11.3 Halaman terkait

- `/repository` — daftar + pencarian + filter.
- `/koleksi` dan `/koleksi/{slug}` — per kategori.
- `/program-studi` dan `/program-studi/{kode}` — per program studi.
- `/search` — alias halaman repository.

---

## 12. Preview dan Download PDF

### 12.1 Preview

Route `repository.preview` memeriksa:

1. Dokumen berstatus `approved` (untuk route publik).
2. File benar-benar ada di disk `local`.
3. File adalah PDF.

Response memakai `Content-Disposition: inline` dan header keamanan:

```
X-Content-Type-Options: nosniff
Cache-Control: no-store
```

### 12.2 Download

Route `repository.download`:

1. Memeriksa status dan keberadaan file.
2. Mencatat `download_logs` dan menaikkan `download_count`.
3. Mengirim file dengan `Content-Disposition: attachment`.

Route privat `documents.preview` dan `documents.download` memakai policy agar pemilik/admin dapat memeriksa dokumen pending/rejected.

### 12.3 Keamanan file

- File tidak berada di `public/`.
- Nama file tidak dapat ditebak sembarangan.
- Tidak ada path traversal karena path berasal dari database.
- Header `nosniff` mencegah browser menebak tipe konten.

---

## 13. Moderasi Dokumen

### 13.1 Antrean

`/admin/documents/moderation` menampilkan dokumen `pending` dengan pagination, informasi pengunggah, kategori, prodi, tahun, dan tanggal unggah.

### 13.2 Halaman pemeriksaan

Admin melihat:

- Informasi utama dan publikasi.
- Daftar penulis.
- Abstrak dan kata kunci.
- Pratinjau PDF inline.
- Tombol **Setujui** dan form **Tolak**.

### 13.3 Approve

- Status berubah menjadi `approved`.
- `approved_by` dan `approved_at` diisi.
- Dokumen langsung tampil di repository publik.

### 13.4 Reject

- Alasan wajib, minimal 10 karakter, maksimal 2000 karakter.
- Status menjadi `rejected`.
- Alasan ditampilkan ke pemilik saat membuka detail/edit.

### 13.5 Resubmission

Pemilik memperbaiki metadata lalu menyimpan. Status kembali `pending` dan masuk antrean moderasi lagi.

---

## 14. Bookmark dan Riwayat Membaca

### 14.1 Bookmark (Dokumen Favorit)

- Hanya untuk user login.
- Tombol tersedia di kartu dokumen dan halaman detail.
- Hanya dokumen `approved` yang dapat disimpan.
- Route:
  - `GET /bookmarks` — daftar favorit dengan pagination.
  - `POST /bookmarks/{document}` — simpan.
  - `DELETE /bookmarks/{document}` — hapus.
- Duplikasi dicegah oleh unique constraint dan `firstOrCreate`.
- Favorit bersifat privat; user lain tidak dapat melihat daftar favorit pengguna lain.

### 14.2 Riwayat Membaca

- Route `GET /history` hanya untuk user login.
- Mencatat dokumen yang dibuka user melalui `recordView`.
- Deduplikasi per `user_id` + `document_id`; membuka ulang memperbarui waktu akses.
- Tamu tidak memiliki riwayat pribadi (log tamu disimpan tanpa `user_id`).
- Hanya dokumen `approved` yang ditampilkan.
- Urutan terbaru lebih dulu, dengan pagination.
- Menampilkan judul, penulis, kategori, prodi, dan waktu akses terakhir.

### 14.3 Pengujian

- `BookmarkTest`: redirect guest, tambah/hapus, tanpa duplikasi, dokumen non-approved ditolak, isolasi antar user.
- `ReadingHistoryTest`: redirect guest, pencatatan riwayat, privasi, tamu tanpa riwayat, dokumen non-approved dikecualikan, urutan dan deduplikasi.

---

## 15. Language Switcher

### 15.1 File terjemahan

- `lang/id/ui.php`
- `lang/en/ui.php`

Kunci dikelompokkan: `common`, `nav`, `footer`, `home`, `repository`, `document`, `categories`, `program_studis`, `statistics`, `about`, `guide`, `auth`, `dashboard`, `documents`, `moderation`, `bookmarks`, `history`, `pagination`, `users`, `validation`.

### 15.2 Middleware

`app/Http/Middleware/SetLocale.php` terdaftar pada grup `web` di `bootstrap/app.php`:

```php
$locale = $request->session()->get('locale', 'id');

if (! in_array($locale, ['id', 'en'], true)) {
    $locale = 'id';
}

app()->setLocale($locale);
```

### 15.3 Route dan controller

```php
Route::post('/language/{locale}', [LocaleController::class, 'update'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.update');
```

Controller menyimpan pilihan ke session lalu redirect kembali.

### 15.4 Tampilan

- Tombol **ID / EN** tersedia di topbar desktop dan menu mobile.
- `<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">` mengikuti locale.
- Konten akademik yang diunggah pengguna (judul, abstrak, nama penulis) **tidak diterjemahkan**.

### 15.5 Menambah bahasa baru

1. Buat `lang/{kode}/ui.php`.
2. Tambahkan kode ke `SetLocale::SUPPORTED_LOCALES` dan constraint route.
3. Tambahkan tombol di navbar.

---

## 16. Statistik Repository

Halaman `/statistik` menampilkan data nyata dari database:

- Total dokumen approved.
- Total kategori dan program studi.
- Total pengguna.
- Total kunjungan dan unduhan.
- Distribusi dokumen per kategori.
- Distribusi dokumen per program studi.
- Distribusi dokumen per tahun terbit.
- Dokumen paling banyak dibaca.
- Dokumen paling banyak diunduh.
- Jumlah unggahan per tahun.
- Jumlah pengguna per role.

Visualisasi memakai bar horizontal berbasis CSS (tanpa library chart), dengan lebar relatif terhadap nilai maksimum. Setiap bagian memiliki empty state.

Query contoh:

```php
$uploadYearStats = Document::approved()
    ->get(['created_at'])
    ->filter(fn (Document $document): bool => $document->created_at !== null)
    ->groupBy(fn (Document $document): string => $document->created_at->format('Y'))
    ->map(fn (Collection $documents): int => $documents->count())
    ->sortKeysDesc();
```

---

## 17. Pengujian

### 17.1 Menjalankan seluruh test

```bash
php artisan test
```

atau:

```bash
php artisan test --compact
```

### 17.2 Test tertentu

```bash
php artisan test tests/Feature/RegisterTest.php
php artisan test --filter=BookmarkTest
```

### 17.3 Cakupan penting

| File | Cakupan |
|---|---|
| `HomePageTest` | Homepage dinamis, statistik nyata, kata kunci populer. |
| `PublicRepositoryTest` | Akses publik, pencarian, filter, pagination, preview/download. |
| `PublicPagesTest` | Koleksi, prodi, statistik, tentang, panduan. |
| `RegisterTest` | Registrasi, duplikasi email, password, eskalasi role. |
| `LocalizationTest` | Default ID, switch EN, persistensi, kunci terjemahan lengkap. |
| `BookmarkTest` | Tambah/hapus, duplikasi, isolasi user, non-approved. |
| `ReadingHistoryTest` | Pencatatan, privasi, tamu, urutan, deduplikasi. |
| `DocumentCreateTest`, `DocumentEditTest`, `DocumentDeleteTest` | CRUD dan keamanan dokumen. |
| `DocumentStabilizationTest`, `ModerationTest`, `UserManagementTest` | Moderasi dan manajemen pengguna. |

### 17.4 Isolasi database

Test memakai SQLite `:memory:` dan `RefreshDatabase`, sehingga tidak menyentuh database lokal.

### 17.5 Format kode

```bash
vendor/bin/pint --dirty --format agent
```

---

## 18. Menjalankan dan Demonstrasi

### 18.1 Urutan menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=UserAdminSeeder
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### 18.2 Skenario demonstrasi

1. **Homepage** — statistik nyata, dokumen terbaru, kategori, kata kunci populer.
2. **Repository** — cari judul/penulis/kata kunci, kombinasi filter, pagination, detail, preview, download.
3. **Registrasi** — daftar akun mahasiswa baru, tunjukkan langsung login dan role mahasiswa.
4. **Login dan role** — mahasiswa, dosen, admin; tunjukkan proteksi `/admin`.
5. **Upload** — isi metadata, tambah penulis, unggah PDF, status pending.
6. **Moderasi** — admin menyetujui satu dokumen dan menolak satu dokumen dengan alasan.
7. **Edit/hapus** — perbaiki dokumen rejected, hapus dokumen draft/rejected.
8. **Bookmark** — simpan dokumen, buka halaman Favorit, hapus favorit.
9. **Riwayat** — buka beberapa dokumen, tunjukkan Riwayat Membaca terurut.
10. **Language switcher** — pindah ID → EN → ID, tunjukkan session bertahan.
11. **Statistik** — tunjukkan grafik per kategori, prodi, tahun, top dibaca, top diunduh, role.
12. **Keamanan** — akses langsung dokumen pending → 404, akses dokumen user lain → 403, akses `/documents` tanpa login → redirect.

### 18.3 Perintah penting

```bash
# Menjalankan aplikasi
php artisan serve

# Seluruh test
php artisan test

# Test tertentu
php artisan test --filter=PublicRepositoryTest

# Format kode
vendor/bin/pint --dirty

# Migration baru saja (tanpa menghapus data)
php artisan migrate
```

### 18.4 Troubleshooting

| Gejala | Solusi |
|---|---|
| Halaman 500 | Periksa `storage/logs/laravel.log` dan konfigurasi `.env`. |
| CSS tidak muncul | Pastikan file di `public/css` ada dan `APP_URL` benar. |
| Tidak bisa login | Pastikan akun ada dan password benar; cek `ADMIN_PASSWORD`. |
| Dokumen tidak muncul publik | Pastikan status `approved`. |
| PDF 404 | Pastikan file ada di `storage/app/private/documents`. |
| Test gagal | Jalankan `php artisan config:clear` lalu ulangi. |
| `php` tidak dikenali | Gunakan path penuh, mis. `C:\xampp-8.5.13\php\php.exe artisan test`. |

---

## Penutup

Modul ini mencakup keseluruhan alur implementasi: dari instalasi, desain basis data, autentikasi, pengelolaan dokumen, moderasi, fitur personal, internasionalisasi, statistik, hingga pengujian. Gunakan `docs/FITUR.md` untuk ringkasan fitur dan `docs/CHECKLIST_UAS.md` untuk skenario demonstrasi.
