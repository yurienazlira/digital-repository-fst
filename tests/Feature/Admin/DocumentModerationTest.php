<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentModerationTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private ProgramStudi $programStudi;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->category = Category::query()->create([
            'nama' => 'Kategori Moderasi',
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

    /**
     * Membuat akun admin.
     */
    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    /**
     * Membuat dokumen pengujian.
     */
    private function createDocument(
        User $owner,
        string $status = Document::STATUS_PENDING,
        bool $withFile = true
    ): Document {
        $filePath = 'documents/'.fake()->uuid().'.pdf';

        if ($withFile) {
            Storage::disk('local')->put(
                $filePath,
                "%PDF-1.4\nDokumen pengujian moderasi."
            );
        }

        return Document::query()->create([
            'judul' => 'Dokumen Moderasi '.fake()->uuid(),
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

    /**
     * Guest tidak boleh membuka antrean moderasi.
     */
    public function test_guest_cannot_access_moderation_queue(): void
    {
        $this->get(route('admin.documents.moderation.index'))
            ->assertRedirect(route('login'));
    }

    /**
     * Role selain admin tidak boleh mengakses moderasi.
     */
    public function test_non_admin_cannot_access_moderation(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        foreach (['dosen', 'mahasiswa', 'staff'] as $role) {
            $user = User::factory()->create([
                'role' => $role,
            ]);

            $this->actingAs($user)
                ->get(route('admin.documents.moderation.index'))
                ->assertForbidden();

            $this->actingAs($user)
                ->patch(route(
                    'admin.documents.moderation.approve',
                    $document
                ))
                ->assertForbidden();
        }
    }

    /**
     * Admin hanya melihat dokumen pending dalam antrean.
     */
    public function test_admin_sees_only_pending_documents(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $pending = $this->createDocument(
            $owner,
            Document::STATUS_PENDING
        );

        $approved = $this->createDocument(
            $owner,
            Document::STATUS_APPROVED
        );

        $this->actingAs($admin)
            ->get(route('admin.documents.moderation.index'))
            ->assertOk()
            ->assertSee($pending->judul)
            ->assertDontSee($approved->judul);
    }

    /**
     * Admin berhasil menyetujui dokumen.
     */
    public function test_admin_can_approve_pending_document(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $response = $this->actingAs($admin)
            ->patch(route(
                'admin.documents.moderation.approve',
                $document
            ));

        $response->assertRedirect(
            route('admin.documents.moderation.index')
        );

        $response->assertSessionHas('success');

        $document->refresh();

        $this->assertSame(
            Document::STATUS_APPROVED,
            $document->status
        );

        $this->assertSame(
            $admin->id,
            $document->approved_by
        );

        $this->assertNotNull($document->approved_at);

        $this->assertNull($document->rejected_reason);
    }

    /**
     * Admin berhasil menolak dokumen.
     */
    public function test_admin_can_reject_pending_document(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument($owner);

        $reason = 'Abstrak dokumen belum memenuhi ketentuan repository.';

        $response = $this->actingAs($admin)
            ->patch(
                route(
                    'admin.documents.moderation.reject',
                    $document
                ),
                [
                    'rejected_reason' => $reason,
                ]
            );

        $response->assertRedirect(
            route('admin.documents.moderation.index')
        );

        $response->assertSessionHas('success');

        $document->refresh();

        $this->assertSame(
            Document::STATUS_REJECTED,
            $document->status
        );

        $this->assertSame(
            $reason,
            $document->rejected_reason
        );

        $this->assertNull($document->approved_by);

        $this->assertNull($document->approved_at);
    }

    /**
     * Alasan penolakan wajib memiliki minimal 10 karakter.
     */
    public function test_rejection_requires_valid_reason(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'dosen',
        ]);

        $document = $this->createDocument($owner);

        $response = $this->actingAs($admin)
            ->from(route(
                'admin.documents.moderation.show',
                $document
            ))
            ->patch(
                route(
                    'admin.documents.moderation.reject',
                    $document
                ),
                [
                    'rejected_reason' => 'Buruk',
                ]
            );

        $response
            ->assertRedirect(route(
                'admin.documents.moderation.show',
                $document
            ))
            ->assertSessionHasErrors('rejected_reason');

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'status' => Document::STATUS_PENDING,
        ]);
    }

    /**
     * Dokumen yang sudah diproses tidak boleh disetujui kembali.
     */
    public function test_admin_cannot_approve_already_approved_document(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument(
            $owner,
            Document::STATUS_APPROVED
        );

        $this->actingAs($admin)
            ->patch(route(
                'admin.documents.moderation.approve',
                $document
            ))
            ->assertForbidden();

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'status' => Document::STATUS_APPROVED,
        ]);
    }

    /**
     * Admin tidak dapat menyetujui dokumen tanpa file PDF.
     */
    public function test_admin_cannot_approve_document_without_pdf(): void
    {
        $admin = $this->admin();

        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $document = $this->createDocument(
            $owner,
            Document::STATUS_PENDING,
            false
        );

        $response = $this->actingAs($admin)
            ->from(route(
                'admin.documents.moderation.show',
                $document
            ))
            ->patch(route(
                'admin.documents.moderation.approve',
                $document
            ));

        $response
            ->assertRedirect(route(
                'admin.documents.moderation.show',
                $document
            ))
            ->assertSessionHasErrors('document');

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'status' => Document::STATUS_PENDING,
        ]);
    }
}
