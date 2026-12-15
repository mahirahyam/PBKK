# Tugas 11 PBKK – Model pada CodeIgniter 4

Pada pertemuan ini saya melanjutkan aplikasi ShopEase yang dibuat pada tugas 10. ShopEase merupakan contoh toko online yang menjual perlengkapan gaming dan aksesori meja komputer. Tampilan dan routing dari tugas sebelumnya tetap digunakan, tetapi cara pengambilan data produknya diubah.

Sebelumnya data produk ditulis dalam bentuk array pada `ProductModel.php`. Pada tugas ini saya menggunakan database MySQL agar data bisa disimpan dan diubah tanpa harus mengedit kode program. Fokus pengerjaan kali ini adalah penggunaan Model pada CodeIgniter 4 untuk mengambil data tersebut.

## Pembuatan database

Database yang digunakan bernama `shopease11`. Tabel yang dibahas pada tugas 11 adalah `products`. Pada versi gabungan, tabel `employees` ditambahkan untuk tugas 12.

| Kolom | Tipe data | Keterangan |
| --- | --- | --- |
| id | INT | Primary key, auto increment |
| name | VARCHAR(150) | Nama produk |
| category | VARCHAR(40) | Kategori produk |
| price | INT | Harga dalam rupiah |
| icon | VARCHAR(20) | Ikon produk |
| description | TEXT | Deskripsi produk |
| stock | INT | Jumlah stok |

Saya menggunakan enam contoh produk dari tugas sebelumnya dan menambahkan kolom stok. Struktur tabel dan data awal sudah disediakan pada file `database.sql`.

## Konfigurasi koneksi database

Konfigurasi database pada CodeIgniter dilakukan melalui file `.env` di folder `runtime`. Untuk MySQL bawaan XAMPP, konfigurasi awalnya sebagai berikut:

```ini
database.default.hostname = localhost
database.default.database = shopease11
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Password kosong digunakan untuk konfigurasi lokal XAMPP standar. Jika pengaturan MySQL berbeda, username, password, atau port perlu disesuaikan.

## Implementasi Model

Pada `app/Models/ProductModel.php`, class `ProductModel` sekarang merupakan turunan dari `CodeIgniter\Model`. Dengan begitu, fungsi bawaan seperti `findAll()`, `find()` dan `where()` bisa digunakan untuk mengakses data.

```php
class ProductModel extends Model {
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name','category','price','icon','description','stock'];

    public function all(): array {
        return $this->orderBy('id','ASC')->findAll();
    }

    public function byCategory(string $category): array {
        return $this->where('category',$category)
                    ->orderBy('id','ASC')->findAll();
    }
}
```

Properti `$table` menentukan tabel yang digunakan oleh Model. `$primaryKey` menunjukkan kolom identitas produk, sedangkan `$allowedFields` membatasi kolom yang dapat ditulis melalui operasi Model. Fungsi `all()` mengambil semua produk dan `byCategory()` mengambil produk berdasarkan kategori yang dipilih.

## Controller dan routing

Controller `Home` mengambil tiga produk pertama untuk ditampilkan pada landing page. Controller `Products` menggunakan Model untuk menampilkan seluruh katalog, melakukan filter kategori, dan mengambil detail produk berdasarkan ID.

Contoh pengambilan detail produk:

```php
$product = (new ProductModel())->find($id);
if (!$product) throw PageNotFoundException::forPageNotFound();
return view('shop', [
    'title' => $product['name'],
    'page' => 'detail',
    'product' => $product
]);
```

Apabila ID produk tidak ditemukan, aplikasi memberikan halaman 404. Routing masih menggunakan struktur yang sama dengan tugas 10.

| URL | Fungsi |
| --- | --- |
| `/` | Landing page dan tiga produk pilihan |
| `/products` | Menampilkan semua produk |
| `/products/category/keyboard` | Menampilkan produk kategori keyboard |
| `/products/1` | Detail produk berdasarkan ID |
| `/about` | Informasi toko |
| `/contact` | Kontak demo |

## View dan tampilan aplikasi

File `app/Views/shop.php` menerima data dari Controller. Karena struktur hasil query Model berupa array asosiatif, sebagian besar kode View sebelumnya masih bisa digunakan. Informasi stok ditambahkan pada kartu dan halaman detail produk.

### Landing page

Menampilkan informasi toko dan tiga produk awal dari database.

![Beranda ShopEase dengan tiga produk pilihan](docs/pengujian/beranda.png)

### Katalog produk

Menampilkan enam produk awal. Filter kategori menggunakan kondisi query pada Model, sehingga hanya produk dari kategori yang dipilih yang dikirim ke View.

| Katalog lengkap | Dua produk kategori keyboard |
| --- | --- |
| ![Katalog lengkap](docs/pengujian/katalog.png) | ![Dua produk kategori keyboard](docs/pengujian/keyboard.png) |

### Detail produk

Menampilkan nama, kategori, harga, deskripsi, dan stok berdasarkan ID produk pada URL.

![Orbit 65 Mechanical Keyboard dengan stok 12 unit](docs/pengujian/detail.png)

## Cara menjalankan program

Prasyarat: PHP yang kompatibel dengan CodeIgniter 4, Composer, ekstensi MySQLi, intl dan mbstring, serta MySQL/MariaDB dari XAMPP.

1. Aktifkan Apache dan MySQL di XAMPP.
2. Buka `http://localhost/phpmyadmin`, pilih Import, lalu masukkan file `database.sql`.
3. Buka folder ShopEase di VS Code dan jalankan perintah berikut pada PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
cd runtime
php spark serve
```

4. Akses `http://localhost:8080`. Jika koneksi gagal, periksa `runtime/.env` dan pastikan nama database serta port sudah benar. Apabila runtime sudah ada, script setup tidak menimpa `.env` lama; sesuaikan konfigurasi secara manual menggunakan `env.example`.

## Hasil pengujian model

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Beranda menampilkan tiga produk dan katalog menampilkan enam produk. Hasil filter keyboard berjumlah dua, sesuai jumlah baris kategori keyboard di tabel `products`. Pada halaman detail ID 1, nama Orbit 65 Mechanical Keyboard dan stok 12 unit juga sesuai dengan database.

## Kesimpulan

Perubahan utama pada tugas ini ada pada bagian pengelolaan data. Jika sebelumnya penambahan produk harus dilakukan dengan mengedit array di dalam kode, sekarang data bisa dikelola melalui database. Controller cukup memanggil fungsi pada Model dan meneruskan hasilnya ke View. Pada tahap tugas 11, aplikasi belum memiliki halaman untuk menambah, mengedit, atau menghapus produk karena pengerjaan difokuskan pada pengambilan data dari database.
