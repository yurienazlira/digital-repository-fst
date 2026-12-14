<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 500);
            $table->string('slug', 520)->unique();
            $table->longText('abstrak')->nullable();
            $table->string('kata_kunci', 500)->nullable();

            // Kategori & prodi: NOT NULL — integritas wajib
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();
            $table->foreignId('program_studi_id')
                ->constrained('program_studis')
                ->restrictOnDelete();

            // Tahun: unsignedSmallInteger karena SQLite tidak support tipe YEAR
            $table->unsignedSmallInteger('tahun_terbit');
            // indonesia | inggris | arab | lainnya
            $table->string('bahasa', 20)->default('indonesia');
            $table->unsignedSmallInteger('halaman')->nullable();

            // Metadata bibliografis (opsional)
            $table->string('isbn_issn', 30)->nullable();
            $table->string('penerbit', 200)->nullable();
            $table->string('volume', 20)->nullable();
            $table->string('nomor', 20)->nullable();
            $table->string('doi', 200)->nullable();

            // File
            $table->string('file_path', 500);
            $table->unsignedInteger('file_size')->nullable(); // bytes
            $table->string('cover_path', 500)->nullable();

            // Status: draft | pending | approved | rejected
            $table->string('status', 20)->default('pending')->index();
            $table->boolean('is_featured')->default(false);

            // Counter — denormalized untuk performa baca cepat
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('download_count')->default(0);

            // User yang upload — restrictOnDelete: dokumen harus dihapus dulu sebelum user
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();
            // Admin yang approve — nullable, nullOnDelete
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejected_reason')->nullable();

            $table->timestamps();
            $table->softDeletes(); // deleted_at — aman, tidak benar-benar dihapus
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
