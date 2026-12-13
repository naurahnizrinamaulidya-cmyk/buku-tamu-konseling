(function () {
    // Modal konfirmasi untuk form bertanda data-konfirmasi (logout, hapus, pulihkan, dll.)
    var latar = document.getElementById('modal');
    var formAktif = null;

    function tutup() {
        if (latar) latar.hidden = true;
        formAktif = null;
    }

    function buka(form) {
        var d = form.dataset;
        var ikon = document.getElementById('modal-ikon');
        var ya = document.getElementById('modal-ya');

        document.getElementById('modal-judul').textContent = d.judul || 'Yakin?';
        document.getElementById('modal-teks').textContent = d.teks || '';

        var jenis = d.ikon || 'warn';
        var templat = document.getElementById('ikon-' + jenis);
        ikon.className = 'modal-ikon ' + jenis;
        ikon.innerHTML = templat ? templat.innerHTML : '';

        ya.textContent = d.label || 'Ya';
        ya.className = 'tombol tombol-' + (d.tombol || 'merah');

        formAktif = form;
        latar.hidden = false;
        ya.focus();
    }

    if (latar) {
        document.addEventListener('submit', function (e) {
            if (e.target.hasAttribute('data-konfirmasi')) {
                e.preventDefault();
                buka(e.target);
            }
        });

        document.getElementById('modal-ya').addEventListener('click', function () {
            if (formAktif) formAktif.submit();
        });

        latar.addEventListener('click', function (e) {
            if (e.target === latar || e.target.hasAttribute('data-tutup')) tutup();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !latar.hidden) tutup();
        });
    }

    // Filter dropdown langsung dikirim saat dipilih
    document.querySelectorAll('select[data-auto]').forEach(function (el) {
        el.addEventListener('change', function () { el.form.submit(); });
    });

    // Tampilkan / sembunyikan password
    document.querySelectorAll('[data-lihat]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.getElementById(tombol.dataset.lihat);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // Pesan sukses hilang sendiri
    document.querySelectorAll('.notif[data-otomatis]').forEach(function (el) {
        setTimeout(function () {
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 4500);
    });
})();
