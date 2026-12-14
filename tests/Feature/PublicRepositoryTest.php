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

class PublicRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private ProgramStudi $programStudi;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->category = Category::query()->create([
            'nama' => 'Jurnal',
            'slug' => 'jurnal',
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

    public function test_guest_can_browse_only_approved_documents(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Disetujui Untuk Publik',
        ]);

        $this->createDocument($owner, Document::STATUS_PENDING, [
            'judul' => 'Dokumen Pending Rahasia',
        ]);

        $this->createDocument($owner, Document::STATUS_REJECTED, [
            'judul' => 'Dokumen Ditolak Rahasia',
        ]);

        $this->get(route('repository.index'))
            ->assertOk()
            ->assertSee('Dokumen Disetujui Untuk Publik')
            ->assertDontSee('Dokumen Pending Rahasia')
            ->assertDontSee('Dokumen Ditolak Rahasia');
    }

    public function test_guest_cannot_open_non_approved_document_detail(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $pending = $this->createDocument($owner, Document::STATUS_PENDING);
        $rejected = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->get(route('repository.show', $pending))->assertNotFound();
        $this->get(route('repository.show', $rejected))->assertNotFound();
    }

    public function test_guest_can_open_approved_document_detail_and_view_is_counted_once(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $document = $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Detail Dokumen Publik',
            'abstrak' => 'Abstrak yang dapat dibaca publik.',
            'kata_kunci' => 'repository, publikasi',
        ]);

        $this->attachAuthor($document, 'Dr. Penulis Publik');

        $this->get(route('repository.show', $document))
            ->assertOk()
            ->assertSee('Detail Dokumen Publik')
            ->assertSee('Abstrak yang dapat dibaca publik.')
            ->assertSee('Dr. Penulis Publik')
            ->assertSee(route('repository.download', $document), false);

        $this->get(route('repository.show', $document))->assertOk();

        $this->assertSame(1, $document->fresh()->view_count);
        $this->assertDatabaseCount('document_views', 1);
    }

    public function test_search_by_title_returns_matching_documents_only(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Implementasi Kecerdasan Buatan',
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Analisis Kimia Organik',
        ]);

        $this->get(route('repository.index', ['q' => 'Kecerdasan Buatan']))
            ->assertOk()
            ->assertSee('Implementasi Kecerdasan Buatan')
            ->assertDontSee('Analisis Kimia Organik');
    }

    public function test_search_by_author_name_returns_matching_documents(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $document = $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Dengan Penulis Unik',
        ]);

        $this->attachAuthor($document, 'Profesor Nama Unik');

        $this->get(route('repository.index', ['q' => 'Profesor Nama Unik']))
            ->assertOk()
            ->assertSee('Dokumen Dengan Penulis Unik');
    }

    public function test_search_by_keyword_returns_matching_documents(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Bioteknologi',
            'kata_kunci' => 'bioteknologi, fermentasi',
        ]);

        $this->get(route('repository.index', ['q' => 'fermentasi']))
            ->assertOk()
            ->assertSee('Dokumen Bioteknologi');
    }

    public function test_filter_by_category_only_shows_documents_in_category(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $otherCategory = Category::query()->create([
            'nama' => 'Skripsi',
            'slug' => 'skripsi',
            'is_active' => true,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Kategori Jurnal',
            'category_id' => $this->category->id,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Kategori Skripsi',
            'category_id' => $otherCategory->id,
        ]);

        $this->get(route('repository.index', ['category' => 'jurnal']))
            ->assertOk()
            ->assertSee('Dokumen Kategori Jurnal')
            ->assertDontSee('Dokumen Kategori Skripsi');
    }

    public function test_filter_by_program_studi_only_shows_documents_in_program_studi(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $otherProgramStudi = ProgramStudi::query()->create([
            'kode' => 'KIM',
            'nama' => 'Kimia',
            'singkatan' => 'KIM',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Prodi Informatika',
            'program_studi_id' => $this->programStudi->id,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Prodi Kimia',
            'program_studi_id' => $otherProgramStudi->id,
        ]);

        $this->get(route('repository.index', ['prodi' => 'TI']))
            ->assertOk()
            ->assertSee('Dokumen Prodi Informatika')
            ->assertDontSee('Dokumen Prodi Kimia');
    }

    public function test_filter_by_year_only_shows_documents_from_that_year(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Tahun 2025',
            'tahun_terbit' => 2025,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Tahun 2026',
            'tahun_terbit' => 2026,
        ]);

        $this->get(route('repository.index', ['tahun' => 2025]))
            ->assertOk()
            ->assertSee('Dokumen Tahun 2025')
            ->assertDontSee('Dokumen Tahun 2026');
    }

    public function test_repository_index_is_paginated(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        for ($index = 1; $index <= 13; $index++) {
            $this->createDocument($owner, Document::STATUS_APPROVED, [
                'judul' => sprintf('Dokumen Pagination %02d', $index),
            ]);
        }

        $firstPage = $this->get(route('repository.index'));

        $firstPage->assertOk();
        $this->assertSame(13, $firstPage->viewData('documents')->total());
        $this->assertSame(12, $firstPage->viewData('documents')->count());

        $secondPage = $this->get(route('repository.index', ['page' => 2]));

        $secondPage->assertOk();
        $this->assertSame(1, $secondPage->viewData('documents')->count());
    }

    public function test_guest_can_preview_approved_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $response = $this->get(route('repository.preview', $document));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringContainsString(
            'inline',
            (string) $response->headers->get('Content-Disposition')
        );
    }

    public function test_guest_cannot_preview_pending_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_PENDING);

        $this->get(route('repository.preview', $document))->assertNotFound();
    }

    public function test_guest_can_download_approved_document_and_download_is_logged(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $this->get(route('repository.download', $document))
            ->assertDownload($document->slug.'.pdf');

        $this->assertSame(1, $document->fresh()->download_count);

        $this->assertDatabaseHas('download_logs', [
            'document_id' => $document->id,
            'user_id' => null,
            'ip_address' => '127.0.0.1',
        ]);
    }

    public function test_guest_cannot_download_pending_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_PENDING);

        $this->get(route('repository.download', $document))->assertNotFound();

        $this->assertDatabaseMissing('download_logs', [
            'document_id' => $document->id,
        ]);
    }

    public function test_preview_returns_not_found_when_file_is_missing(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED, [], false);

        $this->get(route('repository.preview', $document))->assertNotFound();
    }

    /**
     * Membuat dokumen pengujian.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(
        User $owner,
        string $status,
        array $attributes = [],
        bool $withFile = true
    ): Document {
        $filePath = 'documents/publik-'.fake()->uuid().'.pdf';

        if ($withFile) {
            Storage::disk('local')->put($filePath, "%PDF-1.4\nDokumen publik.");
        }

        return Document::query()->create(array_merge([
            'judul' => 'Dokumen Publik '.fake()->unique()->word(),
            'abstrak' => 'Abstrak dokumen publik.',
            'kata_kunci' => 'repository',
            'category_id' => $this->category->id,
            'program_studi_id' => $this->programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => 100,
            'uploaded_by' => $owner->id,
            'status' => $status,
            'approved_at' => $status === Document::STATUS_APPROVED ? now() : null,
        ], $attributes));
    }

    private function attachAuthor(Document $document, string $nama): Author
    {
        $author = Author::query()->create([
            'nama' => $nama,
            'jenis' => 'dosen',
            'program_studi_id' => $this->programStudi->id,
        ]);

        $document->authors()->attach($author->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        return $author;
    }
}
