<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * updateOrCreate menggunakan 'slug' (UNIQUE) sebagai kunci pencarian.
     * Aman dijalankan berulang kali — tidak menghasilkan duplikat.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Jurnal',
                'slug' => 'jurnal',
                'ikon' => '📰',
                'deskripsi' => 'Artikel jurnal ilmiah yang telah dipublikasikan',
                'warna' => '#C9A227',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama' => 'Skripsi',
                'slug' => 'skripsi',
                'ikon' => '🎓',
                'deskripsi' => 'Tugas akhir mahasiswa program sarjana (S1)',
                'warna' => '#1A2E5A',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama' => 'Penelitian',
                'slug' => 'penelitian',
                'ikon' => '🔬',
                'deskripsi' => 'Laporan penelitian dosen dan civitas akademika',
                'warna' => '#3B82F6',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama' => 'Artikel',
                'slug' => 'artikel',
                'ikon' => '📝',
                'deskripsi' => 'Artikel ilmiah dan opini akademik',
                'warna' => '#10B981',
                'urutan' => 4,
                'is_active' => true,
            ],
            [
                'nama' => 'Laporan',
                'slug' => 'laporan',
                'ikon' => '📋',
                'deskripsi' => 'Laporan praktikum, KKN, dan kegiatan akademik',
                'warna' => '#EF4444',
                'urutan' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($data as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],  // kondisi pencarian (UNIQUE key)
                $item                        // nilai yang di-set/update
            );
        }

        $this->command->info('✅ CategorySeeder: '.count($data).' kategori berhasil di-seed.');
    }
}
