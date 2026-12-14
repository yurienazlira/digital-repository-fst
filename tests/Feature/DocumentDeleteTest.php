<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentDeleteTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private ProgramStudi $programStudi;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->category = Category::query()->create([
            'nama' => 'Kategori Hapus',
            'is_active' => true,
        ]);

        $this->programStudi = ProgramStudi::query()->create([
            'kode' => 'TI',
            'nama' => 'Teknik Informatika',
            'singkatan' => 'TI',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    public function test_owner_can_delete_rejected_document_with_file_and_exclusive_author(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $filePath = $document->file_path;

        $author = $this->attachAuthor($document, 'Penulis Eksklusif');

        $this->actingAs($owner)
            ->delete(route('documents.destroy', $document))
            ->assertRedirect(route('documents.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('documents', ['id' => $document->id]);

        Storage::disk('local')->assertMissing($filePath);

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
        $this->assertDatabaseMissing('document_authors', [
            'document_id' => $document->id,
        ]);
    }

    public function test_owner_cannot_delete_approved_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $this->actingAs($owner)
            ->delete(route('documents.destroy', $document))
            ->assertForbidden();

        $this->assertNotSoftDeleted('documents', ['id' => $document->id]);
    }

    public function test_other_user_cannot_delete_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->actingAs($other)
            ->delete(route('documents.destroy', $document))
            ->assertForbidden();

        $this->assertNotSoftDeleted('documents', ['id' => $document->id]);
    }

    public function test_admin_can_delete_approved_document(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);
        $filePath = $document->file_path;

        $this->actingAs($admin)
            ->delete(route('documents.destroy', $document))
            ->assertRedirect(route('documents.index'));

        $this->assertSoftDeleted('documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($filePath);
    }

    public function test_shared_pdf_file_is_not_deleted_when_other_document_uses_it(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $sharedPath = 'documents/berkas-bersama.pdf';
        Storage::disk('local')->put($sharedPath, "%PDF-1.4\nBerkas bersama.");

        $documentA = $this->createDocument($owner, Document::STATUS_REJECTED, $sharedPath);
        $documentB = $this->createDocument($owner, Document::STATUS_REJECTED, $sharedPath);

        $this->actingAs($owner)
            ->delete(route('documents.destroy', $documentA))
            ->assertRedirect(route('documents.index'));

        Storage::disk('local')->assertExists($sharedPath);

        $this->assertNotSoftDeleted('documents', ['id' => $documentB->id]);
    }

    public function test_shared_author_is_not_deleted_when_document_is_deleted(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $documentA = $this->createDocument($owner, Document::STATUS_REJECTED);
        $documentB = $this->createDocument($owner, Document::STATUS_REJECTED);

        $sharedAuthor = Author::query()->create([
            'nama' => 'Penulis Bersama',
            'jenis' => 'dosen',
        ]);

        $documentA->authors()->attach($sharedAuthor->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        $documentB->authors()->attach($sharedAuthor->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        $this->actingAs($owner)
            ->delete(route('documents.destroy', $documentA))
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseHas('authors', [
            'id' => $sharedAuthor->id,
            'nama' => 'Penulis Bersama',
        ]);

        $this->assertDatabaseHas('document_authors', [
            'document_id' => $documentB->id,
            'author_id' => $sharedAuthor->id,
        ]);
    }

    public function test_delete_confirmation_is_available_on_documents_page(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->actingAs($owner)
            ->get(route('documents.index'))
            ->assertOk()
            ->assertSee(route('documents.destroy', $document), false)
            ->assertSee('Hapus', false)
            ->assertSee('confirm(', false);
    }

    public function test_guest_cannot_delete_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->delete(route('documents.destroy', $document))
            ->assertRedirect(route('login'));

        $this->assertNotSoftDeleted('documents', ['id' => $document->id]);
    }

    /**
     * Membuat dokumen pengujian.
     */
    private function createDocument(
        User $owner,
        string $status,
        ?string $filePath = null
    ): Document {
        $filePath ??= 'documents/hapus-'.fake()->uuid().'.pdf';

        Storage::disk('local')->put($filePath, "%PDF-1.4\nDokumen hapus.");

        return Document::query()->create([
            'judul' => 'Dokumen Hapus '.fake()->unique()->word(),
            'abstrak' => 'Abstrak dokumen hapus.',
            'category_id' => $this->category->id,
            'program_studi_id' => $this->programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => 100,
            'uploaded_by' => $owner->id,
            'status' => $status,
        ]);
    }

    private function attachAuthor(Document $document, string $nama): Author
    {
        $author = Author::query()->create([
            'nama' => $nama,
            'jenis' => 'mahasiswa',
            'program_studi_id' => $this->programStudi->id,
        ]);

        $document->authors()->attach($author->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        return $author;
    }
}
