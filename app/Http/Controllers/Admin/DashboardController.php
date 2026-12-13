<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $total = Kunjungan::aktif()->count();
        $menunggu = Kunjungan::aktif()->where('status', 'menunggu')->count();
        $selesai = Kunjungan::aktif()->where('status', 'selesai')->count();

        $kunjungan = Kunjungan::aktif()
            ->with('siswa')
            ->saring($request->only('q', 'status'))
            ->latest('tanggal')->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('user', 'total', 'menunggu', 'selesai', 'kunjungan'));
    }
}
