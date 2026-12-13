<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatAdmin();
        $siswa = $this->buatSiswa();
        $this->buatKunjungan($siswa);
    }

    private function buatAdmin(): void
    {
        User::forceCreate([
            'name' => 'Dra. Cantika Ayu',
            'username' => '67890',
            'email' => 'cantika@sekolah.sch.id',
            'password' => 'cantika.bk',
            'role' => 'admin',
            'no_telepon' => '080987654321',
            'jabatan' => 'Admin/Konselor Sekolah',
            'bidang' => 'Bimbingan & Konseling',
            'created_at' => '2022-06-13 08:00:00',
            'updated_at' => '2022-06-13 08:00:00',
        ]);
    }

    private function buatSiswa(): array
    {
        // [nama, NIS, kelas, tanggal dihapus]
        $daftar = [
            ['Budi Santoso', '12345', 'XII - IPA 1', null],
            ['Siti Rahma', '12346', 'XI - IPS 2', null],
            ['Rian Hidayat', '12347', 'X - 4', null],
            ['Anisa Putri', '12348', 'XII - IPS 1', null],
            ['Dodi Pratama', '12349', 'XI - IPA 3', null],
            ['Eka Wijaya', '12350', 'X - 1', null],
            ['Dewi Lestari', '12351', 'XII - IPS 1', null],
            ['Ahmad Fauzi', '12352', 'XI - IPS 2', null],
            ['Nurul Hidayah', '12353', 'X - 2', null],
            ['Fajar Ramadhan', '12354', 'XII - IPA 2', null],
            ['Putri Amelia', '12355', 'XI - IPA 1', null],
            ['Rizky Maulana', '12356', 'X - 3', null],
            ['Lukman Hakim', '12357', 'XII - IPA 2', '2026-08-15 09:20:00'],
            ['Maya Sari', '12358', 'XI - IPS 1', '2026-08-14 13:05:00'],
            ['Yoga Pratama', '12359', 'X - 4', '2026-08-12 10:40:00'],
        ];

        $hasil = [];

        foreach ($daftar as $i => [$nama, $nis, $kelas, $dihapus]) {
            $depan = strtolower(strtok($nama, ' '));

            $hasil[] = User::forceCreate([
                'name' => $nama,
                'username' => $nis,
                'email' => $depan . '@siswa.sch.id',
                'password' => $depan . '123',
                'role' => 'siswa',
                'kelas' => $kelas,
                'jurusan' => User::jurusanDariKelas($kelas),
                'no_telepon' => $i === 0 ? '081234567890' : '0812345' . (6700 + $i),
                'created_at' => '2024-07-15 07:30:00',
                'updated_at' => '2024-07-15 07:30:00',
                'deleted_at' => $dihapus,
            ]);
        }

        return $hasil;
    }

    private function buatKunjungan(array $siswa): void
    {
        $aktif = collect($siswa)->filter(fn ($s) => $s->deleted_at === null)->values();
        $budi = $aktif->first();

        $pesan = [
            'akademik' => [
                'Saya kesulitan mengatur waktu belajar menjelang ujian dan ingin tahu cara menyusun jadwal yang realistis.',
                'Saya bingung memilih jurusan kuliah yang cocok dengan nilai rapor saya.',
            ],
            'karir' => [
                'Saya ingin tahu bidang pekerjaan yang sesuai dengan minat dan bakat saya.',
                'Mohon bantuan membaca hasil tes minat bakat yang kemarin dibagikan.',
            ],
            'pribadi' => [
                'Saya sering merasa cemas saat harus bicara di depan kelas dan ingin belajar mengatasinya.',
                'Ada masalah dengan teman sekelas dan saya bingung cara menyelesaikannya.',
            ],
            'belajar' => [
                'Saya sulit memahami materi di beberapa mata pelajaran dan nilai ulangan saya turun.',
                'Saya sering kehilangan fokus saat pelajaran berlangsung.',
            ],
            'beasiswa' => [
                'Saya ingin mencari informasi beasiswa untuk melanjutkan kuliah S1.',
                'Apa saja syarat dan jadwal pendaftaran beasiswa prestasi tahun ini?',
            ],
            'lainnya' => [
                'Saya ingin menyampaikan keluhan terkait jadwal pelajaran di luar jam kelas.',
            ],
        ];

        $catatan = [
            'Sesi konseling sudah dilaksanakan. Siswa diminta menyusun rencana mingguan dan melapor kembali dua minggu lagi.',
            'Sudah dibahas bersama. Siswa diarahkan mengikuti kegiatan bimbingan kelompok sesuai jadwal BK.',
            'Konseling selesai, tidak diperlukan tindak lanjut. Pintu BK tetap terbuka bila siswa membutuhkan.',
        ];

        // Kunjungan Budi mengikuti contoh pada desain
        $budiData = [
            ['2026-08-15', 'akademik', 'menunggu', 'Saya merasa kesulitan untuk mengatur waktu belajar menjelang ujian akhir dan persiapan masuk perguruan tinggi negeri. Saya butuh arahan terkait program studi yang sesuai minat dan jalur pendaftarannya.'],
            ['2026-08-10', 'karir', 'selesai', $pesan['karir'][0]],
            ['2026-08-03', 'belajar', 'selesai', $pesan['belajar'][0]],
            ['2026-07-28', 'pribadi', 'diproses', $pesan['pribadi'][0]],
            ['2026-07-20', 'beasiswa', 'selesai', $pesan['beasiswa'][0]],
            ['2026-07-12', 'lainnya', 'selesai', $pesan['lainnya'][0]],
        ];

        foreach ($budiData as [$tanggal, $keperluan, $status, $isi]) {
            $this->simpan($budi, $tanggal, $keperluan, $status, $isi, $status === 'selesai' ? $catatan[0] : null);
        }

        // Kunjungan siswa lain, diacak tetapi hasilnya selalu sama
        mt_srand(2026);
        $kunci = array_keys($pesan);
        $awal = strtotime('2026-07-01');
        $akhir = strtotime('2026-08-19');

        for ($n = 0; $n < 70; $n++) {
            $murid = $aktif[mt_rand(1, $aktif->count() - 1)];
            $tanggal = date('Y-m-d', mt_rand($awal, $akhir));
            $keperluan = $kunci[mt_rand(0, count($kunci) - 1)];
            $isi = $pesan[$keperluan][mt_rand(0, count($pesan[$keperluan]) - 1)];

            if ($tanggal <= '2026-08-05') {
                $status = mt_rand(1, 10) <= 9 ? 'selesai' : 'diproses';
            } elseif ($tanggal >= '2026-08-12') {
                $status = mt_rand(1, 10) <= 6 ? 'menunggu' : 'diproses';
            } else {
                $status = ['menunggu', 'diproses', 'selesai'][mt_rand(0, 2)];
            }

            $this->simpan($murid, $tanggal, $keperluan, $status, $isi, $status === 'selesai' ? $catatan[mt_rand(0, 2)] : null);
        }
    }

    private function simpan(User $siswa, string $tanggal, string $keperluan, string $status, string $pesan, ?string $catatan): void
    {
        Kunjungan::forceCreate([
            'user_id' => $siswa->id,
            'tanggal' => $tanggal,
            'keperluan' => $keperluan,
            'pesan' => $pesan,
            'status' => $status,
            'catatan_guru' => $catatan,
            'created_at' => $tanggal . ' 08:00:00',
            'updated_at' => $tanggal . ' 08:00:00',
        ]);
    }
}
