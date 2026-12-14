# PROJECT PROGRESS — Digital Repository FST UIN Jakarta

Terakhir diperbarui: 14 Desember 2026

## Ringkasan

- Framework: Laravel 13.44.1, PHP 8.5.13, PHPUnit 12, SQLite (`:memory:` untuk testing).
- Baseline awal: **99 test lulus, 432 assertion**.
- Kondisi akhir: **157 test lulus, 666 assertion** (`php artisan test --compact`).
- Database lokal tidak dihapus dan tidak di-`migrate:fresh`. Migration baru
  `create_bookmarks_table` diterapkan dengan `php artisan migrate` pada database yang sudah ada.
- Data pengguna, dokumen, kategori, dan program studi yang ada tidak diubah.

## Fitur Lama yang Dipertahankan

- Login/logout dan pembagian role admin, dosen, mahasiswa, staff.
- Dashboard per role.
- Manajemen pengguna oleh admin.
- Upload PDF + metadata + multiple authors.
- Edit/update dokumen (termasuk ganti PDF dan resubmission).
- Preview dan download PDF.
- Moderasi admin (approve/reject + alasan penolakan).
- View counter, download counter, notifikasi sukses/error.

## Pekerjaan yang Diselesaikan

### 1. Audit dan Stabilisasi

- Audit baseline seluruh route, controller, view, migration, dan test.
- Identifikasi homepage statis, repository publik yang belum ada, tautan `#`, dan
  controller download yang mengasumsikan pengguna selalu login.

### 2. Homepage Dinamis

- `HomeController` mengirim statistik nyata, dokumen terbaru approved, kategori, program studi,
  dan kata kunci populer dari database.
- Tidak ada lagi angka atau kartu dokumen hardcoded.

### 3. Repository Publik

- `RepositoryController` + view: daftar, pencarian (`judul`, `abstrak`, `kata_kunci`, nama penulis),
  filter kategori/prodi/tahun, pagination `withQueryString`.
- Detail dokumen publik, preview PDF inline, dan download dengan pencatatan log.
- Hanya dokumen `approved` yang dapat diakses; status lain 404.
- Halaman koleksi, program studi, statistik, tentang, dan panduan unggah.
- Navbar/footer memakai `navCategories` view composer dan seluruh tautan valid.

### 4. CRUD Hapus dan Keamanan

- Hapus dokumen dengan policy, konfirmasi, pelepasan pivot penulis, pembersihan author
  orphan, soft delete, dan penghapusan PDF hanya jika tidak direferensikan dokumen lain.

### 5. Registrasi Publik

- `RegisterRequest`, `Auth\RegisterController`, halaman `auth/register.blade.php`.
- Role selalu `mahasiswa` (input role diabaikan).
- Email unik, password minimal 8 + konfirmasi, program studi wajib, throttle 6/menit.
- Login otomatis setelah registrasi, redirect ke dashboard mahasiswa.
- Tautan **Daftar** di navbar publik dan halaman login.

### 6. Pengalih Bahasa (ID/EN)

- `SetLocale` middleware pada grup `web`, `LocaleController`, route `locale.update`.
- `lang/id/ui.php` dan `lang/en/ui.php` mencakup seluruh teks antarmuka
  (nav, footer, home, repository, documents, moderation, users, bookmarks, history, statistics, dst).
- Tombol ID/EN di topbar desktop dan menu mobile; pilihan disimpan di session.
- `<html lang>` mengikuti locale; konten akademik tidak diterjemahkan.

### 7. Dokumen Favorit (Bookmark)

- Model `Bookmark`, migration `create_bookmarks_table` (FK cascade + unique user/document).
- `BookmarkController` (index/store/destroy), tombol di kartu dan detail dokumen,
  halaman `/bookmarks` dengan pagination.
- Hanya dokumen approved; privat per pengguna; guest diarahkan ke login.

### 8. Riwayat Membaca

- `ReadingHistoryController`, halaman `/history` (judul, penulis, kategori, prodi, waktu akses,
  urutan terbaru, pagination).
- `Document::recordView` deduplikasi per user + dokumen, memperbarui `created_at` saat dibuka ulang.
- Tamu tetap memakai deduplikasi IP 24 jam tanpa riwayat pribadi.

### 9. Statistik Lanjutan

- Distribusi per kategori, per program studi, dan per tahun unggah.
- Dokumen paling banyak dibaca dan paling banyak diunduh.
- Jumlah pengguna per role.
- Bar chart CSS tanpa library tambahan, dengan empty state.
- Semua angka berasal dari database.

### 10. UI/UX dan Konsistensi

- Navbar publik dan panel: tautan Favorit/Riwayat, tombol bahasa, register.
- Kartu dokumen: tombol favorit, metadata konsisten, responsif.
- Empty state, notifikasi, dan styling baru di `public/css/library.css`.
- Dashboard role dan halaman panel diterjemahkan penuh.
- `vendor/bin/pint --dirty --format agent` dijalankan pada akhir pekerjaan.

## Status Tahapan

| Tahap | Status |
|---|---|
| 1. Audit & stabilisasi | ✅ Selesai |
| 2. Homepage dinamis | ✅ Selesai |
| 3. Repository publik & pencarian | ✅ Selesai |
| 4. Koleksi & program studi | ✅ Selesai |
| 5. Halaman informasi | ✅ Selesai |
| 6. CRUD hapus & keamanan | ✅ Selesai |
| 7. Registrasi publik | ✅ Selesai |
| 8. Pengalih bahasa ID/EN | ✅ Selesai |
| 9. Dokumen favorit | ✅ Selesai |
| 10. Riwayat membaca | ✅ Selesai |
| 11. Statistik lanjutan | ✅ Selesai |
| 12. Pengujian menyeluruh | ✅ Selesai |
| 13. Dokumentasi & modul tutorial | ✅ Selesai |

## File Baru

### Controller & middleware

- `app/Http/Controllers/RepositoryController.php`
- `app/Http/Controllers/BookmarkController.php`
- `app/Http/Controllers/ReadingHistoryController.php`
- `app/Http/Controllers/LocaleController.php`
- `app/Http/Controllers/Auth/RegisterController.php`
- `app/Http/Requests/RegisterRequest.php`
- `app/Http/Middleware/SetLocale.php`

### Model & migration

- `app/Models/Bookmark.php`
- `database/migrations/2026_12_14_075350_create_bookmarks_table.php`

### Bahasa

- `lang/id/ui.php`
- `lang/en/ui.php`

### View

- `resources/views/repository/{index,show,categories,category,program-studis,program-studi,statistics,about,guide}.blade.php`
- `resources/views/repository/partials/{document-card,filters}.blade.php`
- `resources/views/partials/pagination.blade.php`
- `resources/views/partials/bookmark-button.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/bookmarks/index.blade.php`
- `resources/views/history/index.blade.php`

### Aset

- `public/css/repository.css`
- `public/css/library.css`

### Test

- `tests/Feature/HomePageTest.php`
- `tests/Feature/PublicRepositoryTest.php`
- `tests/Feature/PublicPagesTest.php`
- `tests/Feature/DocumentDeleteTest.php`
- `tests/Feature/RegisterTest.php`
- `tests/Feature/LocalizationTest.php`
- `tests/Feature/BookmarkTest.php`
- `tests/Feature/ReadingHistoryTest.php`

### Dokumentasi

- `docs/FITUR.md`
- `docs/CHECKLIST_UAS.md`
- `docs/TUTORIAL.md` (+ `docs/TUTORIAL.docx`, `docs/TUTORIAL.pdf`)
- `README.md`
- `PROJECT_PROGRESS.md`

## File yang Diubah (Utama)

- `routes/web.php` — route publik, register, locale, bookmark, history.
- `bootstrap/app.php` — registrasi middleware `SetLocale`.
- `app/Providers/AppServiceProvider.php` — view composer kategori navigasi.
- `app/Models/Document.php` — scope approved, relasi bookmark/views, `recordView`, `isBookmarkedBy`.
- `app/Models/User.php` — relasi `bookmarks`, `documentViews`.
- `app/Http/Controllers/DocumentController.php` — hapus dokumen, penanganan file.
- `resources/views/layouts/{app,auth,panel}.blade.php` — locale, tautan, aset.
- `resources/views/partials/{navbar,footer}.blade.php` — tautan nyata, tombol bahasa, register.
- Seluruh view `repository/*`, `documents/*`, `dashboard/*`, `admin/*` — terjemahan dan UI.
- `public/css/{app,repository,library,documents,panel}.css` — styling fitur baru.

## Hasil Pengujian

| Tahap | Perintah | Hasil |
|---|---|---|
| Baseline audit | `php artisan test --compact` | 99 lulus / 432 assertion |
| Setelah repository publik + hapus | `php artisan test --compact` | 135 lulus |
| Setelah fitur baru (register, locale, bookmark, history) | `php artisan test --compact` | 156 lulus / 665 assertion |
| Final (setelah test kelengkapan kunci terjemahan) | `php artisan test --compact` | **157 lulus / 666 assertion** |

Catatan: `npm run build` tidak dapat dijalankan pada environment ini karena `node_modules`
belum terpasang dan eksekusi script NPM dibatasi kebijakan PowerShell. Aplikasi tidak
memerlukan Vite untuk berjalan — seluruh CSS/JS memakai aset statis di `public/`.

## Catatan dan Keterbatasan

- `php` tidak tersedia di PATH; gunakan `C:\xampp-8.5.13\php\php.exe artisan ...`.
- Folder `public/images/logo-uin.png` belum ada sehingga navbar/footer memakai SVG placeholder.
- Tidak ada commit Git pada repository ini; seluruh perubahan belum di-commit.
- Pengalih bahasa hanya untuk teks antarmuka, bukan isi dokumen akademik.
- Ekspor DOCX/PDF modul tutorial dibuat secara programatik karena Pandoc/LibreOffice
  tidak tersedia di environment ini.

## Instruksi Melanjutkan

1. `C:\xampp-8.5.13\php\php.exe artisan test --compact`
2. `C:\xampp-8.5.13\php\php.exe artisan serve`
3. Ikuti `docs/CHECKLIST_UAS.md` untuk demonstrasi.
4. Baca `docs/TUTORIAL.md` untuk penjelasan implementasi lengkap.
