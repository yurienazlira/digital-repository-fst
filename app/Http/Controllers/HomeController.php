<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama Digital Repository.
     */
    public function index(): View
    {
        // Statistik repository
        $stats = [
            'total_documents' => Document::approved()->count(),

            'total_categories' => Category::active()->count(),

            'total_program_studis' => ProgramStudi::active()->count(),

            'total_users' => User::count(),
        ];

        // Kategori aktif beserta jumlah dokumen yang disetujui
        $categories = Category::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query) {
                    $query->where(
                        'status',
                        Document::STATUS_APPROVED
                    );
                },
            ])
            ->get();

        // Program studi aktif beserta jumlah dokumen
        $programStudis = ProgramStudi::active()
            ->withCount([
                'documents as approved_documents_count' => function ($query) {
                    $query->where(
                        'status',
                        Document::STATUS_APPROVED
                    );
                },
            ])
            ->orderBy('nama')
            ->get();

        // Dokumen unggulan dan dokumen terbaru
        $featuredDocuments = Document::approved()
            ->with([
                'authors',
                'category',
                'programStudi',
            ])
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        // Kata kunci populer dihitung dari metadata dokumen approved.
        $popularKeywords = $this->popularKeywords();

        return view('home', compact(
            'stats',
            'categories',
            'programStudis',
            'featuredDocuments',
            'popularKeywords'
        ));
    }

    /**
     * Mengambil kata kunci yang paling sering muncul pada dokumen approved.
     *
     * @return Collection<int, string>
     */
    private function popularKeywords(): Collection
    {
        return Document::approved()
            ->whereNotNull('kata_kunci')
            ->pluck('kata_kunci')
            ->flatMap(function (string $keywords): array {
                return preg_split('/[,;]+/', $keywords) ?: [];
            })
            ->map(fn (string $keyword): string => trim($keyword))
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(8)
            ->keys()
            ->values();
    }
}
