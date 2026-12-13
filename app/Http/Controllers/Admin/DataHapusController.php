<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DataHapusController extends Controller
{
    public function index(Request $request)
    {
        $siswa = User::onlyTrashed()
            ->siswa()
            ->cari($request->query('q'))
            ->when($request->query('kelas'), fn ($q, $kelas) => $q->where('kelas', $kelas))
            ->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hapus', [
            'siswa' => $siswa,
            'daftarKelas' => User::DAFTAR_KELAS,
        ]);
    }

    public function pulihkan(int $id): RedirectResponse
    {
        $siswa = User::onlyTrashed()->siswa()->findOrFail($id);
        $siswa->restore();

        return back()->with('sukses', "Data siswa {$siswa->name} berhasil dipulihkan.");
    }

    // Hapus permanen ikut menghapus seluruh kunjungan siswa (cascade di database)
    public function hapusPermanen(int $id): RedirectResponse
    {
        $siswa = User::onlyTrashed()->siswa()->findOrFail($id);
        $siswa->forceDelete();

        return back()->with('sukses', "Data siswa {$siswa->name} dihapus permanen.");
    }
}
