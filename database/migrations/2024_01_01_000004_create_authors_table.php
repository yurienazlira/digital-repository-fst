<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            // Nullable: author tidak harus memiliki akun di sistem
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nama', 200);
            $table->string('email', 255)->nullable();
            $table->string('nim_nip', 30)->nullable();
            // mahasiswa | dosen | peneliti | external
            $table->string('jenis', 20)->default('mahasiswa');
            $table->foreignId('program_studi_id')
                ->nullable()
                ->constrained('program_studis')
                ->nullOnDelete();
            $table->string('instansi', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
