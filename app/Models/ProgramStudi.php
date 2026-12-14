<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStudi extends Model
{
    protected $table = 'program_studis';

    protected $fillable = [
        'kode',
        'nama',
        'singkatan',
        'jenjang',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Relasi ──────────────────────────────────────────────

    /** User yang berasal dari prodi ini */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'program_studi_id');
    }

    /** Author yang berasal dari prodi ini */
    public function authors(): HasMany
    {
        return $this->hasMany(Author::class, 'program_studi_id');
    }

    /** Dokumen yang terdaftar di prodi ini */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'program_studi_id');
    }

    // ── Scope ──────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
