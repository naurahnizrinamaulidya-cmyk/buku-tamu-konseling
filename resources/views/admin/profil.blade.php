@extends('layouts.app')

@section('judul', 'Profil Saya')

@section('isi')
<header class="judul-halaman">
    <h1>Profil Saya</h1>
    <p>Informasi detail data diri Admin/Konselor Sekolah yang terdaftar pada sistem bimbingan konseling.</p>
</header>

@include('partials.kartu-profil', [
    'user' => $user,
    'data' => [
        'Nama Lengkap' => $user->name,
        'NIP (Nomor Induk Pegawai)' => $user->username,
        'Jabatan' => $user->jabatan,
        'Bidang' => $user->bidang,
        'Email' => $user->email,
        'No. Telepon' => $user->no_telepon,
    ],
])
@endsection
