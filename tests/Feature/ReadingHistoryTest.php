<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentView;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReadingHistoryTest extends TestCase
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

    public function test_guest_is_redirected_to_login_for_history(): void
    {
        $this->get(route('history.index'))->assertRedirect(route('login'));
    }

    public function test_opening_document_records_history_for_logged_in_user(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Riwayat Pengguna',
        ]);

        $this->actingAs($user)->get(route('repository.show', $document))->assertOk();

        $this->assertDatabaseHas('document_views', [
            'document_id' => $document->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Dokumen Riwayat Pengguna');
    }

    public function test_history_is_private_to_each_user(): void
    {
        $reader = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);

        $document = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Dibaca Pembaca',
        ]);

        $this->actingAs($reader)->get(route('repository.show', $document));

        $this->actingAs($other)
            ->get(route('history.index'))
            ->assertOk()
            ->assertDontSee('Dokumen Dibaca Pembaca');
    }

    public function test_anonymous_guest_history_is_not_attached_to_users(): void
    {
        $document = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Tamu',
        ]);

        $this->get(route('repository.show', $document))->assertOk();

        $this->assertDatabaseHas('document_views', [
            'document_id' => $document->id,
            'user_id' => null,
        ]);

        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->assertDontSee('Dokumen Tamu');
    }

    public function test_non_approved_documents_are_excluded_from_history(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $pending = $this->createDocument(Document::STATUS_PENDING, [
            'judul' => 'Dokumen Pending Riwayat',
        ]);

        DocumentView::query()->create([
            'document_id' => $pending->id,
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
        ]);

        $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->assertDontSee('Dokumen Pending Riwayat');
    }

    public function test_history_orders_newest_access_first_and_deduplicates(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $first = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Pertama',
        ]);
        $second = $this->createDocument(Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Kedua',
        ]);

        $this->actingAs($user)->get(route('repository.show', $first));
        $this->travel(5)->minutes();
        $this->actingAs($user)->get(route('repository.show', $second));

        // Membuka ulang dokumen pertama memindahkannya ke urutan teratas.
        $this->travel(5)->minutes();
        $this->actingAs($user)->get(route('repository.show', $first));

        $this->assertSame(2, DocumentView::query()->where('user_id', $user->id)->count());

        $content = $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->getContent();

        $positionFirst = strpos($content, 'Dokumen Pertama');
        $positionSecond = strpos($content, 'Dokumen Kedua');

        $this->assertNotFalse($positionFirst);
        $this->assertNotFalse($positionSecond);
        $this->assertLessThan($positionSecond, $positionFirst);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(string $status, array $attributes = []): Document
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $filePath = 'documents/history-'.fake()->uuid().'.pdf';

        Storage::disk('local')->put($filePath, '%PDF-1.4');

        return Document::query()->create(array_merge([
            'judul' => 'Dokumen Riwayat',
            'abstrak' => 'Abstrak dokumen riwayat.',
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
