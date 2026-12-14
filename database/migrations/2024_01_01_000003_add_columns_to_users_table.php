<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom role, nim_nip, program_studi_id, avatar ke tabel users
     * yang sudah ada. Migration bawaan Laravel TIDAK diubah.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Gunakan string bukan enum — SQLite tidak support ALTER TABLE ADD ENUM
            $table->string('role', 20)->default('mahasiswa')->after('password');
            $table->string('nim_nip', 30)->nullable()->after('role');
            $table->foreignId('program_studi_id')
                ->nullable()
                ->after('nim_nip')
                ->constrained('program_studis')
                ->nullOnDelete();
            $table->string('avatar', 500)->nullable()->after('program_studi_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['program_studi_id']);
            $table->dropColumn(['role', 'nim_nip', 'program_studi_id', 'avatar']);
        });
    }
};
