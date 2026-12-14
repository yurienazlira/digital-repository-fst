# Checklist Demonstrasi UAS — Digital Repository FST UIN Jakarta

## A. Persiapan Sebelum Demonstrasi

- [ ] Jalankan `composer install` (jika belum).
- [ ] Pastikan `.env` berisi `APP_KEY`, koneksi database, dan `ADMIN_PASSWORD`.
- [ ] Jalankan `php artisan migrate` (jangan `migrate:fresh` bila data sudah ada).
  Migration baru `create_bookmarks_table` akan diterapkan tanpa menghapus data lama.
- [ ] Jalankan `php artisan db:seed --class=UserAdminSeeder` bila akun admin belum ada.
- [ ] Buat minimal 1 akun dosen dan 1 akun mahasiswa melalui menu Admin → Pengguna.
- [ ] Siapkan 2–3 file PDF contoh untuk diunggah saat demonstrasi.
- [ ] Jalankan `php artisan serve`.
- [ ] Buka `http://127.0.0.1:8000`.
- [ ] Jalankan `php artisan test` dan pastikan seluruh test lulus.

## B. Skenario Demonstrasi (Urutan Disarankan)

### 1. Homepage Publik

- [ ] Buka `/`.
- [ ] Tunjukkan statistik (total dokumen, kategori, program studi, pengguna) berasal dari database.
- [ ] Tunjukkan dokumen terbaru, filter kategori, dan kata kunci populer.
- [ ] Klik tombol **Jelajahi Koleksi**, **Panduan Unggah**, dan **Masuk**.

### 2. Repository Publik

- [ ] Buka `/repository`.
- [ ] Cari dokumen berdasarkan judul.
- [ ] Cari berdasarkan nama penulis.
- [ ] Cari berdasarkan kata kunci.
- [ ] Kombinasikan filter kategori + program studi + tahun.
- [ ] Tunjukkan pagination.
- [ ] Buka detail dokumen, tunjukkan metadata, penulis, abstrak, dan pratinjau PDF.
- [ ] Klik **Unduh PDF** dan tunjukkan file terunduh.
- [ ] Pastikan dokumen pending/rejected tidak muncul (buka URL detailnya secara langsung → 404).

### 3. Koleksi dan Program Studi

- [ ] Buka `/koleksi`, klik salah satu kategori, tunjukkan daftar dokumennya.
- [ ] Buka `/program-studi`, klik salah satu program studi, tunjukkan daftar dokumennya.
- [ ] Tunjukkan tautan navbar dan footer mengarah ke halaman yang benar.

### 4. Halaman Informasi

- [ ] Buka `/statistik` — tunjukkan statistik total, distribusi per kategori, per program studi,
  per tahun unggah, dokumen paling dibaca, paling diunduh, dan jumlah pengguna per role.
- [ ] Buka `/tentang` — tunjukkan tujuan, alur publikasi, privasi, dan syarat.
- [ ] Buka `/panduan-unggah` — tunjukkan langkah unggah dan ketentuan file.

### 5. Registrasi Mandiri

- [ ] Dari navbar publik, klik **Daftar** (atau dari halaman login).
- [ ] Isi nama, email baru, program studi, password + konfirmasi.
- [ ] Kirim → tunjukkan pengguna langsung login dan diarahkan ke Area Mahasiswa.
- [ ] Buka **Dashboard**, pastikan role yang tampil adalah **Mahasiswa**.
- [ ] Ulangi registrasi dengan email yang sama → tunjukkan pesan error email sudah digunakan.
- [ ] Coba password tidak cocok → tunjukkan pesan validasi konfirmasi password.

### 6. Login dan Role

- [ ] Login sebagai **mahasiswa** → diarahkan ke Area Mahasiswa.
- [ ] Login sebagai **dosen** → diarahkan ke Area Dosen.
- [ ] Login sebagai **admin** → diarahkan ke Dashboard Admin.
- [ ] Tunjukkan mahasiswa tidak dapat membuka `/admin` (403).
- [ ] Logout dan tunjukkan pesan sukses.

### 7. Pengalih Bahasa

- [ ] Klik **EN** pada navbar (desktop atau menu mobile).
- [ ] Tunjukkan teks antarmuka berubah ke bahasa Inggris dan atribut `<html lang="en">`.
- [ ] Buka beberapa halaman (repository, statistik, login) — pilihan bahasa tetap berlaku.
- [ ] Klik **ID** untuk kembali ke bahasa Indonesia.
- [ ] Tunjukkan judul/abstrak dokumen tetap dalam bahasa aslinya (tidak diterjemahkan).

### 8. Upload Dokumen (Mahasiswa/Dosen)

- [ ] Masuk sebagai mahasiswa.
- [ ] Buka **Dokumen → Unggah Dokumen**.
- [ ] Isi metadata, tambahkan minimal 2 penulis dengan peran berbeda.
- [ ] Unggah file PDF.
- [ ] Kirim dan tunjukkan notifikasi sukses + status **Menunggu Persetujuan**.
- [ ] Coba unggah file non-PDF atau PDF > 20 MB → tunjukkan pesan validasi.

### 9. Moderasi (Admin)

- [ ] Masuk sebagai admin.
- [ ] Buka **Antrean Moderasi**.
- [ ] Buka detail dokumen, periksa metadata dan PDF.
- [ ] Setujui dokumen → tunjukkan notifikasi sukses.
- [ ] Ulangi dengan dokumen lain lalu **Tolak** dengan alasan.
- [ ] Buka repository publik dan tunjukkan dokumen approved sudah muncul.

### 10. Edit dan Hapus Dokumen

- [ ] Masuk sebagai mahasiswa pemilik dokumen yang ditolak.
- [ ] Buka **Dokumen → Edit**, perbaiki metadata, simpan → status kembali pending.
- [ ] Hapus dokumen berstatus draft/rejected → tunjukkan dialog konfirmasi.
- [ ] Pastikan dokumen hilang dari daftar dan file PDF tidak lagi tersedia.
- [ ] Tunjukkan mahasiswa tidak dapat menghapus dokumen approved (tombol tidak muncul/403).

### 11. Dokumen Favorit

- [ ] Masuk sebagai mahasiswa.
- [ ] Buka `/repository`, klik tombol **Favorit** pada salah satu kartu dokumen.
- [ ] Buka detail dokumen lain, klik **Favorit** di halaman detail.
- [ ] Buka `/bookmarks` → tunjukkan dua dokumen favorit dengan pagination.
- [ ] Klik **Hapus** pada salah satu favorit → dokumen hilang dari daftar.
- [ ] Logout, akses `/bookmarks` → diarahkan ke halaman login.
- [ ] Login sebagai pengguna lain → daftar favorit kosong (data privat).

### 12. Riwayat Membaca

- [ ] Masuk sebagai mahasiswa, buka 3 dokumen berbeda dari repository.
- [ ] Buka `/history` → tunjukkan ketiga dokumen, terbaru di atas, lengkap dengan
  judul, penulis, kategori, dan waktu akses.
- [ ] Buka ulang salah satu dokumen, lalu kembali ke `/history` → waktu akses diperbarui,
  tidak muncul baris duplikat.
- [ ] Login sebagai pengguna lain → riwayat hanya berisi dokumen yang ia buka sendiri.

### 13. Manajemen Pengguna (Admin)

- [ ] Buka **Admin → Pengguna**.
- [ ] Cari pengguna, filter role.
- [ ] Tambah pengguna baru.
- [ ] Edit pengguna (ubah role/program studi).
- [ ] Hapus pengguna yang tidak memiliki dokumen.
- [ ] Tunjukkan proteksi: admin terakhir dan akun sendiri tidak dapat dihapus.

### 14. Keamanan

- [ ] Akses `/documents` tanpa login → diarahkan ke login.
- [ ] Akses dokumen milik pengguna lain → 403.
- [ ] Akses detail dokumen pending lewat URL publik → 404.
- [ ] Kirim form tanpa CSRF token → ditolak (419).
- [ ] Tunjukkan password tidak pernah ditampilkan.
- [ ] Tunjukkan halaman pendaftaran tidak menampilkan pilihan role.

## C. Perintah Penting

```bash
# Menjalankan aplikasi
php artisan serve

# Seluruh test
php artisan test

# Test tertentu
php artisan test --filter=PublicRepositoryTest
php artisan test tests/Feature/DocumentDeleteTest.php

# Test fitur baru
php artisan test tests/Feature/RegisterTest.php
php artisan test tests/Feature/LocalizationTest.php
php artisan test tests/Feature/BookmarkTest.php
php artisan test tests/Feature/ReadingHistoryTest.php

# Format kode
vendor/bin/pint --dirty
```

## D. Jika Terjadi Masalah

| Gejala | Solusi |
|---|---|
| Halaman 500 | Periksa `storage/logs/laravel.log`, pastikan `.env` dan database benar. |
| CSS tidak muncul | Pastikan file `public/css/repository.css` ada dan `APP_URL` benar. |
| Tidak bisa login | Pastikan akun dibuat dan password benar; cek `ADMIN_PASSWORD` untuk admin. |
| Dokumen tidak muncul di publik | Pastikan status dokumen `approved` oleh admin. |
| File PDF 404 | Pastikan file ada di `storage/app/private/documents` (disk `local`). |
| Test gagal | Jalankan `php artisan config:clear` lalu ulangi `php artisan test`. |
