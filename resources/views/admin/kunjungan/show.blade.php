@extends('layouts.app')

@section('judul', 'Detail Kunjungan')

@section('isi')
<header class="judul-halaman">
    <p class="remah">DATA KUNJUNGAN &gt; DETAIL</p>
    <h1>Detail Kunjungan Siswa</h1>
</header>

<div class="dua-kolom">
    <section class="kartu">
        <h2 class="subjudul">Informasi Kunjungan</h2>
        <dl class="info">
            <dt>Nama Siswa</dt><dd><strong>{{ $kunjungan->siswa->name }}</strong></dd>
            <dt>NIS</dt><dd>{{ $kunjungan->siswa->username }}</dd>
            <dt>Kelas</dt><dd>{{ $kunjungan->siswa->kelas }}</dd>
            <dt>Tanggal</dt><dd>{{ $kunjungan->tanggal->translatedFormat('d F Y') }}</dd>
            <dt>Keperluan</dt><dd><strong>{{ $kunjungan->label_keperluan }}</strong></dd>
        </dl>

        <h3 class="label-kecil">Pesan / Keluhan Siswa</h3>
        <blockquote class="kutipan">{{ $kunjungan->pesan }}</blockquote>
    </section>

    <form class="kartu" method="POST" action="{{ route('admin.kunjungan.update', $kunjungan) }}" novalidate>
        @csrf
        @method('PUT')
        <h2 class="subjudul">Tindakan Guru BK</h2>

        <div class="field">
            <label for="status">Status Tindak Lanjut</label>
            <select id="status" name="status" @class(['salah' => $errors->has('status')])>
                @foreach (\App\Models\Kunjungan::STATUS as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('status', $kunjungan->status) === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <span class="galat">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="catatan_guru">Catatan / Hasil Konseling</label>
            <textarea id="catatan_guru" name="catatan_guru" rows="6"
                      placeholder="Tuliskan rekomendasi, kesimpulan bimbingan, atau jadwal temu lanjutan di sini..."
                      @class(['salah' => $errors->has('catatan_guru')])>{{ old('catatan_guru', $kunjungan->catatan_guru) }}</textarea>
            @error('catatan_guru') <span class="galat">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="tombol tombol-penuh">Simpan Perubahan</button>
        <a class="tombol tombol-garis tombol-penuh jarak-atas" href="{{ route('admin.kunjungan.index') }}">Kembali</a>
    </form>
</div>
@endsection
