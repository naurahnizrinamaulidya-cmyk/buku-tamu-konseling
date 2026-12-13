@php
    $pengguna = auth()->user();
    $admin = $pengguna->isAdmin();

    $menu = $admin
        ? [
            ['admin.dashboard', 'Dashboard', 'beranda', ['admin.dashboard']],
            ['admin.kunjungan.index', 'Data Kunjungan', 'buku', ['admin.kunjungan.*']],
            ['admin.siswa.index', 'Data Siswa', 'siswa', ['admin.siswa.*']],
            ['admin.hapus.index', 'Data Hapus', 'hapus', ['admin.hapus.*']],
            ['admin.laporan', 'Laporan BK', 'laporan', ['admin.laporan']],
            ['admin.profil', 'Profil', 'profil', ['admin.profil']],
        ]
        : [
            ['siswa.dashboard', 'Dashboard', 'beranda', ['siswa.dashboard']],
            ['siswa.kunjungan.create', 'Buku Tamu', 'buku', ['siswa.kunjungan.create', 'siswa.kunjungan.edit']],
            ['siswa.kunjungan.index', 'Riwayat', 'riwayat', ['siswa.kunjungan.index', 'siswa.kunjungan.show']],
            ['siswa.profil', 'Profil', 'profil', ['siswa.profil']],
        ];
@endphp
<aside class="sidebar">
    <div class="sidebar-merek">
        <span class="merek-ikon"><x-ikon nama="topi" /></span>
        <div>
            <strong>{{ $admin ? 'Admin Panel' : 'Buku Tamu' }}</strong>
            <small>{{ $admin ? 'Buku Tamu BK' : 'Konseling Sekolah' }}</small>
        </div>
    </div>

    <nav class="sidebar-menu">
        @foreach ($menu as [$rute, $label, $ikon, $pola])
            <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs(...$pola)])>
                <x-ikon :nama="$ikon" />
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="sidebar-keluar"
          data-konfirmasi data-judul="Yakin ingin keluar?" data-teks="Anda akan keluar dari sistem."
          data-label="Logout" data-ikon="warn" data-tombol="merah">
        @csrf
        <button type="submit"><x-ikon nama="keluar" /><span>Keluar</span></button>
    </form>
</aside>
