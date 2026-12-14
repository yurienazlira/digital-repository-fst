<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DocumentController extends Controller
{
    /**
     * Menampilkan daftar dokumen.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Document::class);

        $user = $request->user();

        $query = Document::query()
            ->with([
                'category',
                'programStudi',
                'uploader',
                'authors',
            ])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where('uploaded_by', $user->id);
        }

        $documents = $query
            ->paginate(12)
            ->withQueryString();

        return view('documents.index', compact('documents'));
    }

    /**
     * Menampilkan formulir upload dokumen.
     */
    public function create(): View
    {
        Gate::authorize('create', Document::class);

        $categories = Category::active()->get();

        $programStudis = ProgramStudi::active()
            ->orderBy('nama')
            ->get();

        return view('documents.create', compact(
            'categories',
            'programStudis'
        ));
    }

    /**
     * Menyimpan dokumen, file PDF, dan multiple authors.
     */
    public function store(
        StoreDocumentRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        $uploadedFile = $validated['file'];
        $authorsData = $validated['authors'];

        unset(
            $validated['file'],
            $validated['authors']
        );

        $fileSize = $uploadedFile->getSize();

        if ($fileSize === false) {
            return back()
                ->withInput()
                ->withErrors([
                    'file' => __('ui.errors.file_size_unreadable'),
                ]);
        }

        $filePath = $uploadedFile->store(
            'documents',
            'local'
        );

        if (! is_string($filePath) || $filePath === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'file' => __('ui.errors.file_store_failed'),
                ]);
        }

        try {
            DB::transaction(function () use (
                $validated,
                $authorsData,
                $filePath,
                $fileSize,
                $request
            ): void {

                // 1. Simpan dokumen utama.
                $document = Document::create([
                    ...$validated,
                    'file_path' => $filePath,
                    'file_size' => $fileSize,
                    'uploaded_by' => $request->user()->id,
                    'status' => Document::STATUS_PENDING,
                    'approved_by' => null,
                    'approved_at' => null,
                    'rejected_reason' => null,
                ]);

                // 2. Simpan seluruh data penulis.
                $urutan = 1;

                foreach ($authorsData as $authorData) {

                    $peran = $authorData['peran'];

                    $author = Author::create([
                        'user_id' => null,
                        'nama' => trim($authorData['nama']),
                        'email' => $authorData['email'] ?? null,
                        'nim_nip' => $authorData['nim_nip'] ?? null,
                        'jenis' => $authorData['jenis'],
                        'program_studi_id' => $authorData['program_studi_id'] ?? null,
                        'instansi' => $authorData['instansi'] ?? null,
                    ]);

                    // 3. Hubungkan penulis dengan dokumen.
                    $document->authors()->attach(
                        $author->id,
                        [
                            'urutan' => $urutan,
                            'peran' => $peran,
                        ]
                    );

                    $urutan++;
                }
            });

        } catch (Throwable $exception) {

            // Hapus PDF jika transaksi database gagal.
            Storage::disk('local')->delete($filePath);

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'file' => __('ui.errors.document_store_failed'),
                ]);
        }

        return redirect()
            ->route('documents.index')
            ->with(
                'success',
                __('ui.flash.document_created')
            );
    }

    /**
     * Menampilkan formulir edit dokumen.
     */
    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        $document->load([
            'authors.programStudi',
        ]);

        $categories = Category::active()->get();

        $programStudis = ProgramStudi::active()
            ->orderBy('nama')
            ->get();

        return view('documents.edit', compact(
            'document',
            'categories',
            'programStudis'
        ));
    }

    /**
     * Memperbarui dokumen, data penulis, dan file PDF opsional.
     */
    public function update(
        UpdateDocumentRequest $request,
        Document $document
    ): RedirectResponse {
        $validated = $request->validated();

        $authorsData = $validated['authors'];
        $uploadedFile = $validated['file'] ?? null;

        unset(
            $validated['file'],
            $validated['authors']
        );

        $oldFilePath = $document->file_path;
        $newFilePath = null;
        $newFileSize = null;

        if ($uploadedFile !== null) {
            $newFileSize = $uploadedFile->getSize();

            if ($newFileSize === false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'file' => __('ui.errors.file_size_unreadable'),
                    ]);
            }

            $newFilePath = $uploadedFile->store(
                'documents',
                'local'
            );

            if (! is_string($newFilePath) || $newFilePath === '') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'file' => __('ui.errors.file_store_failed'),
                    ]);
            }
        }

        $wasResubmission = in_array($document->status, [
            Document::STATUS_DRAFT,
            Document::STATUS_REJECTED,
        ], true);

        try {
            DB::transaction(function () use (
                $document,
                $validated,
                $authorsData,
                $newFilePath,
                $newFileSize,
                $wasResubmission
            ): void {

                // 1. Perbarui metadata dokumen.
                $document->fill($validated);

                if ($newFilePath !== null) {
                    $document->file_path = $newFilePath;
                    $document->file_size = $newFileSize;
                }

                // 2. Ajukan ulang dokumen draft/rejected.
                if ($wasResubmission) {
                    $document->status = Document::STATUS_PENDING;
                    $document->rejected_reason = null;
                    $document->approved_by = null;
                    $document->approved_at = null;
                }

                $document->save();

                // 3. Selaraskan data penulis.
                $this->syncAuthors($document, $authorsData);
            });

        } catch (Throwable $exception) {

            // Hapus PDF baru jika transaksi database gagal.
            if ($newFilePath !== null) {
                Storage::disk('local')->delete($newFilePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'file' => __('ui.errors.document_update_failed'),
                ]);
        }

        // File lama baru dihapus setelah database berhasil diperbarui.
        if ($newFilePath !== null && $oldFilePath !== $newFilePath) {
            Storage::disk('local')->delete($oldFilePath);
        }

        return redirect()
            ->route('documents.index')
            ->with(
                'success',
                $wasResubmission
                    ? __('ui.flash.document_resubmitted')
                    : __('ui.flash.document_updated')
            );
    }

    /**
     * Menghapus dokumen beserta file PDF dan relasi penulis secara aman.
     */
    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        $filePath = $document->file_path;
        $authors = $document->authors()->get();

        try {
            DB::transaction(function () use ($document, $authors): void {
                // Lepaskan relasi penulis sebelum dokumen dihapus.
                $document->authors()->detach();

                foreach ($authors as $author) {
                    // Hapus author hanya jika tidak dipakai dokumen lain,
                    // termasuk dokumen yang sudah di-soft delete.
                    if ($author->documents()->withTrashed()->count() === 0) {
                        $author->delete();
                    }
                }

                $document->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'document' => __('ui.errors.document_delete_failed'),
            ]);
        }

        // Hapus file hanya jika tidak direferensikan dokumen lain.
        $fileIsUsedElsewhere = $filePath !== null
            && Document::withTrashed()
                ->where('file_path', $filePath)
                ->whereKeyNot($document->getKey())
                ->exists();

        if ($filePath !== null && ! $fileIsUsedElsewhere) {
            Storage::disk('local')->delete($filePath);
        }

        return redirect()
            ->route('documents.index')
            ->with('success', __('ui.flash.document_deleted'));
    }

    /**
     * Menampilkan detail dokumen.
     */
    public function show(Request $request, Document $document): View
    {
        Gate::authorize('view', $document);

        $document->recordView(
            $request->ip() ?? '0.0.0.0',
            $request->user()?->id
        );

        $document->load([
            'category',
            'programStudi',
            'uploader',
            'authors.programStudi',
        ]);

        $fileExists = Storage::disk('local')
            ->exists($document->file_path);

        return view('documents.show', compact(
            'document',
            'fileExists'
        ));
    }

    /**
     * Menampilkan PDF langsung di browser.
     */
    public function preview(
        Document $document
    ): StreamedResponse {
        Gate::authorize('view', $document);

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
     * Mengunduh PDF dan mencatat riwayat download.
     */
    public function download(
        Request $request,
        Document $document
    ): StreamedResponse {
        Gate::authorize('view', $document);

        $disk = Storage::disk('local');

        if (! $disk->exists($document->file_path)) {
            abort(404, __('ui.errors.pdf_not_found'));
        }

        $ipAddress = $request->ip() ?? '0.0.0.0';

        $userAgent = $request->userAgent();

        if ($userAgent !== null) {
            $userAgent = substr($userAgent, 0, 500);
        }

        DB::transaction(function () use (
            $document,
            $request,
            $ipAddress,
            $userAgent
        ): void {
            $document->recordDownload(
                $ipAddress,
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
     * Menyelaraskan data penulis dokumen tanpa memengaruhi dokumen lain.
     *
     * @param  array<int, array<string, mixed>>  $authorsData
     */
    private function syncAuthors(Document $document, array $authorsData): void
    {
        $existingAuthors = $document->authors()
            ->orderByPivot('urutan')
            ->get()
            ->values();

        $pivotData = [];

        foreach ($authorsData as $index => $authorData) {
            $payload = [
                'user_id' => null,
                'nama' => trim((string) $authorData['nama']),
                'email' => $authorData['email'] ?? null,
                'nim_nip' => $authorData['nim_nip'] ?? null,
                'jenis' => $authorData['jenis'],
                'program_studi_id' => $authorData['program_studi_id'] ?? null,
                'instansi' => $authorData['instansi'] ?? null,
            ];

            $author = $existingAuthors->get($index);

            /*
             * Perbarui author lama hanya jika tidak dipakai
             * dokumen lain. Author yang dipakai bersama tidak
             * diubah; dibuatkan record baru untuk dokumen ini.
             */
            if ($author !== null && $author->documents()->withTrashed()->count() === 1) {
                $author->update($payload);
            } else {
                $author = Author::create($payload);
            }

            $pivotData[$author->id] = [
                'urutan' => $index + 1,
                'peran' => $authorData['peran'],
            ];
        }

        $document->authors()->sync($pivotData);

        // Hapus author lama yang tidak lagi digunakan dokumen mana pun.
        $removedAuthors = $existingAuthors->reject(
            fn (Author $author): bool => array_key_exists($author->id, $pivotData)
        );

        foreach ($removedAuthors as $author) {
            if ($author->documents()->withTrashed()->count() === 0) {
                $author->delete();
            }
        }
    }
}
