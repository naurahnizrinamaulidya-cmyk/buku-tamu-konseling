# Buku Tamu Konseling (Laravel)

Prototype sistem informasi layanan Bimbingan Konseling sekolah, dibuat mengikuti desain Figma
(login, dashboard, buku tamu, riwayat, profil untuk siswa; dashboard, data kunjungan, data siswa,
data hapus, laporan, profil untuk admin/Guru BK) lengkap dengan tampilan desktop dan mobile.

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- Laravel 11 atau 12 (proyek kosong)
- SQLite (bawaan Laravel) atau MySQL

## Cara pasang

```bash
composer create-project laravel/laravel buku-tamu-konseling
```

1. Ekstrak isi zip ini ke folder `buku-tamu-konseling`, pilih *replace* bila ada file yang bentrok
   (`routes/web.php`, `AppServiceProvider.php`, `DatabaseSeeder.php`, `tests/Feature/ExampleTest.php`).
2. Jalankan:

```bash
cd buku-tamu-konseling
php artisan migrate --seed
php artisan serve
```

3. Buka http://127.0.0.1:8000

Untuk MySQL, ubah bagian `DB_*` di `.env`, buat databasenya dulu, lalu jalankan `php artisan migrate --seed`.
Tidak ada proses `npm`/Vite, CSS dan JS ada di folder `public`.

## Akun contoh

| Peran | Login | Password | Alamat |
|-------|-------|----------|--------|
| Siswa | NIS `12345` (Budi Santoso) | `budi123` | `/login` |
| Siswa lain | NIS `12346`, `12347`, ... | `siti123`, `rian123`, ... (nama depan + 123) | `/login` |
| Admin / Guru BK | `67890` (Dra. Cantika Ayu) | `cantika.bk` | `/admin/login` |

## Fitur dan CRUD

| Modul | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Kunjungan (siswa) | Isi buku tamu | Dashboard, riwayat (cari + filter status), detail | Ubah kunjungan (selama status Menunggu) | Batalkan kunjungan (selama status Menunggu) |
| Kunjungan (admin) | - | Daftar (cari, filter status & kelas, paginasi), detail, cetak/ekspor PDF | Status tindak lanjut + catatan Guru BK | - |
| Data siswa (admin) | Tambah siswa | Daftar (cari, filter kelas, paginasi) | Ubah data / reset password | Hapus (soft delete) |
| Data hapus (admin) | - | Daftar siswa terhapus | Pulihkan | Hapus permanen (beserta kunjungannya) |
| Laporan BK | - | Rekap per periode, kelas, dan jenjang | - | - |
| Autentikasi | - | Login terpisah siswa & admin, profil | - | Logout (dengan konfirmasi) |

Catatan teknis:

- Hak akses dipisah lewat middleware `EnsureRole` (`siswa` / `admin`). Siswa hanya bisa melihat dan mengubah kunjungannya sendiri.
- Siswa yang dihapus memakai *soft delete*, sehingga tidak bisa login dan hilang dari daftar kunjungan sampai dipulihkan.
- Tombol **Ekspor PDF** membuka halaman cetak, lalu pilih *Save as PDF* di dialog print browser (tanpa paket tambahan).
- Zona waktu diatur ke `Asia/Makassar` dan bahasa tanggal ke Indonesia di `AppServiceProvider`. Ganti di sana bila perlu.
- Daftar kelas ada di konstanta `User::DAFTAR_KELAS`, daftar keperluan konseling di `Kunjungan::KEPERLUAN`.

## Struktur file penting

```
app/Http/Controllers/Auth/LoginController.php
app/Http/Controllers/Siswa/{DashboardController,KunjunganController}.php
app/Http/Controllers/Admin/{DashboardController,KunjunganController,SiswaController,DataHapusController,LaporanController}.php
app/Http/Controllers/ProfilController.php
app/Http/Middleware/EnsureRole.php
app/Models/{User,Kunjungan}.php
database/migrations/   (kolom tambahan users + tabel kunjungan)
database/seeders/DatabaseSeeder.php
resources/views/       (layouts, auth, siswa, admin, partials, components)
public/css/app.css, public/js/app.js
routes/web.php
```
