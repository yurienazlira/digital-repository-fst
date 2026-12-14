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

class DocumentStabilizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_admin_cannot_access_upload_routes_and_does_not_see_upload_button(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('documents.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('documents.index'))
            ->assertOk()
            ->assertDontSee('Unggah Dokumen')
            ->assertSee('Antrean Moderasi');
    }

    public function test_dosen_and_mahasiswa_see_upload_button(): void
    {
        foreach (['dosen', 'mahasiswa'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('documents.index'))
                ->assertOk()
                ->assertSee('Unggah Dokumen');
        }
    }

    public function test_opening_document_detail_records_view_once_per_ip(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED);

        $this->actingAs($owner)
            ->get(route('documents.show', $document))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('documents.show', $document))
            ->assertOk();

        $this->assertSame(1, $document->fresh()->view_count);
        $this->assertDatabaseCount('document_views', 1);
    }

    public function test_document_list_shows_author_names(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner);

        $author = Author::query()->create([
            'nama' => 'Dr. Siti Aminah',
            'jenis' => 'dosen',
        ]);

        $document->authors()->attach($author->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        $this->actingAs($owner)
            ->get(route('documents.index'))
            ->assertOk()
            ->assertSee('Dr. Siti Aminah');
    }

    public function test_document_detail_shows_volume_and_nomor(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, Document::STATUS_APPROVED, [
            'volume' => 'Volume-IX',
            'nomor' => 'Nomor-7',
        ]);

        $this->actingAs($owner)
            ->get(route('documents.show', $document))
            ->assertOk()
            ->assertSee('Volume')
            ->assertSee('Volume-IX')
            ->assertSee('Nomor')
            ->assertSee('Nomor-7');
    }

    public function test_moderation_success_message_is_rendered(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner);

        $this->actingAs($admin)
            ->followingRedirects()
            ->patch(route('admin.documents.moderation.approve', $document))
            ->assertOk()
            ->assertSee('Dokumen berhasil disetujui');
    }

    public function test_moderation_error_message_is_rendered(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $document = $this->createDocument($owner, withFile: false);

        $this->actingAs($admin)
            ->from(route('admin.documents.moderation.show', $document))
            ->followingRedirects()
            ->patch(route('admin.documents.moderation.approve', $document))
            ->assertOk()
            ->assertSee('Dokumen tidak dapat disetujui karena file PDF tidak ditemukan.');
    }

    public function test_user_delete_error_message_is_rendered(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->followingRedirects()
            ->delete(route('admin.users.destroy', $admin))
            ->assertOk()
            ->assertSee('Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
    }

    /**
     * Membuat dokumen pengujian.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(
        User $owner,
        string $status = Document::STATUS_PENDING,
        array $attributes = [],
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

        $filePath = 'documents/stabilisasi-pengujian.pdf';

        if ($withFile) {
            Storage::disk('local')->put(
                $filePath,
                "%PDF-1.4\nDokumen stabilisasi pengujian."
            );
        }

        return Document::query()->create(array_merge([
            'judul' => 'Dokumen Pengujian Stabilisasi',
            'category_id' => $category->id,
            'program_studi_id' => $programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => 100,
            'uploaded_by' => $owner->id,
            'status' => $status,
        ], $attributes));
    }
}
