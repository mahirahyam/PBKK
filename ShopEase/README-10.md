# Tugas 10 PBKK – MVC dan Routing CodeIgniter

Pada tugas pertemuan 10 Pemrograman Berbasis Kerangka Kerja (PBKK), mahasiswa diminta membuat landing page untuk aplikasi toko online ShopEase dengan menerapkan routing, controller, dan view pada CodeIgniter.

Pada tugas ini, saya mengambil konsep toko perlengkapan gaming dan aksesori meja komputer. Produk yang ditampilkan antara lain keyboard, mouse, headset, dan deskmat. Selain halaman utama, terdapat halaman katalog dan detail produk agar penerapan routing dapat dicoba melalui beberapa URL yang berbeda.

## Implementasi program

### 1. Routing

Routing pada CodeIgniter digunakan untuk menentukan controller dan method yang akan dijalankan ketika pengguna membuka suatu URL. Pengaturan route pada aplikasi ini berada di file `app/Config/Routes.php`.

```php
$routes->get('/', 'Home::index');
$routes->get('products', 'Products::index');
$routes->get('products/category/(:segment)', 'Products::category/$1');
$routes->get('products/(:num)', 'Products::detail/$1');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
```

Sebagai contoh, ketika pengguna membuka `/products/1`, routing akan mengarahkan request ke method `detail()` pada controller `Products`. Angka 1 diteruskan sebagai ID produk yang ingin ditampilkan. Untuk kategori produk, parameter `(:segment)` digunakan untuk menerima nama kategori dari URL.

### 2. Controller

Pada aplikasi ini terdapat dua controller, yaitu `Home.php` dan `Products.php`. Controller `Home` digunakan untuk menangani halaman beranda, tentang toko, dan kontak. Controller `Products` menangani katalog, filter kategori, dan detail produk.

Berikut potongan kode pada method `detail()` di controller `Products`.

```php
public function detail(int $id) {
    $product = (new ProductModel())->find($id);
    if (!$product) throw PageNotFoundException::forPageNotFound();
    return view('shop', [
        'title' => $product['name'],
        'page' => 'detail',
        'product' => $product
    ]);
}
```

Controller mengambil data produk berdasarkan ID dari model, kemudian mengirimkan data tersebut ke view. Apabila ID tidak ditemukan, aplikasi akan menampilkan halaman 404.

### 3. Model

Pada tahap awal tugas 10, data produk dirancang dalam array. Pada repository gabungan ini, model sudah menggunakan MySQL sebagai kelanjutan tugas 11. Fokus laporan ini tetap pada alur routing, controller, dan view.

Terdapat tiga method yang digunakan pada model, yaitu `all()` untuk mengambil seluruh produk, `byCategory()` untuk mengambil produk berdasarkan kategori, dan `find()` untuk mencari produk berdasarkan ID.

Dengan menyimpan data di model, daftar produk yang sama dapat digunakan pada halaman beranda, katalog, maupun halaman detail tanpa harus menuliskan ulang datanya di setiap halaman.

### 4. View

Tampilan aplikasi berada pada file `app/Views/shop.php`, sedangkan pengaturan CSS berada di `public/assets/shop.css`. Saya menggunakan satu file view untuk beberapa halaman dengan membedakan isi halaman melalui variabel `$page` yang dikirim dari controller.

Tampilan dibuat dengan kombinasi warna hijau dan krem. Pada halaman katalog, data produk ditampilkan dalam bentuk kartu yang berisi ikon, nama, kategori, harga, dan tautan menuju halaman detail. Layout juga menyesuaikan ukuran layar.

## Tampilan aplikasi

### Halaman beranda

Halaman beranda merupakan landing page ShopEase. Di bagian atas terdapat navigasi, judul utama, deskripsi singkat mengenai toko, dan tombol untuk membuka katalog. Di bawahnya terdapat tiga produk pilihan yang diambil dari model.

![Beranda ShopEase dengan tiga produk pilihan](docs/pengujian/beranda.png)

### Halaman katalog

Pada halaman katalog, seluruh produk ditampilkan dan dapat difilter berdasarkan kategori keyboard, mouse, audio, atau aksesori meja. Ketika salah satu kategori dipilih, controller akan mengambil data yang sesuai dari model.

| Katalog lengkap | Dua produk kategori keyboard |
| --- | --- |
| ![Katalog lengkap](docs/pengujian/katalog.png) | ![Dua produk kategori keyboard](docs/pengujian/keyboard.png) |

### Halaman detail produk

Halaman detail menampilkan informasi lebih lengkap mengenai produk yang dipilih, seperti nama, harga, dan deskripsi. Terdapat juga tombol informasi pemesanan yang mengarah ke halaman kontak.

![Orbit 65 Mechanical Keyboard dengan stok 12 unit](docs/pengujian/detail.png)

### Halaman tentang dan kontak

Halaman tentang berisi penjelasan singkat mengenai ShopEase. Halaman kontak berisi informasi kontak dan jam layanan simulasi. Aplikasi ini belum menyediakan transaksi atau pemesanan secara langsung karena fokus tugas masih pada MVC dan routing.

| Tentang ShopEase | Kontak toko |
| --- | --- |
| ![Tentang ShopEase](docs/pengujian/tentang.png) | ![Kontak toko](docs/pengujian/kontak.png) |

## Cara menjalankan program

Pastikan PHP dan Composer sudah terinstal serta dapat dijalankan melalui terminal. Jika menggunakan PHP dari XAMPP, pastikan folder `C:\xampp\php` sudah ditambahkan ke PATH dan ekstensi yang dibutuhkan CodeIgniter, termasuk `intl` dan `mbstring`, sudah aktif.

Buka folder ShopEase menggunakan VS Code, kemudian jalankan perintah berikut pada terminal PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
cd runtime
php spark serve
```

Script `setup.ps1` akan menginstal CodeIgniter 4 melalui Composer dan menyalin source code aplikasi ke folder `runtime`. Setelah server berjalan, buka `http://localhost:8080` melalui browser. Pada versi gabungan, MySQL harus aktif dan database harus diimpor terlebih dahulu. Lihat [panduan instalasi](README.md).

## Pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Versi yang dijalankan adalah aplikasi gabungan tugas 10–12 dengan data awal dari MySQL.

| URL yang diuji | Hasil yang diamati |
| --- | --- |
| `/` | Landing page dan tiga produk pilihan ditampilkan. |
| `/products` | Seluruh enam produk ditampilkan. |
| `/products/category/keyboard` | Dua produk keyboard ditampilkan. |
| `/products/1` | Detail Orbit 65 Mechanical Keyboard ditampilkan. |
| `/products/999` | Halaman 404 ditampilkan. |
| `/about` | Informasi tentang toko ditampilkan. |
| `/contact` | Informasi kontak simulasi ditampilkan. |

Semua tujuh URL memberikan respons sesuai skenario. Enam halaman memberikan HTTP 200 dan ID yang tidak terdaftar memberikan HTTP 404.

![Respons 404 saat membuka produk 999](docs/pengujian/tidak-ditemukan.png)

## Kesimpulan

Dari tugas ini, penerapan MVC dapat dilihat dari pembagian kode pada aplikasi ShopEase. Routing menentukan controller yang dipanggil, controller mengambil data dari model, dan view menampilkan data tersebut kepada pengguna. Contohnya pada fitur filter kategori, saya cukup menggunakan parameter URL dan method pada model tanpa perlu membuat halaman view baru untuk setiap kategori.

## Referensi

- Fajar Baskoro. [MVC dan Routing CI](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html).
- [CodeIgniter 4 User Guide](https://codeigniter.com/user_guide/).
