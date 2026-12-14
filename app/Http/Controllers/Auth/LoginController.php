<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login, regenerasi session, lalu arahkan sesuai role.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended($this->redirectPathFor($request->user()));
    }

    /**
     * Logout, invalidasi session, dan regenerasi token CSRF.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', __('ui.flash.logout'));
    }

    /**
     * Tentukan halaman tujuan setelah login berdasarkan role.
     */
    protected function redirectPathFor(?User $user): string
    {
        return match ($user?->role) {
            'admin' => route('admin.dashboard'),
            'dosen' => route('dosen.dashboard'),
            'mahasiswa' => route('mahasiswa.dashboard'),
            default => route('dashboard'),
        };
    }
}
