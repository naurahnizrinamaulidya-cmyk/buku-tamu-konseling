<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    // Riwayat kunjungan
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::where('user_id', $request->user()->id)
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $kata) => $q->cariKeperluan($kata))
            ->latest('tanggal')->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.kunjungan.index', compact('kunjungan'));
    }

    public function create(Request $request)
    {
        return view('siswa.kunjungan.form', [
            'kunjungan' => new Kunjungan(['tanggal' => today()]),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        Kunjungan::create($data + [
            'user_id' => $request->user()->id,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('siswa.kunjungan.index')
            ->with('sukses', 'Kunjungan berhasil dikirim. Guru BK akan segera menindaklanjuti.');
    }

    public function show(Request $request, Kunjungan $kunjungan)
    {
        $this->pastikanMilik($request, $kunjungan);

        return view('siswa.kunjungan.show', compact('kunjungan'));
    }

    public function edit(Request $request, Kunjungan $kunjungan)
    {
        $this->pastikanMilik($request, $kunjungan);

        if (! $kunjungan->isMenunggu()) {
            return $this->tolakUbah($kunjungan);
        }

        return view('siswa.kunjungan.form', [
            'kunjungan' => $kunjungan,
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $this->pastikanMilik($request, $kunjungan);

        if (! $kunjungan->isMenunggu()) {
            return $this->tolakUbah($kunjungan);
        }

        // Tanggal lama yang sudah lewat tetap boleh dipertahankan
        $batas = $kunjungan->tanggal->lt(today()) ? $kunjungan->tanggal->toDateString() : 'today';
        $kunjungan->update($request->validate($this->aturan($batas), $this->pesan()));

        return redirect()
            ->route('siswa.kunjungan.show', $kunjungan)
            ->with('sukses', 'Perubahan kunjungan berhasil disimpan.');
    }

    public function destroy(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $this->pastikanMilik($request, $kunjungan);

        if (! $kunjungan->isMenunggu()) {
            return $this->tolakUbah($kunjungan);
        }

        $kunjungan->delete();

        return redirect()
            ->route('siswa.kunjungan.index')
            ->with('sukses', 'Kunjungan berhasil dibatalkan.');
    }

    private function pastikanMilik(Request $request, Kunjungan $kunjungan): void
    {
        abort_unless($kunjungan->user_id === $request->user()->id, 404);
    }

    private function tolakUbah(Kunjungan $kunjungan): RedirectResponse
    {
        return redirect()
            ->route('siswa.kunjungan.show', $kunjungan)
            ->with('galat', 'Kunjungan yang sudah ditanggapi Guru BK tidak dapat diubah.');
    }

    private function aturan(string $batas = 'today'): array
    {
        return [
            'tanggal' => ['required', 'date', 'after_or_equal:' . $batas],
            'keperluan' => ['required', Rule::in(array_keys(Kunjungan::KEPERLUAN))],
            'pesan' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    private function pesan(): array
    {
        return [
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'keperluan.required' => 'Pilih keperluan konseling.',
            'keperluan.in' => 'Keperluan konseling tidak valid.',
            'pesan.required' => 'Pesan atau keluhan wajib diisi.',
            'pesan.min' => 'Pesan terlalu singkat, tuliskan minimal 10 karakter.',
            'pesan.max' => 'Pesan maksimal 1000 karakter.',
        ];
    }
}
