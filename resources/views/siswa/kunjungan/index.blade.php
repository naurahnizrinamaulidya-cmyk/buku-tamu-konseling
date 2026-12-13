@extends('layouts.app')

@section('judul', 'Riwayat Kunjungan')

@section('isi')
<header class="judul-halaman">
    <h1>Riwayat Kunjungan</h1>
    <p>Daftar keseluruhan catatan kehadiran dan bimbingan konseling yang telah Anda lakukan.</p>
</header>

<form class="filter" method="GET" action="{{ route('siswa.kunjungan.index') }}">
    <label class="cari">
        <x-ikon nama="cari" />
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari riwayat konseling...">
    </label>
    <select name="status" data-auto aria-label="Filter status">
        <option value="">Semua Status</option>
        @foreach (\App\Models\Kunjungan::STATUS as $nilai => $label)
            <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
</form>

<div class="kartu tanpa-padding">
    <table class="tabel">
        <thead>
            <tr>
                <th class="sempit">No</th>
                <th>Tanggal</th>
                <th>Keperluan Konseling</th>
                <th>Status</th>
                <th class="kanan">Detail</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $k)
                <tr>
                    <td data-label="No">{{ $kunjungan->firstItem() + $loop->index }}</td>
                    <td data-label="Tanggal">{{ $k->tanggal->translatedFormat('d F Y') }}</td>
                    <td data-label="Keperluan">{{ $k->label_keperluan }}</td>
                    <td data-label="Status"><x-status :nilai="$k->status" /></td>
                    <td data-label="Detail" class="kanan"><a class="tautan" href="{{ route('siswa.kunjungan.show', $k) }}">Lihat</a></td>
                </tr>
            @empty
                <tr class="kosong"><td colspan="5">Tidak ada riwayat kunjungan yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('partials.paginasi', ['paginator' => $kunjungan, 'satuan' => 'kunjungan'])
@endsection
