<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function formSiswa()
    {
        return $this->tampilkan('siswa');
    }

    public function formAdmin()
    {
        return $this->tampilkan('admin');
    }

    public function masukSiswa(Request $request): RedirectResponse
    {
        return $this->proses($request, 'siswa');
    }

    public function masukAdmin(Request $request): RedirectResponse
    {
        return $this->proses($request, 'admin');
    }

    public function keluar(Request $request): RedirectResponse
    {
        $peran = $request->user()->role;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route($peran === 'admin' ? 'admin.login' : 'login')
            ->with('sukses', 'Anda sudah keluar dari sistem.');
    }

    private function tampilkan(string $peran)
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'siswa.dashboard');
        }

        return view('auth.login', ['peran' => $peran]);
    }

    private function proses(Request $request, string $peran): RedirectResponse
    {
        $input = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => $peran === 'admin' ? 'Username atau NIP wajib diisi.' : 'NIS wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $berhasil = Auth::attempt([
            'username' => $input['username'],
            'password' => $input['password'],
            'role' => $peran,
        ]);

        if (! $berhasil) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => $peran === 'admin'
                        ? 'Username/NIP atau password salah.'
                        : 'NIS atau password salah.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->route($peran === 'admin' ? 'admin.dashboard' : 'siswa.dashboard');
    }
}
