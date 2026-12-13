@extends('layouts.app')

@section('judul', 'Detail Kunjungan')

@section('isi')
<header class="judul-halaman">
    <p class="remah">RIWAYAT &gt; DETAIL</p>
    <h1>Detail Kunjungan</h1>
</header>

<section class="kartu kartu-sempit">
    <dl class="info">
        <dt>Tanggal</dt>
        <dd>{{ $kunjungan->tanggal->translatedFormat('d F Y') }}</dd>
        <dt>Keperluan</dt>
        <dd><strong>{{ $kunjungan->label_keperluan }}</strong></dd>
        <dt>Status</dt>
        <dd><x-status :nilai="$kunjungan->status" /></dd>
    </dl>

    <h3 class="label-kecil">Pesan / Keluhan</h3>
    <blockquote class="kutipan">{{ $kunjungan->pesan }}</blockquote>

    <h3 class="label-kecil">Catatan Guru BK</h3>
    @if ($kunjungan->catatan_guru)
        <blockquote class="kutipan kutipan-guru">{{ $kunjungan->catatan_guru }}</blockquote>
    @else
        <p class="redup">Belum ada catatan dari Guru BK.</p>
    @endif

    <div class="aksi-form">
        <a class="tombol tombol-garis" href="{{ route('siswa.kunjungan.index') }}">Kembali</a>

        @if ($kunjungan->isMenunggu())
            <a class="tombol" href="{{ route('siswa.kunjungan.edit', $kunjungan) }}">Ubah</a>

            <form method="POST" action="{{ route('siswa.kunjungan.destroy', $kunjungan) }}"
                  data-konfirmasi data-judul="Batalkan Kunjungan?"
                  data-teks="Kunjungan ini akan dihapus dan tidak dapat dikembalikan."
                  data-label="Batalkan Kunjungan" data-ikon="bad" data-tombol="merah">
                @csrf
                @method('DELETE')
                <button type="submit" class="tombol tombol-garis-merah">Batalkan Kunjungan</button>
            </form>
        @endif
    </div>
</section>
@endsection
