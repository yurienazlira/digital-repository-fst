# Digital Repository FST UIN Jakarta

Aplikasi repository karya ilmiah Fakultas Sains dan Teknologi UIN Syarif Hidayatullah Jakarta.
Aplikasi ini menyimpan, memoderasi, dan mempublikasikan skripsi, jurnal, penelitian, artikel,
dan laporan ilmiah sivitas akademika.

Dibangun dengan **Laravel 13**, **PHP 8.5**, **SQLite/MySQL**, dan Blade + CSS statis
(tanpa framework frontend tambahan).

---

## Fitur Utama

### Publik (tanpa login)

- Homepage dengan statistik nyata dari database.
- Pencarian dokumen berdasarkan judul, penulis, abstrak, dan kata kunci.
- Filter kategori koleksi, program studi, dan tahun terbit.
- Pagination daftar dokumen.
- Halaman detail dokumen, pratinjau PDF, dan unduhan PDF.
- Halaman kategori koleksi dan program studi.
- Halaman Statistik, Tentang, dan Panduan Unggah.
- Pengalih bahasa **Indonesia / English** (tersimpan di session, berlaku untuk antarmuka).
- Hanya dokumen berstatus **approved** yang dapat diakses publik.

### Autentikasi dan Role

| Role | Hak Akses |
|---|---|
| Admin | Dashboard admin, manajemen pengguna, moderasi dokumen, mengelola seluruh dokumen. |
| Dosen | Dashboard dosen, upload/edit/hapus dokumen miliknya (draft/rejected), melihat dokumen approved. |
| Mahasiswa | Dashboard mahasiswa, upload/edit/hapus dokumen miliknya (draft/rejected), melihat dokumen approved. |
| Staff | Dashboard umum saja (tanpa akses dokumen). |

### Registrasi Publik

- Pendaftaran mandiri melalui `/register` hanya membuat akun **mahasiswa**.
- Role tidak dapat dipilih pengguna; controller memaksa role `mahasiswa`.
- Validasi email unik, password minimal 8 karakter + konfirmasi, program studi wajib.
- Password di-hash, form memakai CSRF, dan route dibatasi `throttle:6,1`.
- Setelah registrasi berhasil, pengguna langsung login dan diarahkan ke dashboard mahasiswa.

### Fitur Personal (Login)

- **Dokumen Favorit** (`/bookmarks`): simpan/lepas dokumen approved, pagination, privat per pengguna.
- **Riwayat Membaca** (`/history`): dokumen yang pernah dibuka, diurutkan dari akses terbaru,
  dengan judul, penulis, kategori, dan waktu akses.
- Kedua halaman hanya menampilkan dokumen approved dan hanya data milik pengguna yang login.

### Dokumen

- Upload PDF (maksimal 20 MB, validasi MIME + ekstensi).
- Metadata akademik: judul, abstrak, kata kunci, kategori, program studi, tahun, bahasa,
  halaman, ISBN/ISSN, penerbit, volume, nomor, DOI.
- Multiple authors dengan peran dan urutan.
- Edit metadata dan ganti PDF (file lama dihapus setelah database berhasil diperbarui).
- Hapus dokumen dengan konfirmasi, penanganan file PDF, dan relasi penulis yang aman.
- View counter (deduplikasi per IP 24 jam untuk tamu, per user untuk pengguna login).
- Download counter.
- Notifikasi sukses/error.

### Moderasi

- Antrean dokumen pending.
- Detail pemeriksaan dokumen + pratinjau PDF.
- Approve/reject dengan alasan penolakan wajib.
- Dokumen rejected dapat diperbaiki dan diajukan ulang oleh pemiliknya.

### Pengalih Bahasa dan Statistik

- Tombol **ID / EN** di navbar desktop dan menu mobile; pilihan disimpan pada session.
- Seluruh teks antarmuka memakai kunci terjemahan di `lang/id/ui.php` dan `lang/en/ui.php`.
- Atribut `<html lang>` mengikuti locale aktif.
- Konten akademik yang diunggah (judul, abstrak, nama penulis) tidak diterjemahkan.
- Halaman `/statistik` menampilkan distribusi per kategori, per program studi, per tahun unggah,
  dokumen paling dibaca, paling diunduh, dan jumlah pengguna per role — semuanya dari database.

---

## Kebutuhan Sistem

- PHP **8.3+** (proyek diuji pada PHP 8.5)
- Composer 2
- SQLite (default) atau MySQL/PostgreSQL
- Node.js + NPM hanya diperlukan jika ingin menjalankan Vite (opsional; CSS/JS utama statis)

---

## Instalasi

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Atur koneksi database pada `.env`. Contoh SQLite:

```env
DB_CONNECTION=sqlite
# DB_DATABASE=/path/absolut/database/database.sqlite
```

Buat file database SQLite jika belum ada:

```bash
php artisan migrate --seed
```

> **Penting:** jangan menjalankan `migrate:fresh` pada database yang sudah berisi data.
> Gunakan `php artisan migrate` untuk menerapkan migration baru.

### Akun Admin Awal

Seeder admin membaca password dari environment:

```env
ADMIN_PASSWORD=password_aman_anda
```

Lalu jalankan:

```bash
php artisan db:seed --class=UserAdminSeeder
```

Email admin: `admin@fst.uinjkt.ac.id`.
Akun dosen dan mahasiswa dapat dibuat melalui menu **Admin → Pengguna**.

---

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Jika menggunakan aset Vite (opsional):

```bash
npm install
npm run dev
```

---

## Pengujian

```bash
php artisan test
```

atau test tertentu:

```bash
php artisan test --filter=PublicRepositoryTest
php artisan test tests/Feature/DocumentDeleteTest.php
```

Test menggunakan SQLite in-memory dan tidak menyentuh database lokal/produksi.

Cakupan utama:

| File Test | Cakupan |
|---|---|
| `HomePageTest` | Homepage dinamis dan statistik nyata. |
| `PublicRepositoryTest` | Pencarian, filter, pagination, preview/download, dokumen non-approved. |
| `PublicPagesTest` | Koleksi, prodi, statistik, tentang, panduan. |
| `RegisterTest` | Registrasi sukses, email duplikat, password, eskalasi role. |
| `LocalizationTest` | Default ID, switch EN, persistensi, kelengkapan kunci terjemahan. |
| `BookmarkTest` | Tambah/hapus favorit, duplikasi, isolasi antar pengguna, non-approved. |
| `ReadingHistoryTest` | Pencatatan riwayat, privasi, tamu, urutan, deduplikasi. |
| CRUD & moderasi | Upload, edit, hapus, approve/reject, manajemen pengguna. |

Hasil terakhir: **157 test lulus, 666 assertion**.

---

## Struktur Penting

```
app/Http/Controllers/
  HomeController.php              # Homepage dinamis
  RepositoryController.php        # Repository publik, pencarian, koleksi, statistik
  DocumentController.php          # CRUD dokumen (auth)
  BookmarkController.php          # Dokumen favorit (auth)
  ReadingHistoryController.php    # Riwayat membaca (auth)
  LocaleController.php            # Pengalih bahasa ID/EN
  Auth/                           # Login & registrasi mahasiswa
  Admin/                          # Moderasi & manajemen pengguna
app/Http/Middleware/SetLocale.php # Menyimpan locale aktif dari session
app/Models/                       # Document, Author, Bookmark, Category, ProgramStudi, User
app/Policies/DocumentPolicy.php   # Otorisasi dokumen
lang/id/ui.php, lang/en/ui.php    # Kunci terjemahan antarmuka
resources/views/
  home.blade.php
  repository/                     # Halaman publik
  documents/                      # Area dokumen pengguna
  bookmarks/, history/            # Favorit & riwayat
  auth/                           # Login & register
routes/web.php
public/css/repository.css         # Styling halaman repository publik
public/css/library.css            # Styling favorit & riwayat
```

---

## Keamanan

- CSRF protection pada seluruh form (`@csrf`).
- Validasi PDF: `mimes:pdf`, `mimetypes:application/pdf`, `extensions:pdf`, maksimal 20 MB.
- Otorisasi berbasis policy (`DocumentPolicy`) dan middleware role.
- Dokumen non-approved tidak dapat diakses melalui route publik (404).
- Preview/download memakai header `X-Content-Type-Options: nosniff` dan `Cache-Control: no-store`.
- Mass assignment dibatasi melalui `$fillable` dan data `validated()`.
- Query menggunakan Eloquent/parameter binding (aman dari SQL injection).
- Output Blade di-escape (aman dari XSS).
- File PDF disimpan pada disk `local` (bukan `public`), diakses melalui controller.
- Favorit dan riwayat hanya dapat diakses pemiliknya (query selalu difilter `user_id`).
- Password registrasi di-hash dan route registrasi/login dibatasi rate limit.

---

## Dokumentasi Tambahan

- [Modul Tutorial Implementasi](docs/TUTORIAL.md) — juga tersedia sebagai `docs/TUTORIAL.docx` dan `docs/TUTORIAL.pdf`.
- [Dokumentasi Fitur](docs/FITUR.md)
- [Checklist Demonstrasi UAS](docs/CHECKLIST_UAS.md)
- [Progres Pengembangan](PROJECT_PROGRESS.md)

---

## Lisensi

Proyek akademik untuk keperluan UAS. Framework Laravel berlisensi MIT.
