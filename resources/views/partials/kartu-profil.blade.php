<section class="kartu profil">
    <div class="profil-atas">
        <span class="avatar"><x-ikon nama="profil" /></span>
        <h2>{{ $user->name }}</h2>
        @isset($sub)
            <p>{{ $sub }}</p>
        @endisset
    </div>

    <dl class="profil-data">
        @foreach ($data as $label => $isi)
            <div>
                <dt>{{ $label }}</dt>
                <dd>{{ $isi ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="profil-bawah">
        <span>Terdaftar sejak {{ $user->created_at->translatedFormat('F Y') }}</span>
        <form method="POST" action="{{ route('logout') }}"
              data-konfirmasi data-judul="Yakin ingin keluar?" data-teks="Anda akan keluar dari sistem."
              data-label="Logout" data-ikon="warn" data-tombol="merah">
            @csrf
            <button type="submit" class="tombol tombol-kecil tombol-garis-merah">Keluar Akun</button>
        </form>
    </div>
</section>
