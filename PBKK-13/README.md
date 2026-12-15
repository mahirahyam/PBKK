# Tugas 13 PBKK - Pengenalan Laravel

Pada pertemuan ini, materi yang dipelajari adalah pengenalan framework Laravel. Berbeda dengan tugas sebelumnya yang menggunakan CodeIgniter, latihan kali ini dimulai dari membuat project baru dan menampilkan halaman sederhana melalui Laravel. Saya memilih tema game development untuk tampilan halaman Halo Bro agar lebih sesuai dengan minat saya.

## Instalasi Laravel

Laravel membutuhkan PHP dan Composer. Project ini menggunakan Laravel 12 karena PHP 8.3 sudah mendukung versi tersebut. Versi PHP dan Composer dapat dicek melalui terminal:

```powershell
php -v
composer --version
```

Untuk mempelajari cara instalasi menggunakan Laravel Installer, perintahnya adalah `composer global require laravel/installer`, lalu `laravel --version`. Pada project ini saya menyediakan alternatif instalasi dengan Composer create-project melalui script `setup.ps1`, sehingga versi framework dapat ditentukan tanpa mengatur PATH Laravel Installer.

```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
cd runtime
php artisan --version
php artisan serve
```

Buka http://localhost:8000. Script memasang framework dalam folder `runtime` dan menyalin file latihan. Session dan cache menggunakan file sehingga halaman tidak membutuhkan koneksi database. Folder runtime tidak perlu diunggah ke GitHub karena dapat dibuat kembali melalui script instalasi.

## Routing

Route berada pada `routes/web.php`. Ada dua route GET yang diarahkan ke method `index` pada controller yang sama.

```php
Route::get('/', [HelloController::class, 'index'])->name('home');
Route::get('/halo/{nama?}', [HelloController::class, 'index'])->name('halo');
```

Route pertama digunakan untuk halaman utama. Route kedua menerima parameter nama yang bersifat opsional. Misalnya, URL `/halo/Player` akan menampilkan sapaan untuk Player.

## Controller

File `app/Http/Controllers/HelloController.php` menerima parameter nama dari route dan mengirimkannya ke view.

```php
public function index(string $nama = 'Bro')
{
    return view('hello', ['nama' => $nama]);
}
```

Jika nama tidak diberikan, controller menggunakan nilai bawaan Bro. Dengan cara ini saya tidak perlu membuat view yang berbeda untuk setiap nama.

## Blade template

Tampilan dibuat di `resources/views/hello.blade.php`. Blade digunakan untuk menampilkan variabel yang diterima dari controller.

```blade
<h1>Halo, {{ $nama }}!</h1>
```

Sintaks tersebut melakukan escaping HTML secara otomatis. Untuk tampilan, saya menggunakan CSS biasa yang disimpan pada `public/css/hello.css`. Desainnya dibuat menyerupai kartu status pemain dengan latar gelap dan aksen hijau. Tidak ada proses build frontend karena CSS dapat langsung dibaca oleh browser.

## Pengujian dan dokumentasi

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Parameter nama diuji melalui URL dan teks sapaan pada halaman diperiksa setelah setiap permintaan.

| URL | HTTP | Hasil |
| --- | --- | --- |
| `/` | 200 | Halaman menampilkan **Halo, Bro!** |
| `/halo` | 200 | Nama bawaan Bro tetap digunakan. |
| `/halo/Player` | 200 | Sapaan berubah menjadi **Halo, Player!** |
| `/halo/Mahirah%20Yasmin` | 200 | Spasi pada nama tampil dengan benar di layar 390 × 844 piksel. |
| `/halo/a/b` | 404 | Route menolak segmen tambahan. |

| Sapaan bawaan | Sapaan dengan parameter Player |
| --- | --- |
| ![Sapaan bawaan](docs/pengujian/beranda.png) | ![Sapaan dengan parameter Player](docs/pengujian/player.png) |

**Tampilan ponsel**

<img src="docs/pengujian/ponsel.png" alt="Sapaan Halo, Mahirah Yasmin! di layar ponsel" width="290">

## Kesimpulan

Dari latihan ini, alur yang dipelajari adalah bagaimana URL diterima oleh route, diteruskan ke controller, kemudian data ditampilkan melalui Blade. Karena halaman hanya berisi sapaan, penggunaan model dan database belum diperlukan.

## Referensi

- [Materi Laravel Pak Fajar Baskoro](https://fajarbaskoro.blogspot.com/2019/04/pbkk-laravel.html) (halaman belum dapat diakses saat penyusunan).
- [Referensi cakupan latihan pertemuan 13](https://medium.com/@umilaikh/pertemuan-13-instalisasi-laravel-latihan-hallo-bro-d5a339af8149).
- [Dokumentasi Laravel 12](https://laravel.com/docs/12.x).
