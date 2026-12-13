@extends('layouts.app')

@php $ubah = $siswa->exists; @endphp

@section('judul', $ubah ? 'Ubah Data Siswa' : 'Tambah Siswa')

@section('isi')
<header class="judul-halaman">
    <p class="remah">DATA SISWA &gt; {{ $ubah ? 'UBAH' : 'TAMBAH' }}</p>
    <h1>{{ $ubah ? 'Ubah Data Siswa' : 'Tambah Siswa' }}</h1>
</header>

<form class="kartu" method="POST"
      action="{{ $ubah ? route('admin.siswa.update', $siswa) : route('admin.siswa.store') }}" novalidate>
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="grid grid-2">
        <div class="field">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', $siswa->name) }}" @class(['salah' => $errors->has('name')])>
            @error('name') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="username">NIS (Nomor Induk Siswa)</label>
            <input id="username" type="text" name="username" inputmode="numeric" value="{{ old('username', $siswa->username) }}" @class(['salah' => $errors->has('username')])>
            @error('username') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid grid-2">
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $siswa->email) }}" @class(['salah' => $errors->has('email')])>
            @error('email') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="no_telepon">No. Telepon</label>
            <input id="no_telepon" type="text" name="no_telepon" inputmode="tel" value="{{ old('no_telepon', $siswa->no_telepon) }}" @class(['salah' => $errors->has('no_telepon')])>
            @error('no_telepon') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid grid-2">
        <div class="field">
            <label for="kelas">Kelas</label>
            <select id="kelas" name="kelas" @class(['salah' => $errors->has('kelas')])>
                <option value="">Pilih Kelas</option>
                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas }}" @selected(old('kelas', $siswa->kelas) === $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
            @error('kelas') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="password">{{ $ubah ? 'Password Baru' : 'Password Awal' }}</label>
            <input id="password" type="password" name="password" autocomplete="new-password"
                   placeholder="{{ $ubah ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}" @class(['salah' => $errors->has('password')])>
            @error('password') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="aksi-form">
        <button type="submit" class="tombol">{{ $ubah ? 'Simpan Perubahan' : 'Simpan' }}</button>
        <a class="tombol tombol-garis" href="{{ route('admin.siswa.index') }}">Batal</a>
    </div>
</form>
@endsection
