<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kunjungan Konseling</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111; margin: 32px; font-size: 12px; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #555; margin-bottom: 16px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        .alat { margin-bottom: 16px; }
        .alat button { padding: 8px 14px; cursor: pointer; }
        @media print { .alat { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="alat"><button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>

    <h1>Rekap Data Kunjungan Konseling</h1>
    <div class="meta">
        Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}<br>
        Filter:
        Status {{ !empty($filter['status']) ? \App\Models\Kunjungan::STATUS[$filter['status']] ?? 'Semua' : 'Semua' }},
        Kelas {{ $filter['kelas'] ?? 'Semua' }}@if (!empty($filter['q'])), kata kunci “{{ $filter['q'] }}”@endif<br>
        Jumlah data: {{ $kunjungan->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Siswa</th><th>NIS</th><th>Kelas</th>
                <th>Tanggal</th><th>Keperluan</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungan as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->siswa->name }}</td>
                    <td>{{ $k->siswa->username }}</td>
                    <td>{{ $k->siswa->kelas }}</td>
                    <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                    <td>{{ $k->label_keperluan }}</td>
                    <td>{{ $k->label_status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
