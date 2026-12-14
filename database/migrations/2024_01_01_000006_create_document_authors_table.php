<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')
                ->constrained('documents')
                ->cascadeOnDelete(); // pivot hilang jika dokumen dihapus
            $table->foreignId('author_id')
                ->constrained('authors')
                ->cascadeOnDelete(); // pivot hilang jika author dihapus
            $table->unsignedTinyInteger('urutan')->default(1); // 1 = penulis utama
            // utama | pendamping | pembimbing | penguji
            $table->string('peran', 20)->default('utama');

            // Satu author hanya boleh tercatat sekali per dokumen
            $table->unique(['document_id', 'author_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_authors');
    }
};
