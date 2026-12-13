@extends('layouts.app')

@section('judul', 'Profil Saya')

@section('isi')
<header class="judul-halaman">
    <h1>Profil Saya</h1>
    <p>Informasi detail data diri siswa yang terdaftar pada sistem bimbingan konseling.</p>
</header>

@include('partials.kartu-profil', [
    'user' => $user,
    'sub' => 'Siswa Aktif • Kelas ' . $user->tingkat,
    'data' => [
        'Nama Lengkap' => $user->name,
        'NIS (Nomor Induk Siswa)' => $user->username,
        'Kelas' => $user->kelas,
        'Jurusan' => $user->jurusan_lengkap,
        'Email' => $user->email,
        'No. Telepon' => $user->no_telepon,
    ],
])
@endsection
