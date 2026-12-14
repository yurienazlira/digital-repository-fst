<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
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
            'deskripsi' => 'Koleksi jurnal ilmiah.',
            'is_active' => true,
        ]);

        $this->programStudi = ProgramStudi::query()->create([
            'kode' => 'TI',
            'nama' => 'Teknik Informatika',
            'singkatan' => 'TI',
            'jenjang' => 'S1',
            'deskripsi' => 'Program Studi Teknik Informatika.',
            'is_active' => true,
        ]);
    }

    public function test_categories_page_lists_active_collections_with_counts(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED);

        Category::query()->create([
            'nama' => 'Kategori Nonaktif',
            'slug' => 'kategori-nonaktif',
            'is_active' => false,
        ]);

        $this->get(route('repository.categories'))
            ->assertOk()
            ->assertSee('Kategori Koleksi')
            ->assertSee('Jurnal')
            ->assertSee('1 dokumen')
            ->assertDontSee('Kategori Nonaktif')
            ->assertSee(route('repository.category', $this->category), false);
    }

    public function test_category_page_shows_only_approved_documents_in_that_category(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $otherCategory = Category::query()->create([
            'nama' => 'Skripsi',
            'slug' => 'skripsi',
            'is_active' => true,
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Jurnal Disetujui',
        ]);

        $this->createDocument($owner, Document::STATUS_PENDING, [
            'judul' => 'Jurnal Pending',
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Skripsi Disetujui',
            'category_id' => $otherCategory->id,
        ]);

        $this->get(route('repository.category', $this->category))
            ->assertOk()
            ->assertSee('Koleksi Jurnal')
            ->assertSee('Jurnal Disetujui')
            ->assertDontSee('Jurnal Pending')
            ->assertDontSee('Skripsi Disetujui');
    }

    public function test_inactive_category_returns_not_found(): void
    {
        $inactive = Category::query()->create([
            'nama' => 'Kategori Nonaktif',
            'slug' => 'kategori-nonaktif',
            'is_active' => false,
        ]);

        $this->get(route('repository.category', $inactive))->assertNotFound();
    }

    public function test_program_studi_page_lists_active_programs_with_counts(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $this->createDocument($owner, Document::STATUS_APPROVED);

        ProgramStudi::query()->create([
            'kode' => 'XXX',
            'nama' => 'Program Nonaktif',
            'jenjang' => 'S1',
            'is_active' => false,
        ]);

        $this->get(route('repository.program-studi.index'))
            ->assertOk()
            ->assertSee('Program Studi FST')
            ->assertSee('Teknik Informatika')
            ->assertSee('1 dokumen')
            ->assertDontSee('Program Nonaktif')
            ->assertSee(route('repository.program-studi.show', $this->programStudi), false);
    }

    public function test_program_studi_page_shows_only_approved_documents_in_that_program(): void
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
            'judul' => 'Dokumen Informatika Disetujui',
        ]);

        $this->createDocument($owner, Document::STATUS_PENDING, [
            'judul' => 'Dokumen Informatika Pending',
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Kimia Disetujui',
            'program_studi_id' => $otherProgramStudi->id,
        ]);

        $this->get(route('repository.program-studi.show', $this->programStudi))
            ->assertOk()
            ->assertSee('Dokumen Informatika Disetujui')
            ->assertDontSee('Dokumen Informatika Pending')
            ->assertDontSee('Dokumen Kimia Disetujui');
    }

    public function test_inactive_program_studi_returns_not_found(): void
    {
        $inactive = ProgramStudi::query()->create([
            'kode' => 'XXX',
            'nama' => 'Program Nonaktif',
            'jenjang' => 'S1',
            'is_active' => false,
        ]);

        $this->get(route('repository.program-studi.show', $inactive))->assertNotFound();
    }

    public function test_statistics_page_renders_real_data(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);

        $document = $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen Statistik',
        ]);

        $document->update([
            'view_count' => 7,
            'download_count' => 3,
        ]);

        $this->get(route('repository.statistics'))
            ->assertOk()
            ->assertSee('Statistik Repository')
            ->assertSee('Total Dokumen')
            ->assertSee('Total Kunjungan')
            ->assertSee('Total Unduhan')
            ->assertSee('Dokumen Paling Banyak Dibaca')
            ->assertSee('Dokumen Paling Banyak Diunduh')
            ->assertSee('Dokumen per Program Studi')
            ->assertSee('Pengguna berdasarkan Role')
            ->assertSee('Perkembangan Unggahan Dokumen per Tahun')
            ->assertSee('Dokumen Statistik');
    }

    public function test_about_page_renders(): void
    {
        $this->get(route('repository.about'))
            ->assertOk()
            ->assertSee('Tentang Repository')
            ->assertSee('Kebijakan Privasi')
            ->assertSee('Syarat Penggunaan');
    }

    public function test_guide_page_renders(): void
    {
        $this->get(route('repository.guide'))
            ->assertOk()
            ->assertSee('Panduan Unggah Karya')
            ->assertSee('Format file wajib')
            ->assertSee('20 MB')
            ->assertSee('Jurnal');
    }

    /**
     * Membuat dokumen pengujian.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(
        User $owner,
        string $status,
        array $attributes = []
    ): Document {
        $filePath = 'documents/halaman-'.fake()->uuid().'.pdf';

        Storage::disk('local')->put($filePath, "%PDF-1.4\nDokumen halaman publik.");

        return Document::query()->create(array_merge([
            'judul' => 'Dokumen Halaman '.fake()->unique()->word(),
            'abstrak' => 'Abstrak dokumen halaman publik.',
            'kata_kunci' => 'publikasi',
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
