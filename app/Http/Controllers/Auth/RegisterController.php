<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan formulir pendaftaran akun mahasiswa.
     */
    public function create(): View
    {
        return view('auth.register', [
            'programStudis' => ProgramStudi::active()
                ->orderBy('nama')
                ->get(),
        ]);
    }

    /**
     * Simpan akun mahasiswa baru lalu masuk otomatis.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Role selalu mahasiswa; pengguna tidak dapat memilih role sendiri.
        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nim_nip' => $validated['nim_nip'] ?? null,
            'program_studi_id' => $validated['program_studi_id'],
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', __('ui.auth.register_success'));
    }
}
