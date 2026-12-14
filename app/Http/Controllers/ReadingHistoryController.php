<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReadingHistoryController extends Controller
{
    /**
     * Jumlah dokumen riwayat per halaman.
     */
    private const PER_PAGE = 12;

    /**
     * Riwayat dokumen yang pernah dibuka pengguna.
     */
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $documents = Document::approved()
            ->whereHas('views', function ($query) use ($userId): void {
                $query->where('user_id', $userId);
            })
            ->withMax(
                [
                    'views as last_viewed_at' => function ($query) use ($userId): void {
                        $query->where('user_id', $userId);
                    },
                ],
                'created_at'
            )
            ->with(['authors', 'category', 'programStudi'])
            ->orderByDesc('last_viewed_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('history.index', compact('documents'));
    }
}
