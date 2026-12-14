<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReferenceController extends Controller
{
    public function index(): View
    {
        return view('admin.references.index', [
            'categories' => Category::withCount('documents')->orderBy('urutan')->orderBy('nama')->get(),
            'programStudis' => ProgramStudi::withCount(['documents', 'users'])->orderBy('jenjang')->orderBy('nama')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120', 'unique:categories,nama'],
            'ikon' => ['nullable', 'string', 'max:50'],
            'warna' => ['nullable', 'string', 'max:30'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create([
            'nama' => $data['nama'],
            'slug' => Str::slug($data['nama']),
            'ikon' => $data['ikon'] ?: 'Kategori',
            'warna' => $data['warna'] ?: '#1e3a8a',
            'urutan' => $data['urutan'] ?? (Category::max('urutan') + 1),
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120', Rule::unique('categories', 'nama')->ignore($category->id)],
            'ikon' => ['nullable', 'string', 'max:50'],
            'warna' => ['nullable', 'string', 'max:30'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'nama' => $data['nama'],
            'slug' => Str::slug($data['nama']),
            'ikon' => $data['ikon'] ?: $category->ikon,
            'warna' => $data['warna'] ?: $category->warna,
            'urutan' => $data['urutan'] ?? $category->urutan,
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->documents()->exists()) {
            return back()->withErrors(['reference' => 'Kategori tidak dapat dihapus karena masih digunakan oleh dokumen.']);
        }

        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    public function storeProdi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:program_studis,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'singkatan' => ['nullable', 'string', 'max:30'],
            'jenjang' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        ProgramStudi::create([
            'kode' => strtoupper($data['kode']),
            'nama' => $data['nama'],
            'singkatan' => $data['singkatan'] ? strtoupper($data['singkatan']) : null,
            'jenjang' => $data['jenjang'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function updateProdi(Request $request, ProgramStudi $programStudi): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('program_studis', 'kode')->ignore($programStudi->id)],
            'nama' => ['required', 'string', 'max:150'],
            'singkatan' => ['nullable', 'string', 'max:30'],
            'jenjang' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $programStudi->update([
            'kode' => strtoupper($data['kode']),
            'nama' => $data['nama'],
            'singkatan' => $data['singkatan'] ? strtoupper($data['singkatan']) : null,
            'jenjang' => $data['jenjang'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroyProdi(ProgramStudi $programStudi): RedirectResponse
    {
        if ($programStudi->documents()->exists() || $programStudi->users()->exists()) {
            return back()->withErrors(['reference' => 'Program studi tidak dapat dihapus karena masih memiliki data pengguna atau dokumen.']);
        }

        $programStudi->delete();

        return back()->with('status', 'Program studi berhasil dihapus.');
    }
}
