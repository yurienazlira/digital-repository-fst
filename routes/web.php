<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DocumentModerationController;
use App\Http\Controllers\Admin\ReferenceController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\RepositoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Repository Publik
|--------------------------------------------------------------------------
*/

// Pencarian dokumen (form homepage mengarah ke sini).
Route::get('/search', [RepositoryController::class, 'index'])
    ->name('repository.search');

// Daftar dan detail dokumen yang sudah disetujui.
Route::get('/repository', [RepositoryController::class, 'index'])
    ->name('repository.index');

Route::get('/repository/{document:slug}/preview', [
    RepositoryController::class,
    'preview',
])->where('document', '[a-z0-9-]+')
    ->name('repository.preview');

Route::get('/repository/{document:slug}/download', [
    RepositoryController::class,
    'download',
])->where('document', '[a-z0-9-]+')
    ->name('repository.download');

Route::get('/repository/{document:slug}', [
    RepositoryController::class,
    'show',
])->where('document', '[a-z0-9-]+')
    ->name('repository.show');

// Koleksi berdasarkan kategori.
Route::get('/koleksi', [RepositoryController::class, 'categories'])
    ->name('repository.categories');

Route::get('/koleksi/{category:slug}', [
    RepositoryController::class,
    'category',
])->name('repository.category');

// Program studi.
Route::get('/program-studi', [
    RepositoryController::class,
    'programStudis',
])->name('repository.program-studi.index');

Route::get('/program-studi/{programStudi:kode}', [
    RepositoryController::class,
    'programStudi',
])->name('repository.program-studi.show');

// Halaman informasi.
Route::get('/statistik', [RepositoryController::class, 'statistics'])
    ->name('repository.statistics');

Route::get('/tentang', [RepositoryController::class, 'about'])
    ->name('repository.about');

Route::get('/panduan-unggah', [RepositoryController::class, 'guide'])
    ->name('repository.guide');

/*
|--------------------------------------------------------------------------
| Bahasa (Language Switcher)
|--------------------------------------------------------------------------
*/

Route::post('/language/{locale}', [LocaleController::class, 'update'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.update');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');

});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Pengguna
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Favorit dan Riwayat Membaca
    |--------------------------------------------------------------------------
    */

    Route::get('/bookmarks', [BookmarkController::class, 'index'])
        ->name('bookmarks.index');

    Route::post('/bookmarks/{document}', [BookmarkController::class, 'store'])
        ->whereNumber('document')
        ->name('bookmarks.store');

    Route::delete('/bookmarks/{document}', [BookmarkController::class, 'destroy'])
        ->whereNumber('document')
        ->name('bookmarks.destroy');

    Route::get('/history', [ReadingHistoryController::class, 'index'])
        ->name('history.index');

});

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', [DashboardController::class, 'admin'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Manajemen Pengguna (Fase 2A)
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserManagementController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserManagementController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserManagementController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | Moderasi Dokumen (Fase 2C)
        |--------------------------------------------------------------------------
        */

        // Antrean dokumen yang menunggu persetujuan
        Route::get('/documents/moderation', [
            DocumentModerationController::class,
            'index',
        ])->name('documents.moderation.index');

        // Detail pemeriksaan dokumen
        Route::get('/documents/{document}/moderation', [
            DocumentModerationController::class,
            'show',
        ])->whereNumber('document')
            ->name('documents.moderation.show');

        // Menyetujui dokumen
        Route::patch('/documents/{document}/approve', [
            DocumentModerationController::class,
            'approve',
        ])->whereNumber('document')
            ->name('documents.moderation.approve');

        // Menolak dokumen
        Route::patch('/documents/{document}/reject', [
            DocumentModerationController::class,
            'reject',
        ])->whereNumber('document')
            ->name('documents.moderation.reject');
        // Kategori & Program Studi
        Route::get('/references', [ReferenceController::class, 'index'])->name('references.index');
        Route::post('/references/categories', [ReferenceController::class, 'storeCategory'])->name('references.categories.store');
        Route::put('/references/categories/{category}', [ReferenceController::class, 'updateCategory'])->name('references.categories.update');
        Route::delete('/references/categories/{category}', [ReferenceController::class, 'destroyCategory'])->name('references.categories.destroy');
        Route::post('/references/prodi', [ReferenceController::class, 'storeProdi'])->name('references.prodi.store');
        Route::put('/references/prodi/{programStudi}', [ReferenceController::class, 'updateProdi'])->name('references.prodi.update');
        Route::delete('/references/prodi/{programStudi}', [ReferenceController::class, 'destroyProdi'])->name('references.prodi.destroy');

        // Pengumuman
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    });
/*
|--------------------------------------------------------------------------
| Area Dosen
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dosen,admin'])->group(function () {

    Route::get('/dosen', [DashboardController::class, 'dosen'])
        ->name('dosen.dashboard');

});

/*
|--------------------------------------------------------------------------
| Area Mahasiswa
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:mahasiswa,admin'])->group(function () {

    Route::get('/mahasiswa', [DashboardController::class, 'mahasiswa'])
        ->name('mahasiswa.dashboard');

});

/*
|--------------------------------------------------------------------------
| Modul Dokumen (Fase 2B)
|--------------------------------------------------------------------------
*/

// Daftar dokumen
// Admin dapat melihat seluruh dokumen.
// Dosen dan mahasiswa melihat dokumen milik sendiri.

Route::middleware(['auth', 'role:admin,dosen,mahasiswa'])
    ->group(function () {

        Route::get('/documents', [DocumentController::class, 'index'])
            ->name('documents.index');

        // Form edit dokumen (pemilik sesuai policy, atau admin)
        Route::get('/documents/{document}/edit', [
            DocumentController::class,
            'edit',
        ])->whereNumber('document')
            ->name('documents.edit');

        // Simpan perubahan dokumen
        Route::match(['put', 'patch'], '/documents/{document}', [
            DocumentController::class,
            'update',
        ])->whereNumber('document')
            ->name('documents.update');

        // Hapus dokumen (pemilik sesuai policy, atau admin)
        Route::delete('/documents/{document}', [
            DocumentController::class,
            'destroy',
        ])->whereNumber('document')
            ->name('documents.destroy');

        // Detail dokumen
        Route::get('/documents/{document}', [
            DocumentController::class,
            'show',
        ])->whereNumber('document')
            ->name('documents.show');

        // Preview PDF di browser
        Route::get('/documents/{document}/preview', [
            DocumentController::class,
            'preview',
        ])->whereNumber('document')
            ->name('documents.preview');

        // Download PDF
        Route::get('/documents/{document}/download', [
            DocumentController::class,
            'download',
        ])->whereNumber('document')
            ->name('documents.download');

    });

// Form upload dan proses penyimpanan PDF
// Hanya dosen dan mahasiswa yang dapat mengunggah.

Route::middleware(['auth', 'role:dosen,mahasiswa'])
    ->group(function () {

        Route::get('/documents/create', [DocumentController::class, 'create'])
            ->name('documents.create');

        Route::post('/documents', [DocumentController::class, 'store'])
            ->name('documents.store');

    });

