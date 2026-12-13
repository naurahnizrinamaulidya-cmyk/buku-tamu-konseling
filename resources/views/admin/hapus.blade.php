@extends('layouts.app')

@section('judul', 'Data Hapus')

@section('isi')
<header class="judul-halaman">
    <p class="remah">DATA HAPUS</p>
    <h1>Data Hapus Siswa</h1>
    <p>Daftar data siswa yang telah dihapus dari sistem.</p>
</header>

<form class="filter" method="GET" action="{{ route('admin.hapus.index') }}">
    <label class="cari">
        <x-ikon nama="cari" />
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa...">
    </label>
    <select name="kelas" data-auto aria-label="Filter kelas">
        <option value="">Kelas: Semua</option>
        @foreach ($daftarKelas as $kelas)
            <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
        @endforeach
    </select>
</form>

<div class="kartu tanpa-padding">
    <table class="tabel">
        <thead>
            <tr>
                <th class="sempit">No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Tanggal Dihapus</th>
                <th class="kanan">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswa as $s)
                <tr>
                    <td data-label="No">{{ $siswa->firstItem() + $loop->index }}</td>
                    <td data-label="NIS">{{ $s->username }}</td>
                    <td data-label="Nama Siswa"><strong>{{ $s->name }}</strong></td>
                    <td data-label="Kelas">{{ $s->kelas }}</td>
                    <td data-label="Jurusan">{{ $s->jurusan }}</td>
                    <td data-label="Dihapus">{{ $s->deleted_at->translatedFormat('d M Y') }}</td>
                    <td data-label="Aksi" class="kanan">
                        <div class="aksi-baris">
                            <form method="POST" action="{{ route('admin.hapus.pulihkan', $s->id) }}"
                                  data-konfirmasi data-judul="Pulihkan Data?"
                                  data-teks="Apakah Anda yakin ingin mengembalikan data siswa ini?"
                                  data-label="Pulihkan" data-ikon="ok" data-tombol="hijau">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="tombol tombol-kecil tombol-garis-hijau">Pulihkan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.hapus.permanen', $s->id) }}"
                                  data-konfirmasi data-judul="Hapus Permanen?"
                                  data-teks="Data ini akan dihapus permanen beserta seluruh riwayat kunjungannya dan tidak dapat dikembalikan."
                                  data-label="Hapus Permanen" data-ikon="bad" data-tombol="merah">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol tombol-kecil tombol-garis-merah">Hapus Permanen</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="kosong"><td colspan="7">Tidak ada data siswa yang dihapus.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('partials.paginasi', ['paginator' => $siswa, 'satuan' => 'data'])
@endsection
