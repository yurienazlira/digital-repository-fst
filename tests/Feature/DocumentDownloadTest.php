<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    /**
     * Membuat dokumen untuk kebutuhan pengujian.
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

        $filePath = 'documents/dokumen-pengujian.pdf';

        if ($withFile) {
            Storage::disk('local')->put(
                $filePath,
                "%PDF-1.4\nDokumen pengujian download."
            );
        }

        return Document::query()->create([
            'judul' => 'Dokumen Pengujian Download',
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
     * Pemilik dapat mengunduh dokumen.
     * Riwayat dan counter harus bertambah.
     */
    public function test_owner_can_download_document_and_download_is_logged(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $response = $this->actingAs($owner)
            ->withHeader('User-Agent', 'Test Browser/1.0')
            ->get(route('documents.download', $document));

        $response->assertDownload(
            $document->slug.'.pdf'
        );

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 1,
        ]);

        $this->assertDatabaseHas('download_logs', [
            'document_id' => $document->id,
            'user_id' => $owner->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Browser/1.0',
        ]);
    }

    /**
     * Pengguna lain tidak dapat mengunduh
     * dokumen yang masih pending.
     */
    public function test_other_user_cannot_download_pending_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $this->actingAs($otherUser)
            ->get(route('documents.download', $document))
            ->assertForbidden();

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 0,
        ]);

        $this->assertDatabaseMissing('download_logs', [
            'document_id' => $document->id,
        ]);
    }

    /**
     * Pengguna yang belum login tidak dapat mengunduh.
     */
    public function test_guest_cannot_download_document(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $this->get(route('documents.download', $document))
            ->assertRedirect(route('login'));
    }

    /**
     * File yang hilang menghasilkan 404.
     * Counter dan riwayat tidak boleh bertambah.
     */
    public function test_missing_file_does_not_create_download_log(): void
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
            ->get(route('documents.download', $document))
            ->assertNotFound();

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 0,
        ]);

        $this->assertDatabaseMissing('download_logs', [
            'document_id' => $document->id,
        ]);
    }

    /**
     * Pengguna lain dapat mengunduh dokumen approved.
     */
    public function test_other_user_can_download_approved_document(): void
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
            ->get(route('documents.download', $document));

        $response->assertDownload(
            $document->slug.'.pdf'
        );

        $this->assertDatabaseHas('download_logs', [
            'document_id' => $document->id,
            'user_id' => $otherUser->id,
        ]);

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'download_count' => 1,
        ]);
    }
}
