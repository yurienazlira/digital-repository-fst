<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')
                ->constrained('documents')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->ipAddress('ip_address')->nullable();
            // Hanya created_at — log tidak pernah diupdate
            $table->timestamp('created_at')->nullable();

            // Index komposit untuk query dedup yang efisien:
            // "apakah IP ini sudah view dokumen ini dalam X jam terakhir?"
            $table->index(['document_id', 'ip_address', 'created_at'], 'dv_doc_ip_time_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_views');
    }
};
