@if ($paginator->total() > 0)
    <div class="paginasi">
        <span class="paginasi-info">Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} {{ $satuan }}</span>

        @if ($paginator->hasPages())
            <nav class="paginasi-nav" aria-label="Halaman">
                @if ($paginator->onFirstPage())
                    <span class="halaman nonaktif">Sebelumnya</span>
                @else
                    <a class="halaman" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
                @endif

                @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $nomor => $url)
                    <a class="halaman {{ $nomor === $paginator->currentPage() ? 'aktif' : '' }}" href="{{ $url }}">{{ $nomor }}</a>
                @endforeach

                @if ($paginator->hasMorePages())
                    <a class="halaman" href="{{ $paginator->nextPageUrl() }}">Selanjutnya</a>
                @else
                    <span class="halaman nonaktif">Selanjutnya</span>
                @endif
            </nav>
        @endif
    </div>
@endif
