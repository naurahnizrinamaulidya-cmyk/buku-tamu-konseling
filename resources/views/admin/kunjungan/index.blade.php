@extends('layouts.app')

@section('judul', 'Data Kunjungan')

@section('isi')
<header class="judul-halaman">
    <h1>Data Kunjungan Siswa</h1>
    <p>Daftar siswa yang telah mengisi formulir kunjungan bimbingan konseling.</p>
</header>

<form class="filter" method="GET" action="{{ route('admin.kunjungan.index') }}">
    <label class="cari">
        <x-ikon nama="cari" />
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa atau NIS...">
    </label>
    <select name="status" data-auto aria-label="Filter status">
        <option value="">Status: Semua</option>
        @foreach (\App\Models\Kunjungan::STATUS as $nilai => $label)
            <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="kelas" data-auto aria-label="Filter kelas">
        <option value="">Kelas: Semua</option>
        @foreach ($daftarKelas as $kelas)
            <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
        @endforeach
    </select>
    <a class="tombol tombol-kecil geser-kanan" target="_blank" rel="noopener"
       href="{{ route('admin.kunjungan.cetak', request()->only('q', 'status', 'kelas')) }}">
        <x-ikon nama="unduh" /> Ekspor PDF
    </a>
</form>

@include('admin.partials.tabel-kunjungan', ['items' => $kunjungan, 'mulai' => $kunjungan->firstItem() ?? 1, 'nis' => true])
@include('partials.paginasi', ['paginator' => $kunjungan, 'satuan' => 'kunjungan'])
@endsection
