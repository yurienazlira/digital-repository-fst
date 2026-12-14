# Dokumentasi Fitur — Digital Repository FST UIN Jakarta

## 1. Peta Halaman Publik

| URL | Nama Route | Fungsi |
|---|---|---|
| `/` | `home` | Homepage: statistik, dokumen terbaru, kategori, program studi, kata kunci populer. |
| `/search` | `repository.search` | Pencarian dokumen (alias halaman repository). |
| `/repository` | `repository.index` | Daftar dokumen approved + pencarian + filter + pagination. |
| `/repository/{slug}` | `repository.show` | Detail dokumen approved. |
| `/repository/{slug}/preview` | `repository.preview` | Pratinjau PDF inline. |
| `/repository/{slug}/download` | `repository.download` | Unduh PDF + catat log unduhan. |
| `/koleksi` | `repository.categories` | Daftar kategori koleksi. |
| `/koleksi/{slug}` | `repository.category` | Dokumen dalam kategori. |
| `/program-studi` | `repository.program-studi.index` | Daftar program studi. |
| `/program-studi/{kode}` | `repository.program-studi.show` | Dokumen dalam program studi. |
| `/statistik` | `repository.statistics` | Statistik repository dari data nyata. |
| `/tentang` | `repository.about` | Tentang, kebijakan privasi, syarat penggunaan. |
| `/panduan-unggah` | `repository.guide` | Panduan unggah karya. |

## 2. Peta Halaman Terautentikasi

| URL | Nama Route | Role |
|---|---|---|
| `/login` | `login` | Guest |
| `/register` | `register` | Guest |
| `POST /register` | `register.store` | Guest (throttle 6/menit) |
| `POST /language/{locale}` | `locale.update` | Semua pengunjung (`id`, `en`) |
| `/dashboard` | `dashboard` | Semua user login |
| `/admin` | `admin.dashboard` | Admin |
| `/admin/users` | `admin.users.index` | Admin |
| `/admin/documents/moderation` | `admin.documents.moderation.index` | Admin |
| `/dosen` | `dosen.dashboard` | Dosen, Admin |
| `/mahasiswa` | `mahasiswa.dashboard` | Mahasiswa, Admin |
| `/documents` | `documents.index` | Admin, Dosen, Mahasiswa |
| `/documents/create` | `documents.create` | Dosen, Mahasiswa |
| `/documents/{id}/edit` | `documents.edit` | Pemilik (draft/rejected) atau Admin |
| `DELETE /documents/{id}` | `documents.destroy` | Pemilik (draft/rejected) atau Admin |
| `/bookmarks` | `bookmarks.index` | Semua user login |
| `POST /bookmarks/{document}` | `bookmarks.store` | Semua user login |
| `DELETE /bookmarks/{document}` | `bookmarks.destroy` | Semua user login |
| `/history` | `history.index` | Semua user login |

## 3. Alur Status Dokumen

```
Upload ──► pending ──► approved  (tampil di repository publik)
                │
                └────► rejected ──► diperbaiki pemilik ──► pending
```

- `draft` dan `rejected` hanya dapat diedit/dihapus oleh pemilik.
- `pending` tidak dapat diedit pemilik (menunggu moderasi).
- `approved` hanya dapat diedit/dihapus admin.
- Semua dokumen baru masuk sebagai `pending`.

## 4. Hak Akses Dokumen

| Aksi | Admin | Dosen/Mahasiswa (pemilik) | Dosen/Mahasiswa lain | Publik |
|---|---|---|---|---|
| Lihat daftar dokumen internal | ✅ semua | ✅ milik sendiri | ✅ milik sendiri | ❌ |
| Lihat detail pending/rejected | ✅ | ✅ | ❌ | ❌ |
| Lihat detail approved | ✅ | ✅ | ✅ | ✅ |
| Upload | ❌ | ✅ | ✅ | ❌ |
| Edit draft/rejected | ✅ | ✅ | ❌ | ❌ |
| Hapus draft/rejected | ✅ | ✅ | ❌ | ❌ |
| Hapus approved | ✅ | ❌ | ❌ | ❌ |
| Moderasi | ✅ | ❌ | ❌ | ❌ |

## 5. Pencarian dan Filter

Pencarian `q` mencocokkan:

- `judul`
- `abstrak`
- `kata_kunci`
- nama penulis (`authors.nama`)

Filter yang tersedia:

- `category` — slug kategori.
- `prodi` — kode program studi.
- `tahun` — tahun terbit (1900 s/d tahun berjalan).

Semua filter dapat dikombinasikan dan dipertahankan saat pagination (`withQueryString`).

## 6. Statistik

Homepage dan halaman statistik mengambil data langsung dari database:

- Total dokumen approved.
- Jumlah kategori aktif.
- Jumlah program studi aktif.
- Jumlah pengguna terdaftar.
- Total kunjungan (`view_count`).
- Total unduhan (`download_count`).
- Distribusi dokumen per kategori.
- Distribusi dokumen per program studi.
- Distribusi dokumen per tahun terbit.
- Jumlah unggahan per tahun (berdasarkan `created_at`).
- Dokumen paling banyak dibaca.
- Dokumen paling banyak diunduh.
- Jumlah pengguna per role (admin, dosen, mahasiswa, staff).

Visualisasi memakai bar horizontal berbasis CSS (tanpa library chart), dengan lebar relatif
terhadap nilai maksimum. Setiap bagian memiliki empty state bila belum ada data.

Tidak ada angka statistik hardcoded.

## 7. Penghapusan Dokumen

Saat dokumen dihapus:

1. Otorisasi diperiksa melalui `DocumentPolicy@delete`.
2. Relasi pivot `document_authors` dilepas.
3. Author yang tidak dipakai dokumen lain (termasuk yang soft-deleted) dihapus.
4. Dokumen di-soft delete.
5. File PDF dihapus hanya jika tidak direferensikan dokumen lain.
6. Pengguna mendapat notifikasi sukses/gagal.

## 8. Keamanan

- Route publik memaksa status `approved`; selain itu 404.
- Preview/download memvalidasi keberadaan file dan status dokumen.
- Log unduhan tamu menyimpan `user_id = null`.
- Semua form memakai CSRF token.
- Validasi upload PDF memeriksa MIME, ekstensi, dan ukuran.
- Tidak ada output `{!! !!}` (semua escaped).
- Query Eloquent dengan binding.
- Session diregenerasi saat login dan diinvalidasi saat logout.

## 9. Pengujian

| File Test | Cakupan |
|---|---|
| `HomePageTest` | Homepage dinamis, statistik nyata, kata kunci populer, tautan. |
| `PublicRepositoryTest` | Akses publik, pencarian, filter, pagination, preview/download, dokumen non-approved. |
| `PublicPagesTest` | Koleksi, program studi, statistik, tentang, panduan. |
| `RegisterTest` | Registrasi sukses + login otomatis, email duplikat, password tidak cocok/lemah, eskalasi role, guest-only. |
| `LocalizationTest` | Default `id`, switch ke `en`, persistensi session, locale tidak didukung (404), kelengkapan kunci terjemahan di kedua bahasa. |
| `BookmarkTest` | Guest diarahkan login, tambah/hapus favorit, tanpa duplikasi, dokumen non-approved ditolak (404), isolasi antar pengguna. |
| `ReadingHistoryTest` | Pencatatan riwayat, privasi antar pengguna, tamu tanpa riwayat, dokumen non-approved dikecualikan, urutan terbaru, deduplikasi. |
| `DocumentDeleteTest` | Hapus dokumen, otorisasi, file bersama, author bersama, konfirmasi. |
| Test lama | Auth, role, upload, edit, preview, download, moderasi, manajemen pengguna. |

Jalankan seluruh suite:

```bash
php artisan test
```

Hasil terakhir: **157 test lulus, 666 assertion**.

## 10. Registrasi Mahasiswa

- Route guest: `GET /register` dan `POST /register` (`throttle:6,1`).
- `RegisterRequest` memvalidasi nama, email unik, program studi aktif, password minimal 8 karakter
  dengan konfirmasi.
- `Auth\RegisterController` memaksa role `mahasiswa`; input `role` dari pengguna diabaikan.
- Password disimpan melalui `Hash::make`.
- Setelah akun dibuat, pengguna langsung login dan diarahkan ke dashboard mahasiswa.
- Tautan **Daftar** tersedia di navbar publik dan halaman login.

## 11. Bookmark (Dokumen Favorit)

- Tabel `bookmarks` (`user_id`, `document_id`, timestamps) dengan foreign key cascade dan
  `unique(user_id, document_id)`.
- Route: `GET /bookmarks`, `POST /bookmarks/{document}`, `DELETE /bookmarks/{document}` (middleware `auth`).
- Hanya dokumen `approved` yang dapat disimpan; selain itu 404.
- `firstOrCreate` mencegah duplikasi; tombol favorit tersedia di kartu dokumen dan halaman detail.
- Halaman daftar favorit memakai pagination dan hanya menampilkan data milik pengguna saat ini.
- Guest yang mengakses halaman/aksi favorit diarahkan ke halaman login.

## 12. Riwayat Membaca

- Route `GET /history` (middleware `auth`).
- `Document::recordView` mencatat `document_views`:
  - Pengguna login: satu baris per `user_id` + `document_id`, `created_at` diperbarui saat dibuka ulang.
  - Tamu: deduplikasi per IP dalam 24 jam, tanpa riwayat pribadi.
- `view_count` hanya bertambah pada kunjungan pertama pengguna login untuk dokumen tersebut.
- Halaman riwayat menampilkan judul, penulis, kategori, program studi, dan waktu akses terakhir,
  diurutkan dari yang terbaru, dengan pagination.
- Hanya dokumen `approved` yang ditampilkan.

## 13. Pengalih Bahasa (ID/EN)

- `SetLocale` middleware pada grup `web` membaca `session('locale')` (default `id`).
- `POST /language/{locale}` (`locale.update`) dengan constraint `id|en` menyimpan pilihan ke session.
- Tombol **ID / EN** tersedia di topbar desktop dan menu mobile.
- `<html lang>` mengikuti locale aktif.
- Kunci terjemahan: `lang/id/ui.php` dan `lang/en/ui.php` (kelompok `common`, `nav`, `footer`,
  `home`, `repository`, `documents`, `moderation`, `users`, `bookmarks`, `history`, `statistics`, dst).
- Konten akademik dari pengguna tidak diterjemahkan.
