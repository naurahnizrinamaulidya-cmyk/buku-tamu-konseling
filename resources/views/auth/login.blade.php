@extends('layouts.auth')

@php $admin = $peran === 'admin'; @endphp

@section('judul', $admin ? 'Login Admin' : 'Login Siswa')

@section('isi')
<div class="login">
    <section class="login-hero">
        <div class="merek">
            <span class="merek-ikon"><x-ikon nama="topi" /></span>
            <strong>Buku Tamu Konseling</strong>
        </div>

        <div>
            @if ($admin)
                <h1>Portal Admin &amp; Guru BK</h1>
                <p>Kelola data kunjungan konseling siswa, rekap laporan berkala, dan berikan tindak lanjut bimbingan terbaik untuk masa depan siswa-siswa sekolah.</p>
            @else
                <h1>Solusi Terpercaya Bimbingan Konseling Sekolah</h1>
                <p>Sistem informasi layanan BK untuk mempermudah siswa menyampaikan kebutuhan konseling akademik, karir, pribadi, maupun sosial secara terstruktur dan aman.</p>
            @endif
        </div>

        <small>v1.2 • Layanan Bimbingan Konseling Sekolah</small>
    </section>

    <section class="login-panel">
        <div class="login-merek-mobile">
            <span class="merek-ikon besar"><x-ikon nama="topi" /></span>
            <h2>Buku Tamu Konseling</h2>
            <p>{{ $admin ? 'Portal Guru BK & Administrator' : 'Silakan masuk dengan akun siswa' }}</p>
        </div>

        <form class="kartu login-form" method="POST" action="{{ $admin ? route('admin.login.proses') : route('login.proses') }}" novalidate>
            @csrf
            <h2>{{ $admin ? 'Masuk sebagai Admin' : 'Masuk ke Akun Siswa' }}</h2>
            <p class="redup">{{ $admin ? 'Gunakan akun resmi NIP / Kode Guru Anda' : 'Gunakan NIS dan Password yang diberikan sekolah' }}</p>

            @include('partials.flash')

            @if ($errors->any())
                <div class="notif notif-bahaya" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label for="username">{{ $admin ? 'Username atau NIP' : 'NIS (Nomor Induk Siswa)' }}</label>
                <input id="username" name="username" type="text" inputmode="{{ $admin ? 'text' : 'numeric' }}"
                       value="{{ old('username') }}" autocomplete="username" autofocus
                       placeholder="{{ $admin ? 'Masukkan username atau NIP Anda' : 'Masukkan NIS Anda' }}">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-ikon">
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password Anda">
                    <button type="button" class="lihat" data-lihat="password" aria-label="Tampilkan password"><x-ikon nama="mata" /></button>
                </div>
            </div>

            <button type="submit" class="tombol tombol-penuh">{{ $admin ? 'Masuk ke Dashboard' : 'Masuk' }}</button>
        </form>

        <p class="login-tautan">
            @if ($admin)
                Bukan guru BK? <a href="{{ route('login') }}">Masuk sebagai siswa</a>
            @else
                Guru BK atau admin? <a href="{{ route('admin.login') }}">Masuk di sini</a>
            @endif
        </p>
    </section>
</div>
@endsection
