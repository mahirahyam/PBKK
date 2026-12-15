# Tugas 9 PBKK – Pengenalan Framework CodeIgniter

Pada tugas pertemuan 9 Pemrograman Berbasis Kerangka Kerja (PBKK), materi yang dipelajari adalah penggunaan framework CodeIgniter dalam pembuatan aplikasi berbasis web. Latihan dimulai dari instalasi framework, routing, penggunaan Bootstrap, hingga pengelolaan data menggunakan database.

Pada pengerjaan tugas ini, saya menggunakan tema gaming untuk tiga aplikasi yang dibuat, yaitu GameVault, SkillForge, dan PixelGear. Ketiga aplikasi menggunakan CodeIgniter 4, tetapi memiliki fungsi dan kebutuhan data yang berbeda sesuai dengan masing-masing latihan.

## Latihan 1 – GameVault

GameVault merupakan aplikasi sederhana untuk mengelola koleksi game. Data yang disimpan meliputi judul game, genre, platform, status permainan, dan gambar game.

### 1.1 Instalasi dan konfigurasi CodeIgniter

CodeIgniter 4 diinstal menggunakan Composer. Database yang digunakan adalah MySQL dengan bantuan XAMPP. Konfigurasi koneksi database disimpan pada file `.env`.

### 1.2 Router dan Controller

Routing diatur melalui file `app/Config/Routes.php`. Setiap route diarahkan ke method pada controller `Portal.php` sesuai dengan halaman atau proses yang ingin diakses. Contohnya, route `/login` digunakan untuk proses login, sedangkan `/manage/games` digunakan untuk membuka halaman pengelolaan koleksi game.

### 1.3 Bootstrap untuk View

Bootstrap digunakan untuk mengatur tampilan halaman, terutama pada form, tombol, dan layout. Tampilan aplikasi berada pada file `app/Views/portal.php`.

### 1.4 Template SB Admin

Pada halaman admin, saya menggunakan stylesheet SB Admin 2 dengan beberapa penyesuaian pada layout sidebar dan topbar. Sidebar digunakan sebagai navigasi untuk mengakses halaman pengelolaan data game.

### 1.5 Model dan CRUD

Pengelolaan data menggunakan `RecordModel.php` yang terhubung dengan tabel `games` pada database. Admin dapat menambahkan game baru, melihat daftar game, mengubah informasi game, dan menghapus data yang sudah tidak diperlukan.

### 1.6 File upload

Admin dapat mengunggah gambar ketika menambah atau mengubah data game. File gambar disimpan pada folder `public/uploads`, sedangkan nama file disimpan dalam database. Format yang diperbolehkan adalah JPEG, PNG, dan WebP dengan ukuran maksimal 2 MB.

### 1.7 Pengaturan akses user

Aplikasi menyediakan halaman login dan registrasi. Password disimpan dalam bentuk hash, sedangkan session digunakan untuk menyimpan informasi pengguna yang sedang login. Hak akses dibedakan antara admin dan pengguna biasa. Pengelolaan data hanya dapat dilakukan oleh admin.

## Latihan 2A – SkillForge

Pada latihan kedua, saya membuat sistem informasi akademik dengan studi kasus tempat kursus game development. Aplikasi ini diberi nama SkillForge. Konsepnya hampir sama dengan sistem akademik pada umumnya, tetapi data yang dikelola berupa peserta kursus, mentor, kelas, dan nilai.

Terdapat empat jenis data yang dapat dikelola oleh admin:

- Students: nama dan email peserta kursus.
- Mentors: nama mentor dan bidang keahliannya.
- Courses: nama kursus, ID mentor, dan jumlah kredit.
- Enrollments: ID peserta, ID kursus, dan nilai peserta.

Data tersebut disimpan dalam database `skillforge`. Melalui data enrollment, admin dapat mencatat kursus yang diikuti oleh peserta beserta nilainya. Pada versi ini, pengelolaan data masih menggunakan form CRUD dan belum memiliki halaman transkrip nilai tersendiri.

## Latihan 2B – PixelGear

PixelGear merupakan aplikasi toko online yang menjual perlengkapan gaming, seperti keyboard dan mouse. Pada latihan ini, penggunaan CRUD dikembangkan menjadi alur pemesanan barang.

Pengunjung dapat melihat katalog produk. Untuk melakukan pemesanan, pengguna harus login terlebih dahulu. Produk yang dipilih akan dimasukkan ke keranjang belanja, kemudian pengguna dapat melakukan checkout dengan memilih metode pembayaran COD atau transfer.

Setelah checkout, data pesanan disimpan pada tabel `orders` dan `order_items`. Stok produk juga dikurangi sesuai jumlah barang yang dipesan. Admin dapat mengelola data produk serta mengubah status pesanan menjadi Pending, Diproses, atau Selesai.

Metode pembayaran pada aplikasi ini masih berupa simulasi dan belum terhubung dengan layanan pembayaran sebenarnya.

## Cara menjalankan program

Pastikan PHP, Composer, dan XAMPP sudah tersedia. Jalankan Apache dan MySQL melalui XAMPP, lalu import file `database.sql` dari aplikasi yang ingin dijalankan melalui phpMyAdmin.

Buka folder aplikasi melalui terminal VS Code. Sebagai contoh, untuk menjalankan GameVault:

```powershell
cd GameVault
powershell -ExecutionPolicy Bypass -File setup.ps1
cd runtime
php spark serve
```

Aplikasi dapat diakses melalui http://localhost:8080. Langkah yang sama berlaku untuk SkillForge dan PixelGear. Jalankan satu aplikasi terlebih dahulu apabila menggunakan port yang sama.

Akun admin untuk pengujian lokal:

- Email: `admin@example.com`
- Password: `Admin123!`

## Pengujian dan dokumentasi

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Aset tampilan dari CDN dimuat dari salinan lokal saat pengujian.

Pada ketiga aplikasi, akun pelanggan berhasil didaftarkan dan digunakan untuk login. Pelanggan menerima HTTP 403 saat membuka halaman pengelolaan, sedangkan admin dapat mengaksesnya.

### GameVault

Admin menambahkan **Project Player** dengan gambar PNG. Gambar tampil di daftar game dan tetap terlihat setelah status berubah dari `Playing` menjadi `Completed`. Setelah data dihapus, jumlah game kembali dari tiga menjadi dua.

![GameVault setelah pengujian](GameVault/docs/pengujian/ubah.png)

[Urutan pengujian dan gambar lengkap GameVault](GameVault/README.md#pengujian)

### SkillForge

Admin menyimpan Nara Putri sebagai peserta dan Dimas Pratama sebagai mentor. Kelas **Dasar Game Design** memiliki 3 kredit. Nilai peserta berubah dari B menjadi A. Setelah pendaftaran dihapus, tabel `enrollments` kembali kosong.

![SkillForge setelah pengujian](SkillForge/docs/pengujian/nilai.png)

[Urutan pengujian dan gambar lengkap SkillForge](SkillForge/README.md#pengujian)

### PixelGear

Dua Mechanical Keyboard seharga Rp450.000 per unit menghasilkan pesanan COD **Rp900.000**. Stok berkurang dari 10 menjadi 8. Admin mengubah status dari Pending ke Diproses lalu Selesai. Pada checkout kedua, satu Gaming Mouse senilai Rp220.000 dibayar melalui simulasi transfer dan stok turun dari 15 menjadi 14.

![PixelGear setelah pengujian](PixelGear/docs/pengujian/checkout.png)

[Urutan pengujian dan gambar lengkap PixelGear](PixelGear/README.md#pengujian)

## Kesimpulan

Melalui tugas ini, penerapan MVC pada CodeIgniter dapat dilihat dari pembagian file program. Controller menangani request dari pengguna, model digunakan untuk mengakses database, dan view menampilkan halaman aplikasi. Struktur yang sama dapat digunakan untuk beberapa studi kasus dengan menyesuaikan data dan proses yang dibutuhkan oleh masing-masing aplikasi.

## Referensi

- [Materi PBKK – Pengenalan Framework CodeIgniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html)
- [Dokumentasi CodeIgniter 4](https://codeigniter.com/user_guide/)
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2)
