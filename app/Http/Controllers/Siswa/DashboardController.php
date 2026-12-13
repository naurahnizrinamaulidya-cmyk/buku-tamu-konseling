<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $riwayat = Kunjungan::where('user_id', $user->id)
            ->latest('tanggal')->latest('id')
            ->limit(5)
            ->get();

        return view('siswa.dashboard', compact('user', 'riwayat'));
    }
}
