<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookmarkTest extends TestCase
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

    public function test_guest_is_redirected_to_login_for_bookmarks(): void
    {
        $document = $this->createDocument(Document::STATUS_APPROVED);

        $this->get(route('bookmarks.index'))->assertRedirect(route('login'));
        $this->post(route('bookmarks.store', $document))->assertRedirect(route('login'));
    }

    public function test_user_can_add_and_remove_bookmark(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument(Document::STATUS_APPROVED);

        $this->actingAs($user)
            ->post(route('bookmarks.store', $document))
            ->assertRedirect();

        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $user->id,
            'document_id' => $document->id,
        ]);

        $this->actingAs($user)
            ->get(route('bookmarks.index'))
            ->assertOk()
            ->assertSee($document->judul);

        $this->actingAs($user)
            ->delete(route('bookmarks.destroy', $document))
            ->assertRedirect();

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $user->id,
            'document_id' => $document->id,
        ]);
    }

    public function test_bookmark_is_not_duplicated_when_added_twice(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument(Document::STATUS_APPROVED);

        $this->actingAs($user)->post(route('bookmarks.store', $document));
        $this->actingAs($user)->post(route('bookmarks.store', $document));

        $this->assertDatabaseCount('bookmarks', 1);
    }

    public function test_user_cannot_bookmark_non_approved_document(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $pending = $this->createDocument(Document::STATUS_PENDING);

        $this->actingAs($user)
            ->post(route('bookmarks.store', $pending))
            ->assertNotFound();

        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_bookmarks_are_private_to_each_user(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);

        $saved = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Favorit Milik Pemilik',
        ]);
        $notSaved = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Bukan Favorit',
        ]);

        $this->actingAs($owner)->post(route('bookmarks.store', $saved));

        $this->actingAs($other)
            ->get(route('bookmarks.index'))
            ->assertOk()
            ->assertDontSee($saved->judul)
            ->assertDontSee($notSaved->judul);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(string $status, array $attributes = []): Document
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $filePath = 'documents/bookmark-'.fake()->uuid().'.pdf';

        Storage::disk('local')->put($filePath, '%PDF-1.4');

        return Document::query()->create(array_merge([
            'judul' => 'Dokumen Favorit',
            'abstrak' => 'Abstrak dokumen favorit.',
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
}
