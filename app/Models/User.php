<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim_nip',
        'program_studi_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Nilai role yang diizinkan (validasi di FormRequest)
    public const ROLE_VALUES = ['admin', 'mahasiswa', 'dosen', 'staff'];

    // Label tampilan untuk setiap role
    public const ROLE_LABELS = [
        'admin' => 'Admin',
        'dosen' => 'Dosen',
        'mahasiswa' => 'Mahasiswa',
        'staff' => 'Staff',
    ];

    // ── Casts ──────────────────────────────────────────────

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── Helper: cek role ────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? ucfirst((string) $this->role);
    }

    // ── Relasi ──────────────────────────────────────────────

    /** Program studi asal user (nullable) */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    /** Profil author yang terhubung ke akun ini */
    public function author(): HasMany
    {
        return $this->hasMany(Author::class, 'user_id');
    }

    /** Dokumen yang diunggah user ini */
    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    /** Dokumen yang disetujui user ini (admin) */
    public function approvedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'approved_by');
    }

    /** Log download oleh user ini */
    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class, 'user_id');
    }

    /** Dokumen favorit milik user ini */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class, 'user_id');
    }

    /** Riwayat kunjungan dokumen milik user ini */
    public function documentViews(): HasMany
    {
        return $this->hasMany(DocumentView::class, 'user_id');
    }

    /** Pengumuman yang dibuat user ini (admin) */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }
}
