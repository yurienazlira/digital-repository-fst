<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Custom Pivot Model untuk tabel document_authors.
 *
 * Menggunakan Pivot (bukan Model) agar kompatibel dengan
 * BelongsToMany::using(). $incrementing = true karena
 * tabel memiliki kolom id eksplisit.
 */
class DocumentAuthor extends Pivot
{
    protected $table = 'document_authors';

    // Pivot ini punya kolom id eksplisit
    public $incrementing = true;

    // Tidak ada timestamps di tabel ini
    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'author_id',
        'urutan',
        'peran',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    // Nilai peran yang diizinkan (validasi di FormRequest)
    public const PERAN_VALUES = ['utama', 'pendamping', 'pembimbing', 'penguji'];
}
