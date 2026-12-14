<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Urutan penting: referensi tabel harus di-seed sebelum tabel yang bergantung padanya.
     */
    public function run(): void
    {
        $this->call([
            ProgramStudiSeeder::class,  // 1. Referensi — tidak ada FK ke tabel baru
            CategorySeeder::class,      // 2. Referensi — tidak ada FK ke tabel baru
            UserAdminSeeder::class,     // 3. Memerlukan program_studis (FK nullable)
        ]);
    }
}
