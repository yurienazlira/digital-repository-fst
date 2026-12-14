<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard umum untuk semua user yang sudah login.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard.index', [
            'user' => $user,
            'myDocuments' => $this->countOwnedDocuments($user),
        ]);
    }

    /**
     * Dashboard khusus admin.
     */
    public function admin(): View
    {
        return view('dashboard.admin', [
            'stats' => [
                'users' => User::count(),
                'documents' => Document::count(),
                'pending' => Document::where('status', Document::STATUS_PENDING)->count(),
                'categories' => Category::count(),
                'programStudi' => ProgramStudi::count(),
            ],
        ]);
    }

    /**
     * Area dosen (dosen dan admin).
     */
    public function dosen(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard.area', [
            'user' => $user,
            'title' => __('ui.dashboard.lecturer_title'),
            'eyebrow' => __('ui.dashboard.lecturer_eyebrow'),
            'description' => __('ui.dashboard.lecturer_description'),
            'accent' => 'dosen',
            'myDocuments' => $this->countOwnedDocuments($user),
        ]);
    }

    /**
     * Area mahasiswa (mahasiswa dan admin).
     */
    public function mahasiswa(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard.area', [
            'user' => $user,
            'title' => __('ui.dashboard.student_title'),
            'eyebrow' => __('ui.dashboard.student_eyebrow'),
            'description' => __('ui.dashboard.student_description'),
            'accent' => 'mahasiswa',
            'myDocuments' => $this->countOwnedDocuments($user),
        ]);
    }

    protected function countOwnedDocuments(User $user): int
    {
        return Document::where('uploaded_by', $user->id)->count();
    }
}
