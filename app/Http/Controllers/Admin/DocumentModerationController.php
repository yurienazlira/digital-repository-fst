<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentModerationController extends Controller
{
    /**
     * Menampilkan antrean dokumen yang menunggu persetujuan.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Document::class);

        $documents = Document::query()
            ->with([
                'category',
                'programStudi',
                'uploader',
            ])
            ->where('status', Document::STATUS_PENDING)
            ->oldest()
            ->paginate(15);

        $pendingCount = Document::query()
            ->where('status', Document::STATUS_PENDING)
            ->count();

        return view(
            'admin.documents.moderation.index',
            compact('documents', 'pendingCount')
        );
    }

    /**
     * Menampilkan detail dokumen untuk diperiksa admin.
     */
    public function show(Document $document): View
    {
        Gate::authorize('moderate', $document);

        $document->load([
            'category',
            'programStudi',
            'uploader',
            'authors',
        ]);

        $fileExists = Storage::disk('local')
            ->exists($document->file_path);

        return view(
            'admin.documents.moderation.show',
            compact('document', 'fileExists')
        );
    }

    /**
     * Menyetujui dokumen yang berstatus pending.
     */
    public function approve(
        Request $request,
        Document $document
    ): RedirectResponse {
        Gate::authorize('approve', $document);

        /*
         * PENGAMANAN 1:
         * Pastikan file PDF benar-benar tersedia.
         * Admin tidak dapat menyetujui dokumen
         * apabila file fisiknya tidak ditemukan.
         */
        if (! Storage::disk('local')->exists($document->file_path)) {
            return back()->withErrors([
                'document' => __('ui.errors.approve_file_missing'),
            ]);
        }

        /*
         * PENGAMANAN 2:
         * Update hanya dilakukan jika status dokumen
         * masih pending.
         *
         * Ini mencegah pemrosesan ulang ketika dua admin
         * mencoba memproses dokumen yang sama.
         */
        $updated = Document::query()
            ->whereKey($document->getKey())
            ->where('status', Document::STATUS_PENDING)
            ->update([
                'status' => Document::STATUS_APPROVED,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejected_reason' => null,
                'updated_at' => now(),
            ]);

        if ($updated !== 1) {
            return redirect()
                ->route('admin.documents.moderation.index')
                ->withErrors([
                    'document' => __('ui.errors.document_already_processed'),
                ]);
        }

        return redirect()
            ->route('admin.documents.moderation.index')
            ->with(
                'success',
                __('ui.flash.document_approved')
            );
    }

    /**
     * Menolak dokumen dengan alasan yang wajib diisi.
     */
    public function reject(
        Request $request,
        Document $document
    ): RedirectResponse {
        Gate::authorize('reject', $document);

        /*
         * Validasi alasan penolakan.
         */
        $validated = $request->validate([
            'rejected_reason' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
        ], [
            'rejected_reason.required' => __('ui.validation.rejected_reason_required'),
            'rejected_reason.min' => __('ui.validation.rejected_reason_min'),
            'rejected_reason.max' => __('ui.validation.rejected_reason_max'),
        ]);

        /*
         * Update hanya jika dokumen masih pending.
         */
        $updated = Document::query()
            ->whereKey($document->getKey())
            ->where('status', Document::STATUS_PENDING)
            ->update([
                'status' => Document::STATUS_REJECTED,
                'approved_by' => null,
                'approved_at' => null,
                'rejected_reason' => $validated['rejected_reason'],
                'updated_at' => now(),
            ]);

        if ($updated !== 1) {
            return redirect()
                ->route('admin.documents.moderation.index')
                ->withErrors([
                    'document' => __('ui.errors.document_already_processed'),
                ]);
        }

        return redirect()
            ->route('admin.documents.moderation.index')
            ->with(
                'success',
                __('ui.flash.document_rejected')
            );
    }
}
