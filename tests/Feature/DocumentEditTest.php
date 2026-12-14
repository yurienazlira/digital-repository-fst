<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DocumentEditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_owner_can_open_edit_page_for_rejected_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $document->update([
            'rejected_reason' => 'Perbaiki format penulisan abstrak.',
        ]);

        $this->attachAuthor($document, 'Penulis Awal', 'utama', 1);

        $this->actingAs($owner)
            ->get(route('documents.edit', $document))
            ->assertOk()
            ->assertSee('Edit Dokumen')
            ->assertSee($document->judul)
            ->assertSee('Penulis Awal')
            ->assertSee(basename($document->file_path))
            ->assertSee('Simpan Perubahan')
            ->assertSee('Perbaiki format penulisan abstrak.');
    }

    public function test_create_page_still_renders_shared_form(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)
            ->get(route('documents.create'))
            ->assertOk()
            ->assertSee('Unggah Dokumen')
            ->assertSee('name="judul"', false)
            ->assertSee('name="authors[0][nama]"', false)
            ->assertSee('Kirim Dokumen');
    }

    public function test_other_user_cannot_open_edit_page(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->actingAs($other)
            ->get(route('documents.edit', $document))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('documents.update', $document), $this->payload($document))
            ->assertForbidden();
    }

    public function test_owner_cannot_edit_approved_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $this->actingAs($owner)
            ->get(route('documents.edit', $document))
            ->assertForbidden();
    }

    public function test_owner_cannot_edit_pending_document(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_PENDING);

        $this->actingAs($owner)
            ->get(route('documents.edit', $document))
            ->assertForbidden();
    }

    public function test_owner_can_update_document_metadata(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'judul' => 'Judul Dokumen Diperbarui',
                'abstrak' => 'Abstrak yang sudah diperbaiki.',
                'kata_kunci' => 'repository, perbaikan',
                'tahun_terbit' => 2025,
                'halaman' => 150,
                'isbn_issn' => '978-602-1234-56-7',
                'penerbit' => 'Penerbit FST',
                'volume' => '12',
                'nomor' => '3',
                'doi' => '10.1234/contoh',
            ]));

        $response
            ->assertRedirect(route('documents.index'))
            ->assertSessionHas('success');

        $document->refresh();

        $this->assertSame('Judul Dokumen Diperbarui', $document->judul);
        $this->assertSame('Abstrak yang sudah diperbaiki.', $document->abstrak);
        $this->assertSame('repository, perbaikan', $document->kata_kunci);
        $this->assertSame(2025, $document->tahun_terbit);
        $this->assertSame(150, $document->halaman);
        $this->assertSame('978-602-1234-56-7', $document->isbn_issn);
        $this->assertSame('Penerbit FST', $document->penerbit);
        $this->assertSame('12', $document->volume);
        $this->assertSame('3', $document->nomor);
        $this->assertSame('10.1234/contoh', $document->doi);
    }

    public function test_owner_can_update_multiple_authors_with_roles_and_order(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->attachAuthor($document, 'Penulis Lama', 'utama', 1);

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'authors' => [
                    $this->authorPayload('Penulis Baru', 'utama', $document),
                    $this->authorPayload('Pembimbing Satu', 'pembimbing', $document),
                    $this->authorPayload('Penguji Satu', 'penguji', $document),
                ],
            ]));

        $response->assertRedirect(route('documents.index'));

        $document->refresh()->load('authors');

        $this->assertCount(3, $document->authors);
        $this->assertSame(
            ['Penulis Baru', 'Pembimbing Satu', 'Penguji Satu'],
            $document->authors->pluck('nama')->all()
        );
        $this->assertSame(
            ['utama', 'pembimbing', 'penguji'],
            $document->authors->pluck('pivot.peran')->all()
        );
        $this->assertSame(
            [1, 2, 3],
            $document->authors->pluck('pivot.urutan')->all()
        );

        $this->assertDatabaseMissing('authors', [
            'nama' => 'Penulis Lama',
        ]);
    }

    public function test_author_shared_with_another_document_is_not_modified_or_deleted(): void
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
            ->put(route('documents.update', $documentA), $this->payload($documentA, [
                'authors' => [
                    $this->authorPayload('Nama Berubah', 'utama', $documentA),
                ],
            ]))
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseHas('authors', [
            'id' => $sharedAuthor->id,
            'nama' => 'Penulis Bersama',
        ]);

        $documentA->refresh()->load('authors');
        $documentB->refresh()->load('authors');

        $this->assertCount(1, $documentA->authors);
        $this->assertSame('Nama Berubah', $documentA->authors->first()->nama);
        $this->assertNotSame($sharedAuthor->id, $documentA->authors->first()->id);

        $this->assertCount(1, $documentB->authors);
        $this->assertSame('Penulis Bersama', $documentB->authors->first()->nama);
    }

    public function test_removed_exclusive_author_is_deleted(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->attachAuthor($document, 'Penulis Utama', 'utama', 1);
        $removed = $this->attachAuthor($document, 'Penulis Dihapus', 'pendamping', 2);

        $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'authors' => [
                    $this->authorPayload('Penulis Utama', 'utama', $document),
                ],
            ]))
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseMissing('authors', [
            'id' => $removed->id,
        ]);
    }

    public function test_owner_can_replace_pdf_file(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $oldPath = $document->file_path;

        $newFile = UploadedFile::fake()->create(
            'dokumen-baru.pdf',
            100,
            'application/pdf'
        );

        $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'file' => $newFile,
            ]))
            ->assertRedirect(route('documents.index'));

        $document->refresh();

        $this->assertNotSame($oldPath, $document->file_path);
        $this->assertSame(102400, $document->file_size);

        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_old_pdf_is_kept_when_file_is_not_replaced(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $oldPath = $document->file_path;

        $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'judul' => 'Judul Baru Tanpa Ganti PDF',
            ]))
            ->assertRedirect(route('documents.index'));

        $document->refresh();

        $this->assertSame($oldPath, $document->file_path);
        Storage::disk('local')->assertExists($oldPath);
        $this->assertSame(
            'isi-pdf-lama',
            Storage::disk('local')->get($oldPath)
        );
    }

    public function test_old_pdf_is_not_deleted_when_transaction_fails(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $oldPath = $document->file_path;

        $this->attachAuthor($document, 'Penulis Lama', 'utama', 1);

        Author::saving(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi.');
        });

        $newFile = UploadedFile::fake()->create(
            'dokumen-baru.pdf',
            100,
            'application/pdf'
        );

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'judul' => 'Judul Gagal Disimpan',
                'file' => $newFile,
            ]));

        $response->assertSessionHasErrors('file');

        Storage::disk('local')->assertExists($oldPath);
        $this->assertSame(
            [$oldPath],
            Storage::disk('local')->allFiles('documents')
        );

        $document->refresh();

        $this->assertSame('Dokumen Pengujian Edit', $document->judul);
        $this->assertSame(Document::STATUS_REJECTED, $document->status);
    }

    public function test_rejected_document_becomes_pending_after_resubmission(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document))
            ->assertRedirect(route('documents.index'));

        $this->assertSame(
            Document::STATUS_PENDING,
            $document->fresh()->status
        );
    }

    public function test_resubmission_clears_rejection_and_approval_metadata(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $document->update([
            'approved_by' => $admin->id,
            'approved_at' => now()->subDay(),
            'rejected_reason' => 'Abstrak belum lengkap.',
        ]);

        $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document))
            ->assertRedirect(route('documents.index'));

        $document->refresh();

        $this->assertNull($document->rejected_reason);
        $this->assertNull($document->approved_by);
        $this->assertNull($document->approved_at);
    }

    public function test_non_pdf_file_is_rejected(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $oldPath = $document->file_path;

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'file' => UploadedFile::fake()->create(
                    'dokumen.txt',
                    10,
                    'text/plain'
                ),
            ]));

        $response->assertSessionHasErrors('file');

        $document->refresh();

        $this->assertSame($oldPath, $document->file_path);
        Storage::disk('local')->assertExists($oldPath);
    }

    public function test_pdf_larger_than_20_mb_is_rejected(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'file' => UploadedFile::fake()->create(
                    'dokumen-besar.pdf',
                    20481,
                    'application/pdf'
                ),
            ]));

        $response->assertSessionHasErrors('file');
    }

    public function test_validation_failure_does_not_damage_existing_data(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_REJECTED);
        $oldPath = $document->file_path;

        $this->attachAuthor($document, 'Penulis Lama', 'utama', 1);

        $response = $this->actingAs($owner)
            ->put(route('documents.update', $document), $this->payload($document, [
                'judul' => 'Judul Tetap Terisi',
                'tahun_terbit' => now()->year + 1,
            ]));

        $response->assertSessionHasErrors('tahun_terbit');

        $this->actingAs($owner)
            ->get(route('documents.edit', $document))
            ->assertOk()
            ->assertSee('Judul Tetap Terisi');

        $document->refresh()->load('authors');

        $this->assertSame('Dokumen Pengujian Edit', $document->judul);
        $this->assertSame(Document::STATUS_REJECTED, $document->status);
        $this->assertSame($oldPath, $document->file_path);
        Storage::disk('local')->assertExists($oldPath);

        $this->assertCount(1, $document->authors);
        $this->assertSame('Penulis Lama', $document->authors->first()->nama);
    }

    public function test_admin_can_edit_approved_document_without_losing_approval(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $approvedAt = now()->subDay()->startOfSecond();

        $document->update([
            'approved_by' => $admin->id,
            'approved_at' => $approvedAt,
        ]);

        $this->actingAs($admin)
            ->get(route('documents.edit', $document))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('documents.update', $document), $this->payload($document, [
                'judul' => 'Judul Diperbarui Admin',
            ]))
            ->assertRedirect(route('documents.index'));

        $document->refresh();

        $this->assertSame('Judul Diperbarui Admin', $document->judul);
        $this->assertSame(Document::STATUS_APPROVED, $document->status);
        $this->assertSame($admin->id, $document->approved_by);
        $this->assertTrue($document->approved_at->equalTo($approvedAt));
    }

    /**
     * Membuat dokumen pengujian.
     */
    private function createDocument(
        User $owner,
        string $status,
        string $filePath = 'documents/dokumen-lama.pdf'
    ): Document {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'kategori-pengujian'],
            [
                'nama' => 'Kategori Pengujian',
                'is_active' => true,
            ]
        );

        $programStudi = ProgramStudi::query()->firstOrCreate(
            ['kode' => 'TI'],
            [
                'nama' => 'Teknik Informatika',
                'singkatan' => 'TI',
                'jenjang' => 'S1',
                'is_active' => true,
            ]
        );

        Storage::disk('local')->put($filePath, 'isi-pdf-lama');

        return Document::query()->create([
            'judul' => 'Dokumen Pengujian Edit',
            'abstrak' => 'Abstrak awal.',
            'kata_kunci' => 'pengujian',
            'category_id' => $category->id,
            'program_studi_id' => $programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => strlen('isi-pdf-lama'),
            'uploaded_by' => $owner->id,
            'status' => $status,
        ]);
    }

    /**
     * Menambahkan author ke dokumen.
     */
    private function attachAuthor(
        Document $document,
        string $nama,
        string $peran,
        int $urutan
    ): Author {
        $author = Author::query()->create([
            'nama' => $nama,
            'jenis' => 'mahasiswa',
            'program_studi_id' => $document->program_studi_id,
        ]);

        $document->authors()->attach($author->id, [
            'urutan' => $urutan,
            'peran' => $peran,
        ]);

        return $author;
    }

    /**
     * Payload valid untuk update dokumen.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(Document $document, array $overrides = []): array
    {
        $document->loadMissing('authors');

        $authors = $document->authors
            ->map(fn (Author $author): array => [
                'nama' => $author->nama,
                'email' => $author->email,
                'nim_nip' => $author->nim_nip,
                'jenis' => $author->jenis,
                'program_studi_id' => $author->program_studi_id,
                'instansi' => $author->instansi,
                'peran' => $author->pivot->peran,
            ])
            ->all();

        if ($authors === []) {
            $authors = [
                $this->authorPayload('Penulis Utama', 'utama', $document),
            ];
        }

        return array_merge([
            'judul' => $document->judul,
            'abstrak' => $document->abstrak,
            'kata_kunci' => $document->kata_kunci,
            'category_id' => $document->category_id,
            'program_studi_id' => $document->program_studi_id,
            'tahun_terbit' => $document->tahun_terbit,
            'bahasa' => $document->bahasa,
            'halaman' => $document->halaman,
            'isbn_issn' => $document->isbn_issn,
            'penerbit' => $document->penerbit,
            'volume' => $document->volume,
            'nomor' => $document->nomor,
            'doi' => $document->doi,
            'authors' => $authors,
        ], $overrides);
    }

    /**
     * Payload satu author.
     *
     * @return array<string, mixed>
     */
    private function authorPayload(
        string $nama,
        string $peran,
        Document $document
    ): array {
        return [
            'nama' => $nama,
            'email' => null,
            'nim_nip' => null,
            'jenis' => 'mahasiswa',
            'program_studi_id' => $document->program_studi_id,
            'instansi' => null,
            'peran' => $peran,
        ];
    }
}
