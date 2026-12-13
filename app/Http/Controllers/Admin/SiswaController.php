<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswa = User::siswa()
            ->withCount('kunjungans')
            ->cari($request->query('q'))
            ->when($request->query('kelas'), fn ($q, $kelas) => $q->where('kelas', $kelas))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', [
            'siswa' => $siswa,
            'daftarKelas' => User::DAFTAR_KELAS,
        ]);
    }

    public function create()
    {
        return view('admin.siswa.form', [
            'siswa' => new User(),
            'daftarKelas' => User::DAFTAR_KELAS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $data['jurusan'] = User::jurusanDariKelas($data['kelas']);

        $siswa = new User($data);
        $siswa->role = 'siswa';
        $siswa->save();

        return redirect()
            ->route('admin.siswa.index')
            ->with('sukses', "Data siswa {$siswa->name} berhasil ditambahkan.");
    }

    public function edit(User $siswa)
    {
        $this->pastikanSiswa($siswa);

        return view('admin.siswa.form', [
            'siswa' => $siswa,
            'daftarKelas' => User::DAFTAR_KELAS,
        ]);
    }

    public function update(Request $request, User $siswa): RedirectResponse
    {
        $this->pastikanSiswa($siswa);

        $data = $request->validate($this->aturan($siswa), $this->pesan());
        $data['jurusan'] = User::jurusanDariKelas($data['kelas']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $siswa->update($data);

        return redirect()
            ->route('admin.siswa.index')
            ->with('sukses', "Data siswa {$siswa->name} berhasil diperbarui.");
    }

    // Soft delete: pindah ke Data Hapus dan masih bisa dipulihkan
    public function destroy(User $siswa): RedirectResponse
    {
        $this->pastikanSiswa($siswa);
        $siswa->delete();

        return redirect()
            ->route('admin.siswa.index')
            ->with('sukses', "Data siswa {$siswa->name} dipindahkan ke Data Hapus.");
    }

    private function pastikanSiswa(User $siswa): void
    {
        abort_unless($siswa->role === 'siswa', 404);
    }

    private function aturan(?User $siswa = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', Rule::unique('users', 'username')->ignore($siswa?->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($siswa?->id)],
            'kelas' => ['required', Rule::in(User::DAFTAR_KELAS)],
            'no_telepon' => ['nullable', 'regex:/^[0-9+]{8,20}$/'],
            'password' => [$siswa ? 'nullable' : 'required', 'string', 'min:6', 'max:50'],
        ];
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'NIS wajib diisi.',
            'username.regex' => 'NIS hanya boleh berisi angka.',
            'username.unique' => 'NIS sudah terdaftar (cek juga di Data Hapus).',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan siswa lain.',
            'kelas.required' => 'Pilih kelas siswa.',
            'kelas.in' => 'Kelas tidak valid.',
            'no_telepon.regex' => 'No. telepon hanya boleh angka (8-20 digit).',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
