<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    public const KEPERLUAN = [
        'akademik' => ['label' => 'Konseling Akademik & Persiapan Kuliah', 'singkat' => 'Akademik'],
        'karir' => ['label' => 'Konseling Karir / Minat Bakat', 'singkat' => 'Karir'],
        'pribadi' => ['label' => 'Konseling Pribadi dan Sosial', 'singkat' => 'Pribadi & Sosial'],
        'belajar' => ['label' => 'Masalah Pembelajaran di Kelas', 'singkat' => 'Belajar'],
        'beasiswa' => ['label' => 'Informasi Beasiswa', 'singkat' => 'Beasiswa'],
        'lainnya' => ['label' => 'Lainnya', 'singkat' => 'Lainnya'],
    ];

    public const STATUS = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = ['user_id', 'tanggal', 'keperluan', 'pesan', 'status', 'catatan_guru'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getLabelKeperluanAttribute(): string
    {
        return self::KEPERLUAN[$this->keperluan]['label'] ?? '-';
    }

    public function getSingkatKeperluanAttribute(): string
    {
        return self::KEPERLUAN[$this->keperluan]['singkat'] ?? '-';
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? '-';
    }

    public function isMenunggu(): bool
    {
        return $this->status === 'menunggu';
    }

    // Hanya kunjungan milik siswa yang belum dihapus
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereHas('siswa');
    }

    public function scopeSaring(Builder $query, array $filter): Builder
    {
        return $query
            ->when($filter['q'] ?? null, function ($q, $kata) {
                $q->whereHas('siswa', function ($s) use ($kata) {
                    $s->where(function ($w) use ($kata) {
                        $w->where('name', 'like', "%{$kata}%")
                            ->orWhere('username', 'like', "%{$kata}%");
                    });
                });
            })
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filter['kelas'] ?? null, function ($q, $kelas) {
                $q->whereHas('siswa', fn ($s) => $s->where('kelas', $kelas));
            });
    }

    // Pencarian di riwayat siswa: cocokkan label keperluan atau isi pesan
    public function scopeCariKeperluan(Builder $query, string $kata): Builder
    {
        $kunci = collect(self::KEPERLUAN)
            ->filter(fn ($k) => stripos($k['label'], $kata) !== false)
            ->keys()
            ->all();

        return $query->where(function ($w) use ($kunci, $kata) {
            $w->whereIn('keperluan', $kunci)->orWhere('pesan', 'like', "%{$kata}%");
        });
    }
}
