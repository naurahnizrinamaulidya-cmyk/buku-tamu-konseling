@extends('layouts.app')

@section('judul', 'Laporan BK')

@section('isi')
<header class="judul-halaman">
    <h1>Laporan Kunjungan Konseling</h1>
    <p>Analisis data tamu konseling siswa berdasarkan periode dan kelas.</p>
</header>

<form class="filter" method="GET" action="{{ route('admin.laporan') }}">
    <select name="periode" data-auto aria-label="Periode">
        @foreach ($daftarPeriode as $nilai => $label)
            <option value="{{ $nilai }}" @selected($periode === $nilai)>Periode: {{ $label }}</option>
        @endforeach
    </select>
    <select name="kelas" data-auto aria-label="Kelas">
        <option value="">Kelas: Semua</option>
        @foreach ($daftarKelas as $kelas)
            <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
        @endforeach
    </select>
</form>

<div class="statistik">
    <div class="stat stat-navy">
        <span class="stat-label">TOTAL KUNJUNGAN <x-ikon nama="buku" /></span>
        <strong>{{ $total }}</strong>
    </div>
    <div class="stat stat-garis">
        <span class="stat-label">RATA-RATA PER HARI <x-ikon nama="riwayat" /></span>
        <strong>{{ number_format($rataRata, 1, ',', '.') }}</strong>
    </div>
    <div class="stat stat-garis">
        <span class="stat-label">KEPERLUAN TERBANYAK <x-ikon nama="topi" /></span>
        <strong class="stat-teks">{{ $keperluanTerbanyak }}</strong>
    </div>
</div>

<h2 class="subjudul">Rekap Kunjungan per Jenjang Kelas</h2>
<div class="kartu tanpa-padding">
    <table class="tabel">
        <thead>
            <tr>
                <th>Kelas</th>
                <th>Jumlah Kunjungan</th>
                <th>Menunggu</th>
                <th>Diproses</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekap as $baris)
                <tr>
                    <td data-label="Kelas"><strong>{{ $baris['nama'] }}</strong></td>
                    <td data-label="Jumlah"><strong>{{ $baris['jumlah'] }}</strong></td>
                    <td data-label="Menunggu" class="angka-kuning">{{ $baris['menunggu'] }}</td>
                    <td data-label="Diproses" class="angka-biru">{{ $baris['diproses'] }}</td>
                    <td data-label="Selesai" class="angka-hijau">{{ $baris['selesai'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
