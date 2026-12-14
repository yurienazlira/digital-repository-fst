<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    protected $table = 'authors';

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'nim_nip',
        'jenis',
        'program_studi_id',
        'instansi',
    ];

    // Nilai jenis yang diizinkan (validasi di FormRequest)
    public const JENIS_VALUES = ['mahasiswa', 'dosen', 'peneliti', 'external'];

    // ── Relasi ──────────────────────────────────────────────

    /** Akun user yang terhubung (nullable) */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Program studi asal author (nullable) */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    /**
     * Dokumen yang ditulis author ini.
     * withPivot: sertakan kolom tambahan di pivot.
     * orderByPivot: urutkan berdasarkan urutan penulis.
     */
    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_authors', 'author_id', 'document_id')
            ->using(DocumentAuthor::class)
            ->withPivot(['urutan', 'peran'])
            ->orderByPivot('urutan');
    }
}
