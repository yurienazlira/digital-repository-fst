<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    /**
     * updateOrCreate menggunakan 'kode' (UNIQUE) sebagai kunci pencarian.
     * Aman dijalankan berulang kali — tidak menghasilkan duplikat.
     */
    public function run(): void
    {
        $data = [
            [
                'kode' => 'MTK',
                'nama' => 'Matematika',
                'singkatan' => 'MTK',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Matematika FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'TI',
                'nama' => 'Teknik Informatika',
                'singkatan' => 'TI',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Teknik Informatika FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'AGB',
                'nama' => 'Agribisnis',
                'singkatan' => 'AGB',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Agribisnis FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'KIM',
                'nama' => 'Kimia',
                'singkatan' => 'KIM',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Kimia FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'BIO',
                'nama' => 'Biologi',
                'singkatan' => 'BIO',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Biologi FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'FIS',
                'nama' => 'Fisika',
                'singkatan' => 'FIS',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Fisika FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'TP',
                'nama' => 'Teknik Pertambangan',
                'singkatan' => 'TP',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Teknik Pertambangan FST UIN Jakarta',
                'is_active' => true,
            ],
            [
                'kode' => 'AGT',
                'nama' => 'Agroekoteknologi',
                'singkatan' => 'AGT',
                'jenjang' => 'S1',
                'deskripsi' => 'Program Studi Agroekoteknologi FST UIN Jakarta',
                'is_active' => true,
            ],
        ];

        foreach ($data as $item) {
            ProgramStudi::updateOrCreate(
                ['kode' => $item['kode']],   // kondisi pencarian (UNIQUE key)
                $item                         // nilai yang di-set/update
            );
        }

        $this->command->info('✅ ProgramStudiSeeder: '.count($data).' program studi berhasil di-seed.');
    }
}
