@if (session('sukses'))
    <div class="notif notif-sukses" role="status" data-otomatis>{{ session('sukses') }}</div>
@endif
@if (session('galat'))
    <div class="notif notif-bahaya" role="alert">{{ session('galat') }}</div>
@endif
