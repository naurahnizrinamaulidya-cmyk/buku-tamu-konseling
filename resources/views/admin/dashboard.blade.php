@extends('layouts.app')

@section('judul', 'Dashboard Admin')

@section('isi')
<header class="judul-halaman">
    <h1>Dashboard Admin</h1>
    <p>Selamat bertugas, {{ $user->name }} (Guru BK)</p>
</header>

<div class="statistik">
    <div class="stat stat-navy">
        <span class="stat-label">TOTAL KUNJUNGAN <x-ikon nama="buku" /></span>
        <strong>{{ $total }}</strong>
    </div>
    <div class="stat stat-kuning">
        <span class="stat-label">MENUNGGU RESPON <x-ikon nama="riwayat" /></span>
        <strong>{{ $menunggu }}</strong>
    </div>
    <div class="stat stat-hijau">
        <span class="stat-label">SELESAI <x-ikon nama="cek-lingkar" /></span>
        <strong>{{ $selesai }}</strong>
    </div>
</div>

<div class="baris-judul">
    <h2 class="subjudul">Data Kunjungan Terbaru</h2>
    <form class="filter filter-kecil" method="GET" action="{{ route('admin.dashboard') }}">
        <label class="cari">
            <x-ikon nama="cari" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari siswa...">
        </label>
        <select name="status" data-auto aria-label="Filter status">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Kunjungan::STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

@include('admin.partials.tabel-kunjungan', ['items' => $kunjungan, 'mulai' => 1])

<p class="tautan-bawah"><a class="tautan" href="{{ route('admin.kunjungan.index') }}">Lihat semua data kunjungan →</a></p>
@endsection
