<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    /**
     * Membuat dokumen pengujian.
     */
    private function createDocument(
        User $owner,
        string $status = Document::STATUS_PENDING,
        bool $withFile = true
    ): Document {
        $category = Category::query()->create([
            'nama' => 'Kategori Pengujian',
            'is_active' => true,
        ]);

        $programStudi = ProgramStudi::query()->create([
            'kode' => 'TI',
            'nama' => 'Teknik Informatika',
            'singkatan' => 'TI',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $filePath = 'documents/preview-pengujian.pdf';

        if ($withFile) {
            Storage::disk('local')->put(
                $filePath,
                "%PDF-1.4\nDokumen preview pengujian."
            );
        }

        return Document::query()->create([
            'judul' => 'Dokumen Pengujian Preview',
            'category_id' => $category->id,
            'program_studi_id' => $programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => 100,
            'uploaded_by' => $owner->id,
            'status' => $status,
        ]);
    }

    /**
     * Pemilik dapat melihat preview PDF.
     */
    public function test_owner_can_preview_pending_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $response = $this->actingAs($owner)
            ->get(route('documents.preview', $document));

        $response->assertOk();

        $response->assertHeader(
            'Content-Type',
            'application/pdf'
        );

        $this->assertStringContainsString(
            'inline',
            (string) $response->headers->get('Content-Disposition')
        );

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 0,
        ]);

        $this->assertDatabaseMissing('download_logs', [
            'document_id' => $document->id,
        ]);
    }

    /**
     * Pengguna lain tidak dapat melihat preview dokumen pending.
     */
    public function test_other_user_cannot_preview_pending_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $this->actingAs($otherUser)
            ->get(route('documents.preview', $document))
            ->assertForbidden();
    }

    /**
     * Pengunjung tanpa login tidak dapat melihat preview.
     */
    public function test_guest_cannot_preview_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $this->get(route('documents.preview', $document))
            ->assertRedirect(route('login'));
    }

    /**
     * Dokumen approved dapat dilihat pengguna lain.
     */
    public function test_other_user_can_preview_approved_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'dosen',
        ]);

        $document = $this->createDocument(
            $owner,
            Document::STATUS_APPROVED
        );

        $response = $this->actingAs($otherUser)
            ->get(route('documents.preview', $document));

        $response->assertOk();

        $response->assertHeader(
            'Content-Type',
            'application/pdf'
        );

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 0,
        ]);
    }

    /**
     * File yang tidak ditemukan menghasilkan 404.
     */
    public function test_missing_file_returns_not_found(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument(
            $owner,
            Document::STATUS_PENDING,
            false
        );

        $this->actingAs($owner)
            ->get(route('documents.preview', $document))
            ->assertNotFound();
    }
}
