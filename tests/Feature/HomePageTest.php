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

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_homepage_displays_real_statistics_and_approved_documents(): void
    {
        $owner = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Karya Ilmiah Terpublikasi di Homepage',
        ]);

        $this->createDocument($owner, Document::STATUS_PENDING, [
            'judul' => 'Dokumen Pending Tidak Boleh Tampil',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Karya Ilmiah Terpublikasi di Homepage')
            ->assertDontSee('Dokumen Pending Tidak Boleh Tampil')
            ->assertSee('Total Dokumen')
            ->assertSee('Kategori Koleksi')
            ->assertSee('Program Studi')
            ->assertSee('Pengguna Terdaftar')
            ->assertDontSee('data-count="1240"', false)
            ->assertDontSee('data-count="3850"', false);
    }

    public function test_homepage_displays_popular_keywords_from_approved_documents(): void
    {
        $owner = User::factory()->create([
            'role' => 'dosen',
        ]);

        $this->createDocument($owner, Document::STATUS_APPROVED, [
            'judul' => 'Dokumen dengan Kata Kunci',
            'kata_kunci' => 'machine learning, data mining',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('machine learning')
            ->assertSee('data mining');
    }

    public function test_homepage_links_to_public_repository_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('repository.index'), false)
            ->assertSee(route('repository.categories'), false)
            ->assertSee(route('repository.program-studi.index'), false)
            ->assertSee(route('repository.statistics'), false)
            ->assertSee(route('repository.about'), false)
            ->assertSee(route('repository.guide'), false)
            ->assertSee(route('login'), false);
    }

    public function test_homepage_shows_register_action_for_guests_and_upload_action_for_authors(): void
    {
        // Pengunjung belum login melihat tombol Daftar, bukan tombol unggah.
        $this->get('/')
            ->assertOk()
            ->assertSee(route('register'), false)
            ->assertSee('Daftar')
            ->assertDontSee(route('documents.create'), false);

        // Pengunjung harus login sebelum mengakses halaman upload.
        $this->get(route('documents.create'))
            ->assertRedirect(route('login'));

        // Mahasiswa dapat melihat tombol unggah.
        $student = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($student)
            ->get('/')
            ->assertOk()
            ->assertSee(route('documents.create'), false)
            ->assertSee('Unggah Karya');

        // Dosen juga dapat melihat tombol unggah.
        $lecturer = User::factory()->create([
            'role' => 'dosen',
        ]);

        $this->actingAs($lecturer)
            ->get('/')
            ->assertOk()
            ->assertSee(route('documents.create'), false)
            ->assertSee('Unggah Karya');

        // Admin hanya mendapatkan akses Kelola Dokumen.
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee(route('documents.index'), false)
            ->assertSee('Kelola Dokumen')
            ->assertDontSee(route('documents.create'), false);
    }

    /**
     * Membuat dokumen pengujian beserta referensi yang dibutuhkan.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function createDocument(
        User $owner,
        string $status,
        array $attributes = []
    ): Document {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'kategori-homepage'],
            [
                'nama' => 'Kategori Homepage',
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

        $filePath = 'documents/homepage-'.fake()->uuid().'.pdf';

        Storage::disk('local')->put(
            $filePath,
            "%PDF-1.4\nDokumen homepage."
        );

        $document = Document::query()->create(array_merge([
            'judul' => 'Dokumen Homepage',
            'abstrak' => 'Abstrak dokumen homepage untuk pengujian.',
            'category_id' => $category->id,
            'program_studi_id' => $programStudi->id,
            'tahun_terbit' => 2026,
            'bahasa' => 'indonesia',
            'file_path' => $filePath,
            'file_size' => 100,
            'uploaded_by' => $owner->id,
            'status' => $status,
            'approved_at' => $status === Document::STATUS_APPROVED
                ? now()
                : null,
        ], $attributes));

        $author = Author::query()->create([
            'nama' => 'Penulis Homepage',
            'jenis' => 'mahasiswa',
            'program_studi_id' => $programStudi->id,
        ]);

        $document->authors()->attach($author->id, [
            'urutan' => 1,
            'peran' => 'utama',
        ]);

        return $document;
    }
}
