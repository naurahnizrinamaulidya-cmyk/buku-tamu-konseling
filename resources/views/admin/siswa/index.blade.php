@extends('layouts.app')

@section('judul', 'Data Siswa')

@section('isi')
<header class="judul-halaman judul-aksi">
    <div>
        <h1>Data Siswa</h1>
        <p>Kelola akun siswa yang dapat menggunakan Buku Tamu Konseling.</p>
    </div>
    <a href="{{ route('admin.siswa.create') }}" class="tombol"><x-ikon nama="plus" /> Tambah Siswa</a>
</header>

<form class="filter" method="GET" action="{{ route('admin.siswa.index') }}">
    <label class="cari">
        <x-ikon nama="cari" />
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa atau NIS...">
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
                <th>Kunjungan</th>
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
                    <td data-label="Kunjungan">{{ $s->kunjungans_count }}</td>
                    <td data-label="Aksi" class="kanan">
                        <div class="aksi-baris">
                            <a class="tombol tombol-kecil tombol-garis" href="{{ route('admin.siswa.edit', $s) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}"
                                  data-konfirmasi data-judul="Hapus Data Siswa?"
                                  data-teks="{{ $s->name }} akan dipindahkan ke Data Hapus dan masih bisa dipulihkan."
                                  data-label="Hapus" data-ikon="bad" data-tombol="merah">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol tombol-kecil tombol-garis-merah">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="kosong"><td colspan="7">Belum ada data siswa yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('partials.paginasi', ['paginator' => $siswa, 'satuan' => 'siswa'])
@endsection
