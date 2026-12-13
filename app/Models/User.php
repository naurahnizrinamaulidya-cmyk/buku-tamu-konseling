<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public const DAFTAR_KELAS = [
        'X - 1', 'X - 2', 'X - 3', 'X - 4',
        'XI - IPA 1', 'XI - IPA 2', 'XI - IPA 3', 'XI - IPS 1', 'XI - IPS 2',
        'XII - IPA 1', 'XII - IPA 2', 'XII - IPS 1', 'XII - IPS 2',
    ];

    protected $fillable = [
        'name', 'username', 'email', 'password',
        'kelas', 'jurusan', 'no_telepon', 'jabatan', 'bidang',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function scopeSiswa(Builder $query): Builder
    {
        return $query->where('role', 'siswa');
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if (blank($kata)) {
            return $query;
        }

        return $query->where(function ($w) use ($kata) {
            $w->where('name', 'like', "%{$kata}%")
                ->orWhere('username', 'like', "%{$kata}%");
        });
    }

    public static function jurusanDariKelas(?string $kelas): string
    {
        $kelas = (string) $kelas;

        if (str_contains($kelas, 'IPA')) {
            return 'IPA';
        }

        return str_contains($kelas, 'IPS') ? 'IPS' : 'Umum';
    }

    public function getJurusanLengkapAttribute(): string
    {
        return match ($this->jurusan) {
            'IPA' => 'Ilmu Pengetahuan Alam (IPA)',
            'IPS' => 'Ilmu Pengetahuan Sosial (IPS)',
            default => 'Umum',
        };
    }

    // Dipakai untuk rekap laporan per jenjang kelas
    public function getJenjangAttribute(): string
    {
        $kelas = (string) $this->kelas;

        if (str_starts_with($kelas, 'XII')) {
            return str_contains($kelas, 'IPS') ? 'Kelas XII - IPS' : 'Kelas XII - IPA';
        }

        return str_starts_with($kelas, 'XI') ? 'Kelas XI' : 'Kelas X';
    }

    public function getTingkatAttribute(): string
    {
        return strtok((string) $this->kelas, ' ') ?: '-';
    }
}
