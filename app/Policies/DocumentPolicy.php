<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Menentukan siapa yang boleh melihat daftar dokumen.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            'admin',
            'dosen',
            'mahasiswa',
        ], true);
    }

    /**
     * Menentukan siapa yang boleh melihat dokumen.
     */
    public function view(User $user, Document $document): bool
    {
        if (! in_array($user->role, [
            'admin',
            'dosen',
            'mahasiswa',
        ], true)) {
            return false;
        }

        return $user->isAdmin()
            || (int) $document->uploaded_by === (int) $user->id
            || $document->status === Document::STATUS_APPROVED;
    }

    /**
     * Menentukan siapa yang boleh mengunggah dokumen.
     * Admin bertugas memoderasi, sedangkan dosen dan mahasiswa
     * adalah pihak yang mengunggah karya ilmiah.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [
            'dosen',
            'mahasiswa',
        ], true);
    }

    /**
     * Memeriksa dokumen yang menunggu persetujuan.
     */
    public function moderate(User $user, Document $document): bool
    {
        return $user->isAdmin()
            && $document->status === Document::STATUS_PENDING;
    }

    /**
     * Menyetujui dokumen.
     */
    public function approve(User $user, Document $document): bool
    {
        return $this->moderate($user, $document);
    }

    /**
     * Menolak dokumen.
     */
    public function reject(User $user, Document $document): bool
    {
        return $this->moderate($user, $document);
    }

    /**
     * Menentukan siapa yang boleh mengubah dokumen.
     */
    public function update(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return in_array($user->role, [
            'dosen',
            'mahasiswa',
        ], true)
            && (int) $document->uploaded_by === (int) $user->id
            && in_array($document->status, [
                Document::STATUS_DRAFT,
                Document::STATUS_REJECTED,
            ], true);
    }

    /**
     * Menentukan siapa yang boleh menghapus dokumen.
     */
    public function delete(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return in_array($user->role, [
            'dosen',
            'mahasiswa',
        ], true)
            && (int) $document->uploaded_by === (int) $user->id
            && in_array($document->status, [
                Document::STATUS_DRAFT,
                Document::STATUS_REJECTED,
            ], true);
    }

    /**
     * Memulihkan dokumen yang dihapus.
     */
    public function restore(User $user, Document $document): bool
    {
        return $user->isAdmin();
    }

    /**
     * Menghapus dokumen secara permanen.
     */
    public function forceDelete(User $user, Document $document): bool
    {
        return $user->isAdmin();
    }
}
