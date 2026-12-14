<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAdminSeeder extends Seeder
{
    /**
     * updateOrCreate menggunakan 'email' (UNIQUE) sebagai kunci pencarian.
     * Aman dijalankan berulang kali — tidak menghasilkan duplikat.
     *
     * Password diambil dari environment variable ADMIN_PASSWORD.
     * Jika tidak di-set, fallback menggunakan nilai acak (tidak hard-coded).
     * Untuk setup awal, tambahkan ADMIN_PASSWORD=... ke file .env
     */
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            $this->command->warn(
                '⚠️  ADMIN_PASSWORD tidak ditemukan di .env. '.
                'Tambahkan ADMIN_PASSWORD=<password_aman> ke file .env, lalu jalankan seeder ulang.'
            );
            $this->command->warn('   Akun admin tidak dibuat untuk menghindari password tidak aman.');

            return;
        }

        User::updateOrCreate(
            ['email' => 'admin@fst.uinjkt.ac.id'],
            [
                'name' => 'Administrator FST',
                'password' => Hash::make($password),  // Laravel hashing, bukan plain text
                'role' => 'admin',
                'nim_nip' => null,
            ]
        );

        $this->command->info('✅ UserAdminSeeder: Akun admin berhasil dibuat/diperbarui.');
        $this->command->info('   Email: admin@fst.uinjkt.ac.id');
    }
}
