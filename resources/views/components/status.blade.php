@props(['nilai'])
<span class="badge badge-{{ $nilai }}">{{ \App\Models\Kunjungan::STATUS[$nilai] ?? '-' }}</span>
