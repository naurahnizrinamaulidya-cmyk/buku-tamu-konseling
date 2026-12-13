{{-- $items: koleksi kunjungan, $mulai: nomor awal, $nis: tampilkan kolom NIS --}}
@php $nis = $nis ?? false; @endphp
<div class="kartu tanpa-padding">
    <table class="tabel">
        <thead>
            <tr>
                <th class="sempit">No</th>
                <th>Nama Siswa</th>
                @if ($nis) <th>NIS</th> @endif
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th class="kanan">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $k)
                <tr>
                    <td data-label="No">{{ $mulai + $loop->index }}</td>
                    <td data-label="Nama Siswa"><strong>{{ $k->siswa->name }}</strong></td>
                    @if ($nis) <td data-label="NIS">{{ $k->siswa->username }}</td> @endif
                    <td data-label="Kelas">{{ $k->siswa->kelas }}</td>
                    <td data-label="Tanggal">{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                    <td data-label="Keperluan">{{ $k->label_keperluan }}</td>
                    <td data-label="Status"><x-status :nilai="$k->status" /></td>
                    <td data-label="Aksi" class="kanan"><a class="tautan tebal" href="{{ route('admin.kunjungan.show', $k) }}">Detail</a></td>
                </tr>
            @empty
                <tr class="kosong"><td colspan="{{ $nis ? 8 : 7 }}">Tidak ada data kunjungan yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
