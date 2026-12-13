@extends('layouts.app')

@php $ubah = $kunjungan->exists; @endphp

@section('judul', $ubah ? 'Ubah Kunjungan' : 'Buku Tamu')

@section('isi')
<header class="judul-halaman">
    <h1>{{ $ubah ? 'Ubah Kunjungan Konseling' : 'Formulir Buku Tamu Konseling' }}</h1>
    <p>Isi detail di bawah untuk mengajukan atau melakukan pencatatan kunjungan bimbingan konseling.</p>
</header>

<form class="kartu" method="POST"
      action="{{ $ubah ? route('siswa.kunjungan.update', $kunjungan) : route('siswa.kunjungan.store') }}" novalidate>
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="grid grid-3">
        <div class="field">
            <label>Nama Lengkap</label>
            <input type="text" value="{{ $user->name }}" disabled>
        </div>
        <div class="field">
            <label>NIS (Nomor Induk Siswa)</label>
            <input type="text" value="{{ $user->username }}" disabled>
        </div>
        <div class="field">
            <label>Kelas</label>
            <input type="text" value="{{ $user->kelas }}" disabled>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="field">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input id="tanggal" type="date" name="tanggal"
                   value="{{ old('tanggal', $kunjungan->tanggal?->toDateString()) }}"
                   @class(['salah' => $errors->has('tanggal')])>
            @error('tanggal') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="keperluan">Keperluan Konseling</label>
            <select id="keperluan" name="keperluan" @class(['salah' => $errors->has('keperluan')])>
                <option value="">Pilih Keperluan</option>
                @foreach (\App\Models\Kunjungan::KEPERLUAN as $kunci => $item)
                    <option value="{{ $kunci }}" @selected(old('keperluan', $kunjungan->keperluan) === $kunci)>{{ $item['label'] }}</option>
                @endforeach
            </select>
            @error('keperluan') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="field">
        <label for="pesan">Pesan / Keluhan</label>
        <textarea id="pesan" name="pesan" rows="5" maxlength="1000"
                  placeholder="Tuliskan pesan singkat atau deskripsi keperluan Anda di sini..."
                  @class(['salah' => $errors->has('pesan')])>{{ old('pesan', $kunjungan->pesan) }}</textarea>
        @error('pesan') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="aksi-form">
        <button type="submit" class="tombol">{{ $ubah ? 'Simpan Perubahan' : 'Kirim' }}</button>
        <a class="tombol tombol-garis" href="{{ $ubah ? route('siswa.kunjungan.show', $kunjungan) : route('siswa.dashboard') }}">Batal</a>
    </div>
</form>
@endsection
