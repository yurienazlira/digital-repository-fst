<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'nama',
        'slug',
        'ikon',
        'deskripsi',
        'warna',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    // ── Boot ───────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        // Auto-generate slug dari nama jika tidak disediakan
        static::creating(function (self $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->nama);
            }
        });
    }

    // ── Relasi ──────────────────────────────────────────────

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'category_id');
    }

    // ── Scope ──────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }
}
