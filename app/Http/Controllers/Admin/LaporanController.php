<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    private const JENJANG = ['Kelas X', 'Kelas XI', 'Kelas XII - IPA', 'Kelas XII - IPS'];

    public function __invoke(Request $request)
    {
        // Periode yang tersedia = bulan yang punya data, terbaru di atas
        $bulan = Kunjungan::aktif()->pluck('tanggal')
            ->map(fn ($t) => $t->format('Y-m'))
            ->unique();

        $bawaan = $bulan->sortDesc()->first() ?? now()->format('Y-m');
        $periode = (string) $request->query('periode', $bawaan);

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = $bawaan;
        }

        $daftarPeriode = $bulan->push($periode)->unique()->sortDesc()->values()
            ->mapWithKeys(fn ($p) => [$p => Carbon::createFromFormat('Y-m-d', $p . '-01')->translatedFormat('F Y')]);

        $awal = Carbon::createFromFormat('Y-m-d', $periode . '-01')->startOfDay();
        $akhir = $awal->copy()->endOfMonth();
        $kelas = $request->query('kelas');

        $data = Kunjungan::aktif()
            ->with('siswa')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->saring(['kelas' => $kelas])
            ->get();

        $total = $data->count();
        $hari = $awal->isSameMonth(now()) ? now()->day : $awal->daysInMonth;
        $rataRata = $hari > 0 ? round($total / $hari, 1) : 0;

        $teratas = $data->countBy('keperluan')->sortDesc()->keys()->first();
        $keperluanTerbanyak = $teratas ? Kunjungan::KEPERLUAN[$teratas]['singkat'] : '-';

        $perJenjang = $data->groupBy(fn ($k) => $k->siswa->jenjang);
        $rekap = collect(self::JENJANG)->map(function ($nama) use ($perJenjang) {
            $baris = $perJenjang->get($nama, collect());

            return [
                'nama' => $nama,
                'jumlah' => $baris->count(),
                'menunggu' => $baris->where('status', 'menunggu')->count(),
                'diproses' => $baris->where('status', 'diproses')->count(),
                'selesai' => $baris->where('status', 'selesai')->count(),
            ];
        });

        return view('admin.laporan', [
            'periode' => $periode,
            'daftarPeriode' => $daftarPeriode,
            'daftarKelas' => User::DAFTAR_KELAS,
            'total' => $total,
            'rataRata' => $rataRata,
            'keperluanTerbanyak' => $keperluanTerbanyak,
            'rekap' => $rekap,
        ]);
    }
}
