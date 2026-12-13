<div class="modal-latar" id="modal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-judul">
        <div class="modal-kepala">
            <span class="modal-ikon" id="modal-ikon"></span>
            <div>
                <h3 id="modal-judul"></h3>
                <p id="modal-teks"></p>
            </div>
        </div>
        <div class="modal-aksi">
            <button type="button" class="tombol tombol-abu" data-tutup>Batal</button>
            <button type="button" class="tombol" id="modal-ya"></button>
        </div>
    </div>
</div>

<template id="ikon-warn"><x-ikon nama="info" /></template>
<template id="ikon-ok"><x-ikon nama="cek" /></template>
<template id="ikon-bad"><x-ikon nama="peringatan" /></template>
