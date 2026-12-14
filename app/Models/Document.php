<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Document extends Model
{
    use SoftDeletes;

    protected $table = 'documents';

    protected $fillable = [
        'judul',
        'slug',
        'abstrak',
        'kata_kunci',
        'category_id',
        'program_studi_id',
        'tahun_terbit',
        'bahasa',
        'halaman',
        'isbn_issn',
        'penerbit',
        'volume',
        'nomor',
        'doi',
        'file_path',
        'file_size',
        'cover_path',
        'status',
        'is_featured',
        'view_count',
        'download_count',
        'uploaded_by',
        'approved_by',
        'approved_at',
        'rejected_reason',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'view_count' => 'integer',
        'download_count' => 'integer',
        'tahun_terbit' => 'integer',
        'halaman' => 'integer',
        'file_size' => 'integer',
        'approved_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_VALUES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    public const BAHASA_VALUES = [
        'indonesia',
        'inggris',
        'arab',
        'lainnya',
    ];

    /**
     * Boot model dan buat slug otomatis.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $document): void {
            if (empty($document->slug)) {
                $document->slug = static::generateUniqueSlug(
                    $document->judul
                );
            }
        });
    }

    /**
     * Membuat slug unik berdasarkan judul.
     */
    public static function generateUniqueSlug(string $judul): string
    {
        $base = Str::slug($judul) ?: 'dokumen';
        $slug = $base;
        $i = 1;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /**
     * Relasi kategori dokumen.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi program studi.
     */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    /**
     * Relasi pengguna pengunggah.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Relasi admin yang menyetujui dokumen.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relasi banyak penulis melalui tabel pivot.
     */
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(
            Author::class,
            'document_authors',
            'document_id',
            'author_id'
        )
            ->using(DocumentAuthor::class)
            ->withPivot([
                'urutan',
                'peran',
            ])
            ->orderByPivot('urutan');
    }

    /**
     * Relasi log download.
     */
    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class, 'document_id');
    }

    /**
     * Relasi riwayat kunjungan.
     */
    public function views(): HasMany
    {
        return $this->hasMany(DocumentView::class, 'document_id');
    }

    /**
     * Relasi favorit pengguna.
     */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class, 'document_id');
    }

    /**
     * Apakah dokumen sudah disimpan sebagai favorit oleh pengguna.
     */
    public function isBookmarkedBy(?int $userId): bool
    {
        if ($userId === null) {
            return false;
        }

        return $this->bookmarks()
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Scope dokumen yang sudah disetujui.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope dokumen unggulan.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope pencarian dokumen.
     */
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
                ->orWhere('abstrak', 'like', "%{$keyword}%")
                ->orWhere('kata_kunci', 'like', "%{$keyword}%");
        });
    }

    /**
     * Mencatat kunjungan dokumen.
     *
     * Pengguna login: satu baris riwayat per dokumen (berdasarkan user ID),
     * timestamp diperbarui setiap kali dibuka kembali.
     * Tamu: deduplikasi berdasarkan IP dalam 24 jam.
     */
    public function recordView(string $ip, ?int $userId = null): void
    {
        if ($userId !== null) {
            $view = DocumentView::query()
                ->where('document_id', $this->id)
                ->where('user_id', $userId)
                ->latest('created_at')
                ->first();

            if ($view !== null) {
                $view->forceFill([
                    'created_at' => now(),
                    'ip_address' => $ip,
                ])->save();

                return;
            }

            DocumentView::create([
                'document_id' => $this->id,
                'user_id' => $userId,
                'ip_address' => $ip,
            ]);

            $this->increment('view_count');

            return;
        }

        $exists = DocumentView::where('document_id', $this->id)
            ->whereNull('user_id')
            ->where('ip_address', $ip)
            ->where('created_at', '>=', now()->subHours(24))
            ->exists();

        if (! $exists) {
            DocumentView::create([
                'document_id' => $this->id,
                'user_id' => null,
                'ip_address' => $ip,
            ]);

            $this->increment('view_count');
        }
    }

    /**
     * Mencatat download dan menambah counter.
     */
    public function recordDownload(
        string $ip,
        ?int $userId = null,
        ?string $userAgent = null
    ): void {
        DownloadLog::create([
            'document_id' => $this->id,
            'user_id' => $userId,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);

        $this->increment('download_count');
    }
}
