<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Jumlah akun per halaman.
     */
    private const PER_PAGE = 12;

    /**
     * Daftar pengguna dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        if (! in_array($role, User::ROLE_VALUES, true)) {
            $role = '';
        }

        $users = User::query()
            ->with('programStudi')
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';

                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('nim_nip', 'like', $like);
                });
            })
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'roleCounts' => $this->roleCounts(),
            'totalUsers' => User::query()->count(),
        ]);
    }

    /**
     * Form tambah pengguna.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'programStudiList' => $this->programStudiList(),
        ]);
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::query()->create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('ui.flash.user_created', ['name' => $user->name]));
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user): View
    {
        $user->loadMissing('programStudi');

        return view('admin.users.edit', [
            'user' => $user,
            'programStudiList' => $this->programStudiList(),
            'isLastAdmin' => $user->role === 'admin'
                && User::query()->where('role', 'admin')->count() <= 1,
        ]);
    }

    /**
     * Perbarui data pengguna (password opsional).
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('ui.flash.user_updated', ['name' => $user->name]));
    }

    /**
     * Hapus pengguna dengan perlindungan akun penting.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->is($user)) {
            return back()->withErrors([
                'user' => __('ui.errors.cannot_delete_self'),
            ]);
        }

        if ($user->role === 'admin' && User::query()->where('role', 'admin')->count() <= 1) {
            return back()->withErrors([
                'user' => __('ui.errors.cannot_delete_last_admin'),
            ]);
        }

        if ($user->uploadedDocuments()->exists()) {
            return back()->withErrors([
                'user' => __('ui.errors.cannot_delete_user_with_documents'),
            ]);
        }

        if ($user->announcements()->exists()) {
            return back()->withErrors([
                'user' => __('ui.errors.cannot_delete_user_with_announcements'),
            ]);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('ui.flash.user_deleted', ['name' => $name]));
    }

    /**
     * Jumlah pengguna per role.
     *
     * @return array<string, int>
     */
    private function roleCounts(): array
    {
        $counts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $result = [];

        foreach (User::ROLE_VALUES as $role) {
            $result[$role] = (int) ($counts[$role] ?? 0);
        }

        return $result;
    }

    /**
     * @return Collection<int, ProgramStudi>
     */
    private function programStudiList(): Collection
    {
        return ProgramStudi::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'singkatan', 'jenjang']);
    }
}
