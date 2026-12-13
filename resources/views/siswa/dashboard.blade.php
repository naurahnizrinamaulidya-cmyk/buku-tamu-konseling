@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
<header class="judul-halaman">
    <h1>Selamat Datang, {{ $user->name }}</h1>
    <p>Kelas {{ $user->kelas }} • NIS: {{ $user->username }}</p>
</header>

<section class="banner">
    <div>
        <h2>Isi Buku Tamu Konseling</h2>
        <p>Sampaikan keperluan, pertanyaan, atau keluhan Anda kepada Guru Bimbingan Konseling (BK) sekolah. Kami siap mendengarkan dan membantu Anda.</p>
    </div>
    <a href="{{ route('siswa.kunjungan.create') }}" class="tombol"><x-ikon nama="plus" /> Buat Kunjungan Baru</a>
</section>

<div class="baris-judul">
    <h2 class="subjudul">Riwayat Terakhir</h2>
    <a href="{{ route('siswa.kunjungan.index') }}" class="tautan">Lihat Semua</a>
</div>

<div class="kartu tanpa-padding">
    <table class="tabel">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keperluan Konseling</th>
                <th>Status</th>
                <th class="kanan">Detail</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $k)
                <tr>
                    <td data-label="Tanggal">{{ $k->tanggal->translatedFormat('d F Y') }}</td>
                    <td data-label="Keperluan">{{ $k->label_keperluan }}</td>
                    <td data-label="Status"><x-status :nilai="$k->status" /></td>
                    <td data-label="Detail" class="kanan"><a class="tautan" href="{{ route('siswa.kunjungan.show', $k) }}">Lihat</a></td>
                </tr>
            @empty
                <tr class="kosong"><td colspan="4">Belum ada kunjungan. Klik “Buat Kunjungan Baru” untuk mengisi buku tamu.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
