<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RepositoryController extends Controller
{
    /**
     * Jumlah dokumen per halaman pada repository publik.
     */
    private const PER_PAGE = 12;

    /**
     * Daftar dokumen yang sudah disetujui beserta pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $documents = $this->documentQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('repository.index', [
            'documents' => $documents,
            'filters' => $filters,
            ...$this->filterOptions(),
        ]);
    }

    /**
     * Detail dokumen publik. Hanya dokumen approved yang dapat diakses.
     */
    public function show(Request $request, Document $document): View
    {
        $this->ensureApproved($document);

        $document->recordView(
            $request->ip() ?? '0.0.0.0',
            $request->user()?->id
        );

        $document->load([
            'category',
            'programStudi',
            'authors.programStudi',
        ]);

        $relatedDocuments = Document::approved()
            ->with(['authors', 'category', 'programStudi'])
            ->whereKeyNot($document->getKey())
            ->when(
                $document->category_id !== null,
                fn (Builder $query) => $query->where('category_id', $document->category_id)
            )
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        $fileExists = Storage::disk('local')
            ->exists($document->file_path);

        return view('repository.show', compact(
            'document',
            'relatedDocuments',
            'fileExists'
        ));
    }

    /**
     * Menampilkan PDF dokumen approved langsung di browser.
     */
    public function preview(Document $document): StreamedResponse
    {
        $this->ensureApproved($document);

        $disk = Storage::disk('local');

        if (! $disk->exists($document->file_path)) {
            abort(404, __('ui.errors.pdf_not_found'));
        }

        return $disk->response(
            $document->file_path,
            $document->slug.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
            ],
            'inline'
        );
    }

    /**
     * Mengunduh PDF dokumen approved dan mencatat riwayat download.
     */
    public function download(
        Request $request,
        Document $document
    ): StreamedResponse {
        $this->ensureApproved($document);

        $disk = Storage::disk('local');

        if (! $disk->exists($document->file_path)) {
            abort(404, __('ui.errors.pdf_not_found'));
        }

        $userAgent = $request->userAgent();

        if ($userAgent !== null) {
            $userAgent = substr($userAgent, 0, 500);
        }

        DB::transaction(function () use (
            $document,
            $request,
            $userAgent
        ): void {
            $document->recordDownload(
                $request->ip() ?? '0.0.0.0',
                $request->user()?->id,
                $userAgent
            );
        });

        return $disk->download(
            $document->file_path,
            $document->slug.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
            ]
        );
    }

    /**
     * Daftar seluruh kategori koleksi aktif.
     */
    public function categories(): View
    {
        $categories = Category::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->get();

        return view('repository.categories', [
            'categories' => $categories,
            'totalDocuments' => Document::approved()->count(),
        ]);
    }

    /**
     * Detail koleksi berdasarkan slug kategori.
     */
    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        $filters = $this->filters($request);
        $filters['category'] = $category->slug;

        $documents = $this->documentQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('repository.category', [
            'category' => $category,
            'documents' => $documents,
            'filters' => $filters,
            ...$this->filterOptions(),
        ]);
    }

    /**
     * Daftar seluruh program studi aktif.
     */
    public function programStudis(): View
    {
        $programStudis = ProgramStudi::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->orderBy('nama')
            ->get();

        return view('repository.program-studis', [
            'programStudis' => $programStudis,
            'totalDocuments' => Document::approved()->count(),
        ]);
    }

    /**
     * Dokumen berdasarkan program studi.
     */
    public function programStudi(Request $request, ProgramStudi $programStudi): View
    {
        abort_unless($programStudi->is_active, 404);

        $filters = $this->filters($request);
        $filters['prodi'] = $programStudi->kode;

        $documents = $this->documentQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('repository.program-studi', [
            'programStudi' => $programStudi,
            'documents' => $documents,
            'filters' => $filters,
            ...$this->filterOptions(),
        ]);
    }

    /**
     * Halaman statistik repository publik.
     */
    public function statistics(): View
    {
        $stats = [
            'total_documents' => Document::approved()->count(),
            'total_categories' => Category::active()->count(),
            'total_program_studis' => ProgramStudi::active()->count(),
            'total_users' => User::count(),
            'total_views' => (int) Document::approved()->sum('view_count'),
            'total_downloads' => (int) Document::approved()->sum('download_count'),
        ];

        $categoryStats = Category::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->get();

        $programStudiStats = ProgramStudi::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->orderByDesc('approved_documents_count')
            ->orderBy('nama')
            ->get();

        $yearStats = Document::approved()
            ->selectRaw('tahun_terbit, COUNT(*) as total')
            ->groupBy('tahun_terbit')
            ->orderByDesc('tahun_terbit')
            ->get();

        $topDocuments = Document::approved()
            ->with(['authors', 'category', 'programStudi'])
            ->orderByDesc('view_count')
            ->orderByDesc('download_count')
            ->take(5)
            ->get();

        $topDownloaded = Document::approved()
            ->with(['authors', 'category', 'programStudi'])
            ->orderByDesc('download_count')
            ->orderByDesc('view_count')
            ->take(5)
            ->get();

        $usersByRole = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->orderByDesc('total')
            ->get();

        $uploadYearStats = Document::approved()
            ->get(['created_at'])
            ->filter(fn (Document $document): bool => $document->created_at !== null)
            ->groupBy(fn (Document $document): string => $document->created_at->format('Y'))
            ->map(fn (Collection $documents): int => $documents->count())
            ->sortKeysDesc();

        return view('repository.statistics', compact(
            'stats',
            'categoryStats',
            'programStudiStats',
            'yearStats',
            'topDocuments',
            'topDownloaded',
            'usersByRole',
            'uploadYearStats'
        ));
    }

    /**
     * Halaman tentang repository.
     */
    public function about(): View
    {
        return view('repository.about', [
            'stats' => [
                'total_documents' => Document::approved()->count(),
                'total_categories' => Category::active()->count(),
                'total_program_studis' => ProgramStudi::active()->count(),
            ],
        ]);
    }

    /**
     * Halaman panduan unggah karya.
     */
    public function guide(): View
    {
        return view('repository.guide', [
            'categories' => Category::active()->get(),
            'programStudis' => ProgramStudi::active()->orderBy('nama')->get(),
        ]);
    }

    /**
     * Query dasar dokumen publik beserta filter yang aktif.
     *
     * @param  array{q: string, category: string, prodi: string, tahun: int|null}  $filters
     */
    private function documentQuery(array $filters): Builder
    {
        return Document::query()
            ->approved()
            ->with(['authors', 'category', 'programStudi'])
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.$filters['q'].'%';

                $query->where(function (Builder $inner) use ($keyword, $filters): void {
                    $inner->where('judul', 'like', $keyword)
                        ->orWhere('abstrak', 'like', $keyword)
                        ->orWhere('kata_kunci', 'like', $keyword)
                        ->orWhereHas('authors', function (Builder $author) use ($keyword): void {
                            $author->where('nama', 'like', $keyword);
                        })
                        ->when(
                            preg_match('/^\d{4}$/', $filters['q']) === 1,
                            fn (Builder $yearQuery) => $yearQuery->orWhere('tahun_terbit', (int) $filters['q'])
                        );
                });
            })
            ->when($filters['category'] !== '', function (Builder $query) use ($filters): void {
                $query->whereHas('category', function (Builder $category) use ($filters): void {
                    $category->where('slug', $filters['category']);
                });
            })
            ->when($filters['prodi'] !== '', function (Builder $query) use ($filters): void {
                $query->whereHas('programStudi', function (Builder $programStudi) use ($filters): void {
                    $programStudi->where('kode', $filters['prodi']);
                });
            })
            ->when($filters['tahun'] !== null, function (Builder $query) use ($filters): void {
                $query->where('tahun_terbit', $filters['tahun']);
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at');
    }

    /**
     * Normalisasi parameter filter dari request.
     *
     * @return array{q: string, category: string, prodi: string, tahun: int|null}
     */
    private function filters(Request $request): array
    {
        $keyword = trim((string) $request->query('q', ''));

        if (mb_strlen($keyword) > 200) {
            $keyword = mb_substr($keyword, 0, 200);
        }

        $year = $request->query('tahun');
        $year = is_numeric($year) ? (int) $year : null;

        if ($year !== null && ($year < 1900 || $year > (int) now()->year)) {
            $year = null;
        }

        return [
            'q' => $keyword,
            'category' => trim((string) $request->query('category', '')),
            'prodi' => trim((string) $request->query('prodi', '')),
            'tahun' => $year,
        ];
    }

    /**
     * Data pilihan filter untuk sidebar.
     *
     * @return array{categories: Collection<int, Category>, programStudis: Collection<int, ProgramStudi>, years: Collection<int, int>}
     */
    private function filterOptions(): array
    {
        $categories = Category::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->get();

        $programStudis = ProgramStudi::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query): void {
                    $query->where('status', Document::STATUS_APPROVED);
                },
            ])
            ->orderBy('nama')
            ->get();

        $years = Document::approved()
            ->select('tahun_terbit')
            ->distinct()
            ->orderByDesc('tahun_terbit')
            ->pluck('tahun_terbit');

        return [
            'categories' => $categories,
            'programStudis' => $programStudis,
            'years' => $years,
        ];
    }

    /**
     * Pastikan hanya dokumen approved yang dapat diakses publik.
     */
    private function ensureApproved(Document $document): void
    {
        abort_unless(
            $document->status === Document::STATUS_APPROVED,
            404
        );
    }
}
