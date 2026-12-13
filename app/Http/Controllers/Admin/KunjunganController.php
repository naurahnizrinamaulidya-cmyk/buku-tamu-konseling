<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::aktif()
            ->with('siswa')
            ->saring($request->only('q', 'status', 'kelas'))
            ->latest('tanggal')->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kunjungan.index', [
            'kunjungan' => $kunjungan,
            'daftarKelas' => User::DAFTAR_KELAS,
        ]);
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load('siswa');
        abort_unless($kunjungan->siswa, 404);

        return view('admin.kunjungan.show', compact('kunjungan'));
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Kunjungan::STATUS))],
            'catatan_guru' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Pilih status tindak lanjut.',
            'status.in' => 'Status tidak valid.',
            'catatan_guru.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $kunjungan->update($data);

        return redirect()
            ->route('admin.kunjungan.show', $kunjungan)
            ->with('sukses', 'Tindak lanjut kunjungan berhasil disimpan.');
    }

    // Halaman cetak, disimpan sebagai PDF lewat dialog print browser
    public function cetak(Request $request)
    {
        $filter = $request->only('q', 'status', 'kelas');

        $kunjungan = Kunjungan::aktif()
            ->with('siswa')
            ->saring($filter)
            ->latest('tanggal')->latest('id')
            ->get();

        return view('admin.kunjungan.cetak', compact('kunjungan', 'filter'));
    }
}
