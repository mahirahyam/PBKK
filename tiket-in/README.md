# TIKETIN — Sistem Pemesanan Tiket Online

## Laporan Tugas Pemrograman Berbasis Kerangka Kerja (PBKK)

| Identitas | Keterangan |
| --- | --- |
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP | 5025241095 |
| Kelas | C |
| Kuis Framework Ticketin CodeIgniter 4 |

## 1. Latar Belakang

Pemesanan tiket secara manual sering menyulitkan pelanggan dalam mencari informasi acara, mengetahui ketersediaan tiket, dan melakukan transaksi. Penyelenggara juga perlu mengelola kuota, pembayaran, serta data kehadiran peserta secara teratur. Oleh karena itu, pada tugas ini dikembangkan TIKETIN, sebuah aplikasi berbasis web yang membantu proses pemesanan dan pengelolaan tiket secara digital.

Aplikasi ini dikembangkan menggunakan CodeIgniter 4 dengan mengikuti acuan PRD TIKETIN versi 1.0. Implementasi berfokus pada prototipe fitur utama, mulai dari katalog acara hingga validasi tiket oleh petugas.

## 2. Tujuan

- Menerapkan konsep Model-View-Controller (MVC) pada CodeIgniter 4.
- Mengintegrasikan aplikasi web dengan database relasional MySQL/MariaDB.
- Menerapkan autentikasi dan pembatasan akses berdasarkan role pengguna.
- Mengembangkan alur pemesanan, pembayaran simulasi, penerbitan tiket, dan check-in.
- Membuat antarmuka yang responsif dan mudah digunakan.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
| --- | --- |
| PHP 8.2+ | Bahasa pemrograman backend; gunakan versi yang kompatibel dengan CI4 |
| CodeIgniter 4 | Framework backend dan implementasi MVC |
| MySQL/MariaDB | Penyimpanan data relasional |
| HTML, CSS, JavaScript | Antarmuka dan interaksi pengguna |
| Bootstrap 5 | Komponen UI dan layout responsif |
| qrcodejs | Pembuatan tampilan QR Code |
| html5-qrcode | Pemindaian QR Code melalui kamera |
| XAMPP | Lingkungan PHP dan database lokal |
| Composer | Pengelolaan dependensi PHP |
| Git dan GitHub | Version control dan penyimpanan source code |

## 4. Implementasi Fitur

### 4.1 Landing Page dan Katalog Acara

Halaman utama menampilkan daftar acara dari database. Pengguna dapat mencari acara, memfilter kategori, serta membuka detail acara untuk melihat jadwal, lokasi, harga, dan ketersediaan tiket. Tampilan menggunakan warna biru dan aksen kuning sesuai acuan desain PRD.

### 4.2 Autentikasi dan Hak Akses

Sistem menyediakan registrasi customer, login, dan logout. Password disimpan dalam bentuk hash. Akses terhadap halaman dan aksi dibatasi berdasarkan role pengguna.

| Role | Hak akses pada prototipe |
| --- | --- |
| Super Admin | Mengelola acara, melihat pengguna, mengubah role/status akun, melihat laporan transaksi |
| Event Organizer | Mengelola acara sendiri dan menambahkan kategori tiket |
| Ticket Officer | Memvalidasi tiket pada acara yang ditugaskan |
| Customer | Melihat acara, memesan tiket, melakukan pembayaran simulasi, dan melihat tiket serta riwayat pemesanan |

### 4.3 Pengelolaan Acara dan Tiket

Admin dan organizer dapat menambahkan, mengubah, dan mengarsipkan acara sesuai hak aksesnya. Kategori tiket dapat ditambahkan dengan menentukan harga, kuota, batas pembelian, serta periode penjualan.

### 4.4 Pemesanan dan Reservasi Stok

Customer memilih satu kategori tiket dan jumlah tiket dalam setiap booking. Sistem menghitung total biaya, memeriksa ketersediaan stok, dan membuat nomor booking unik. Stok dikelola menggunakan transaksi database dan penguncian baris MySQL.

Rumus ketersediaan tiket:

```text
Stok tersedia = Kuota - Stok direservasi - Stok terjual
Total pembayaran = (Harga tiket × Jumlah tiket) + Biaya admin
```

Biaya admin pada prototipe adalah Rp5.000. Pemesanan memiliki batas pembayaran 15 menit. Pemeriksaan kedaluwarsa dilakukan saat alur atau halaman terkait diakses; stok booking yang kedaluwarsa dikembalikan.

### 4.5 Pembayaran

Pembayaran menggunakan simulasi lokal. Setelah pembayaran simulasi berhasil, status booking berubah dari `pending` menjadi `paid`, stok berpindah dari reservasi menjadi terjual, dan sistem menerbitkan e-ticket. Belum ada integrasi payment gateway atau transaksi uang sungguhan.

### 4.6 E-Ticket dan Validasi QR Code

Setiap tiket memiliki kode dan token acak unik. QR Code ditampilkan pada halaman tiket customer. Tiket dapat dicetak atau disimpan sebagai PDF melalui fitur cetak browser. Petugas dapat memindai QR Code menggunakan kamera atau memasukkan token secara manual. Sistem memeriksa status tiket dan dirancang untuk menolak penggunaan tiket yang sama lebih dari sekali.

### 4.7 Dashboard dan Laporan

Halaman pengelola menampilkan informasi acara, pemesanan, dan transaksi sesuai hak akses. Laporan transaksi dapat ditampilkan dan dicetak melalui browser.

## 5. Perancangan Sistem

### 5.1 Arsitektur MVC

- **Model:** mengelola akses data acara dan database.
- **View:** menampilkan halaman katalog, autentikasi, dashboard, pemesanan, dan tiket.
- **Controller:** menangani request, validasi input, pemeriksaan hak akses, dan respons.
- **Service:** menangani logika bisnis booking, pembayaran simulasi, dan check-in.

```mermaid
flowchart LR
    A[Pengguna / Browser] --> B[Routes dan Filters]
    B --> C[Controller]
    C --> D[Model / Service]
    D --> E[(MySQL / MariaDB)]
    E --> D
    D --> C
    C --> F[View]
    F --> A
```

### 5.2 Alur Pemesanan Tiket

```mermaid
flowchart TD
    A[Customer login] --> B[Pilih acara dan kategori tiket]
    B --> C[Masukkan jumlah tiket]
    C --> D{Stok tersedia?}
    D -- Tidak --> B
    D -- Ya --> E[Booking pending dan reservasi stok]
    E --> F{Pembayaran simulasi berhasil sebelum kedaluwarsa?}
    F -- Ya --> G[Booking paid]
    G --> H[Terbitkan e-ticket dan QR Code]
    H --> I[Petugas validasi tiket]
    I --> J{Tiket valid dan belum digunakan?}
    J -- Ya --> K[Check-in dan status used]
    J -- Tidak --> L[Tiket ditolak]
    F -- Kedaluwarsa --> M[Booking expired dan stok dikembalikan]
```

### 5.3 Database

Database `tiketin` terdiri dari 13 tabel utama.

| Tabel | Fungsi |
| --- | --- |
| `roles` | Jenis hak akses |
| `users` | Data akun pengguna |
| `event_categories` | Kategori acara |
| `events` | Informasi acara |
| `ticket_categories` | Jenis tiket, harga, dan kuota |
| `bookings` | Data pemesanan |
| `booking_items` | Detail tiket yang dipesan |
| `payments` | Data pembayaran |
| `e_tickets` | Tiket elektronik |
| `check_ins` | Catatan validasi tiket |
| `payment_logs` | Struktur penyimpanan log pembayaran |
| `activity_logs` | Struktur penyimpanan log aktivitas |
| `event_officers` | Relasi petugas dan acara |

Tabel log tersedia pada skema, tetapi pencatatan audit dan callback belum diimplementasikan secara lengkap. Database demo berisi empat akun pengguna, enam kategori acara, sepuluh acara, dan dua puluh kategori tiket.

## 6. Struktur Project

```text
tiket-in/
├── app/
│   ├── Config/
│   ├── Controllers/
│   │   └── Tiketin.php
│   ├── Models/
│   │   └── EventModel.php
│   ├── Services/
│   │   └── BookingService.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   └── Views/
│       └── portal.php
├── public/
├── writable/
├── tests/
├── .env.example
├── composer.json
├── spark
├── tiketin.sql
└── README.md
```

Simpan file SQL yang disediakan bersama project di root repository dengan nama `tiketin.sql`.

## 7. Cara Menjalankan Aplikasi

### 7.1 Persiapan

Pastikan XAMPP, Composer, dan PHP yang kompatibel sudah terinstal. Pada Windows, PHP dapat menggunakan instalasi XAMPP dengan menambahkan `C:\xampp\php` ke PATH. Periksa versi dan extension PHP:

```powershell
php -v
php -m
composer --version
```

Gunakan PHP 8.2 atau versi stabil yang kompatibel dengan dependensi project. Pastikan extension seperti `intl`, `mbstring`, `mysqli`, `curl`, `openssl`, dan `fileinfo` aktif.

### 7.2 Instalasi Dependensi

Buka folder project yang berisi `composer.json` dan `spark` di VS Code, lalu jalankan:

```powershell
composer install
```

### 7.3 Import Database

1. Buka XAMPP Control Panel dan nyalakan MySQL serta Apache.
2. Buka http://localhost/phpmyadmin.
3. Pada menu Import, pilih file `tiketin.sql` lalu jalankan import.
4. Pastikan database `tiketin` dan seluruh tabel berhasil dibuat.

Import dilakukan pada database baru atau kosong. Jika menggunakan file SQL, tidak perlu menjalankan migration dan seeder lagi. Sebagai alternatif, untuk database kosong yang dibuat manual tanpa import SQL, gunakan `php spark migrate` dan `php spark db:seed DemoSeeder`.

### 7.4 Konfigurasi Environment

Jika belum ada `.env`, salin template konfigurasi:

```powershell
Copy-Item .env.example .env
```

Sesuaikan isi `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''

database.default.hostname = 127.0.0.1
database.default.database = tiketin
database.default.username = root
database.default.password = ''
database.default.DBDriver = MySQLi
database.default.port = 3306

tiketin.demoPayment = true
```

Konfigurasi database di atas menggunakan pengaturan lokal bawaan XAMPP. Sesuaikan apabila username, password, atau port berbeda.

### 7.5 Menjalankan Server

```powershell
php spark serve
```

Akses aplikasi melalui http://localhost:8080. MySQL harus tetap berjalan. Apache hanya diperlukan apabila menggunakan phpMyAdmin, bukan untuk server `spark`.

## 8. Akun Demonstrasi

| Role | Email |
| --- | --- |
| Super Admin | `admin@tiketin.test` |
| Event Organizer | `organizer@tiketin.test` |
| Ticket Officer | `officer@tiketin.test` |
| Customer | `customer@tiketin.test` |

Password seluruh akun demo: `Demo12345!`

Akun dan password tersebut hanya digunakan untuk pengujian lokal.

## 9. Hasil pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Bootstrap dan pustaka QR dimuat dari salinan lokal. Pembayaran memakai mode simulasi.

| Skenario | Hasil yang diamati |
| --- | --- |
| Pencarian acara | Pencarian Tech Future Summit menampilkan acara di Surabaya. |
| Pemesanan | Customer memesan satu tiket Regular. Harga Rp50.000 ditambah biaya admin Rp5.000 menghasilkan total Rp55.000 dengan status `pending`. |
| Pembayaran | Status berubah menjadi `paid` dan satu e-ticket dengan kode QR diterbitkan. Kuota terjual bertambah menjadi 1 dan reservasi kembali ke 0. |
| Check-in pertama | Petugas memasukkan token secara manual. Status tiket berubah dari `valid` menjadi `used`. |
| Check-in kedua | Token yang sama ditolak. Tabel `check_ins` tetap berisi satu baris. |
| Hak akses | Customer menerima HTTP 404 saat membuka `/admin/reports` dan `/checkin`. Organizer dapat membuka pengelolaan acara dan admin dapat melihat laporan. |

Pengujian mencakup pembuatan QR dan validasi token. Pemindaian langsung menggunakan kamera belum diuji. Kode pada gambar berasal dari tiket uji yang sudah digunakan.

### 9.1 Katalog dan detail acara

| Katalog acara | Hasil pencarian Tech Future Summit |
| --- | --- |
| ![Katalog acara](docs/pengujian/katalog.png) | ![Hasil pencarian Tech Future Summit](docs/pengujian/pencarian.png) |

![Tiket dan kuota Tech Future Summit](docs/pengujian/detail.png)

### 9.2 Pemesanan dan pembayaran

| Menunggu pembayaran | Pembayaran simulasi berhasil |
| --- | --- |
| ![Menunggu pembayaran](docs/pengujian/pemesanan.png) | ![Pembayaran simulasi berhasil](docs/pengujian/pembayaran.png) |

![E-ticket Regular sebelum check-in](docs/pengujian/tiket.png)

### 9.3 Validasi oleh petugas

| Check-in pertama berhasil | Penggunaan ulang token ditolak |
| --- | --- |
| ![Check-in pertama berhasil](docs/pengujian/checkin.png) | ![Penggunaan ulang token ditolak](docs/pengujian/duplikat.png) |

### 9.4 Organizer dan admin

| Pengelolaan acara | Laporan pembayaran Rp55.000 |
| --- | --- |
| ![Pengelolaan acara](docs/pengujian/organizer.png) | ![Laporan pembayaran Rp55.000](docs/pengujian/laporan.png) |

## 10. Dokumentasi sebelumnya

![Dokumentasi awal TIKETIN](photo_2026-12-09_21-17-11.jpg)
