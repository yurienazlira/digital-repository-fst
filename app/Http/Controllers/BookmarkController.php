<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    /**
     * Jumlah dokumen favorit per halaman.
     */
    private const PER_PAGE = 12;

    /**
     * Daftar dokumen favorit milik pengguna.
     */
    public function index(Request $request): View
    {
        $documents = Document::approved()
            ->whereHas('bookmarks', function ($query) use ($request): void {
                $query->where('user_id', $request->user()->id);
            })
            ->with(['authors', 'category', 'programStudi'])
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('bookmarks.index', compact('documents'));
    }

    /**
     * Simpan dokumen ke favorit pengguna.
     */
    public function store(Request $request, Document $document): RedirectResponse
    {
        abort_unless(
            $document->status === Document::STATUS_APPROVED,
            404
        );

        $request->user()->bookmarks()->firstOrCreate([
            'document_id' => $document->id,
        ]);

        return back()->with('success', __('ui.bookmarks.added'));
    }

    /**
     * Hapus dokumen dari favorit pengguna.
     */
    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $request->user()->bookmarks()
            ->where('document_id', $document->id)
            ->delete();

        return back()->with('success', __('ui.bookmarks.removed'));
    }
}
