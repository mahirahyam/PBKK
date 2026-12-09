<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hello Bro! | PBKK 13</title><link rel="stylesheet" href="{{ asset('css/hello.css') }}"></head>
<body><main><p class="eyebrow">DEV LOG / 013</p><h1>Halo, {{ $nama }}!</h1><p>Selamat datang di halaman Laravel pertamaku. Ini adalah latihan routing dan Blade untuk mata kuliah PBKK.</p><div class="terminal"><span>PLAYER STATUS</span><strong>Ready to start</strong><code>Route → Controller → View</code></div><nav><a href="{{ route('home') }}">Beranda</a><a href="{{ route('halo', ['nama' => 'Player']) }}">Sapa Player</a></nav><footer>PBKK · Latihan 13 / Laravel</footer></main></body></html>
