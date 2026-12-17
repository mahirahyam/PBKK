# SPLITBILL – Smart Expense Sharing

[**Buka SPLITBILL di Vercel**](https://splitbill-mahirah.vercel.app/) ? Daftar akun baru untuk mulai menggunakan aplikasi. Akun demo lokal tidak tersedia di situs publik.

> Final Project Pemrograman Berbasis Kerangka Kerja (PBKK)

**Nama:** Mahirah Yasmin Aulia Mawahib

**NRP:** 5025241095

**Kelas:** PBKK C

## Deskripsi proyek

SPLITBILL merupakan aplikasi berbasis web yang dirancang untuk membantu mahasiswa dalam mengelola dan membagi pengeluaran bersama, seperti biaya kebutuhan kos, makanan, belanja, liburan, dan kegiatan kelompok. Pengguna dapat membuat grup, menambahkan anggota, mencatat transaksi pengeluaran, serta menghitung pembagian tagihan secara otomatis.

Aplikasi ini juga menyediakan fitur pemantauan status pembayaran, riwayat transaksi, dashboard statistik pengeluaran, serta pencetakan laporan dalam format PDF. SPLITBILL menggunakan framework CodeIgniter 4, database MySQL, dan Bootstrap 5 dengan dua role pengguna, yaitu Admin dan User.

## Alur penggunaan

1. Daftar menggunakan nama, email, dan kata sandi. Masuk dengan akun yang sudah dibuat.
2. Buat grup untuk satu kegiatan atau gabung menggunakan kode undangan. Pembuat grup menjadi Admin. Satu akun bisa mengikuti beberapa grup dengan peran berbeda.
3. Admin dapat menambahkan anggota dengan email akun terdaftar atau membagikan kode undangan.
4. Buka **Riwayat transaksi** dan isi judul, tanggal, kategori, nominal, pembayar, dan peserta. Periksa bagian setiap orang sebelum menyimpan.
5. Buka **Tagihan** untuk melihat utang dan piutang. Setelah membayar langsung kepada pembayar awal, pilih **Saya sudah bayar**. Penerima uang memverifikasi atau menolak pengajuan.
6. Buka **Dashboard** untuk melihat total pengeluaran grup, utang dan piutang pribadi, transaksi terbaru, serta grafik per kategori.
7. Gunakan **Laporan** untuk mencari judul dan memfilter periode, kategori, atau pembayar. Pilih **Unduh PDF** untuk menyimpan atau mencetak laporan sesuai filter.

## Hak akses per grup

| Fitur | Admin | User |
|---|---|---|
| Dashboard, riwayat, dan tambah transaksi | Ya | Ya |
| Lihat dan cari kategori | Ya | Ya |
| Tambah, edit, dan hapus kategori | Ya | Tidak |
| Ubah nama grup, kelola kode, dan tambah atau keluarkan anggota | Ya | Tidak |
| Edit atau hapus transaksi sebelum ada konfirmasi | Semua transaksi grup | Transaksi yang dibuat sendiri |
| Ajukan konfirmasi pembayaran | Tagihan sendiri | Tagihan sendiri |
| Pantau pembayaran di halaman Tagihan | Semua tagihan grup | Utang dan piutang sendiri |
| Verifikasi atau tolak pembayaran | Hanya sebagai penerima | Hanya sebagai penerima |
| Laporan PDF | Rekap grup | Bagian pribadi |

Anggota yang masih memiliki utang atau piutang tidak bisa keluar atau dikeluarkan. Pengguna yang sudah keluar tetap tercantum di transaksi lama. Admin perlu mengalihkan perannya sebelum keluar. Grup tanpa tagihan terbuka dapat diarsipkan dan diaktifkan kembali.

## Pembagian dan pelunasan

- **Bagi rata** membagikan sisa rupiah menurut ID keanggotaan.
- **Nominal** menerima bagian setiap peserta dengan jumlah yang sama dengan total transaksi.
- **Persentase** menggunakan bilangan bulat dengan total 100%. Hasil dibulatkan ke bawah, lalu sisa rupiah dibagikan menurut ID anggota. Setiap orang mendapat minimal Rp1.
- **Pesanan** mencatat satu daftar pesanan dan subtotal untuk tiap peserta. Gabungkan beberapa menu orang yang sama dalam satu isian.
- **Saldo dengan teman** menggabungkan utang terbuka antara dua orang. Jika Ayu berutang Rp50.000 kepada Dina dan Dina berutang Rp30.000 kepada Ayu, Ayu bisa mengajukan satu pelunasan Rp20.000. Transaksi asal tetap tercatat. Saldo nol juga perlu persetujuan pihak lain. Pengajuan yang menunggu verifikasi tidak diikutkan lagi.
- Pembayaran berlangsung di luar aplikasi. Pilih metode, tanggal, catatan dan bukti opsional. Bukti JPG atau PNG hingga 1,5 MB hanya dapat dibuka pengirim dan penerima di grup aktif. Gambar disimpan di MySQL.
- Pengirim dapat membatalkan pengajuan yang menunggu. Penerima dapat menolak dengan alasan. Tagihan kembali terbuka dan transaksi bisa dikoreksi jika tidak ada bagian lain yang menunggu atau lunas. Verifikasi bersifat final.

## Navigasi dan pengelolaan

Menu **Grup** menampilkan saldo pribadi di setiap grup, jumlah anggota dan transaksi. Admin dapat menyalin kode atau tautan undangan, mengatur ikon dan warna, serta mengalihkan peran. Aplikasi mengingat grup terakhir setelah login.

Menu **Profil** mendukung perubahan nama, email, kata sandi, dan foto dengan konfirmasi kata sandi saat ini. **Aktivitas** menampilkan 50 peristiwa terakhir di grup aktif. Jumlah yang belum dibaca diperbarui saat halaman dibuka.

Dashboard menampilkan saldo bersih, grafik 12 bulan terakhir yang memiliki transaksi dan aktivitas terbaru. Laporan PDF menyertakan grafik kategori dan rekap anggota untuk Admin. Riwayat dibagi menjadi delapan transaksi per halaman.

## Contoh pembagian pengeluaran

Ayu membayar Rp100.000 untuk makan bertiga bersama Dina dan Rani. Sistem membagi dalam satuan rupiah bulat. Sisa pembagian diberikan satu rupiah per orang menurut urutan ID keanggotaan terkecil.

| Anggota | Bagian | Kewajiban |
|---|---:|---|
| Ayu | Rp33.334 | Sudah dibayar sendiri |
| Dina | Rp33.333 | Bayar kepada Ayu |
| Rani | Rp33.333 | Bayar kepada Ayu |
| **Total** | **Rp100.000** | **Piutang Ayu Rp66.666** |

Jika pembayar tidak ikut menikmati pengeluaran, hilangkan centang namanya dari daftar peserta. Seluruh nominal akan dibagi kepada peserta yang dipilih.

## Teknologi dan arsitektur

- CodeIgniter 4 dan PHP 8.2+ untuk autentikasi, validasi, MVC, dan transaksi database.
- MySQL melalui driver MySQLi. XAMPP dapat menggunakan MariaDB.
- Bootstrap 5.3.3, CSS, dan JavaScript untuk antarmuka responsif serta pratinjau pembagian. CSS Bootstrap tersedia lokal.
- Dompdf untuk membuat laporan PDF di server.

`app/Controllers/Home.php` menangani permintaan dan sesi. `app/Models/ExpenseGroup.php` memeriksa keanggotaan serta mengelola transaksi. `app/Libraries/Split.php` menghitung bagian setiap peserta. Tampilan berada di `app/Views`.

### Relasi database

```mermaid
erDiagram
    USERS ||--o{ EXPENSE_GROUPS : creates
    USERS ||--o{ GROUP_MEMBERS : joins
    EXPENSE_GROUPS ||--o{ GROUP_MEMBERS : contains
    EXPENSE_GROUPS ||--o{ EXPENSE_CATEGORIES : defines
    EXPENSE_GROUPS ||--o{ EXPENSES : records
    EXPENSE_CATEGORIES ||--o{ EXPENSES : classifies
    GROUP_MEMBERS ||--o{ EXPENSES : pays
    GROUP_MEMBERS ||--o{ EXPENSES : records
    EXPENSES ||--|{ EXPENSE_SHARES : splits
    GROUP_MEMBERS ||--o{ EXPENSE_SHARES : receives
    PAYMENTS o|--o{ EXPENSE_SHARES : covers
    GROUP_MEMBERS ||--o{ PAYMENTS : sends
    GROUP_MEMBERS ||--o{ PAYMENTS : receives
    EXPENSE_GROUPS ||--o{ ACTIVITY : records
    GROUP_MEMBERS ||--o{ ACTIVITY : performs
```

## Menjalankan di Windows dengan XAMPP

1. Pastikan PHP 8.2+ dengan ekstensi intl, mbstring, dom, dan mysqli serta Composer tersedia melalui terminal.
2. Aktifkan MySQL dari XAMPP Control Panel. Untuk instalasi baru, buat database melalui phpMyAdmin atau klien MySQL.

```sql
CREATE DATABASE IF NOT EXISTS splitbill CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Jalankan `jalankan.cmd` di folder SPLITBILL. Skrip memasang dependensi jika diperlukan, menyalin `env` ke `.env` jika belum ada, menjalankan migrasi, dan menyalakan server lokal. Sesuaikan `.env` jika konfigurasi MySQL berbeda dari `127.0.0.1:3306` dengan akun lokal `root` tanpa kata sandi.
4. Buka [SPLITBILL](http://localhost:8080/). Biarkan terminal berjalan. Tekan Ctrl+C untuk menghentikan server.

### Data contoh untuk instalasi baru

Pada database kosong, jalankan `php spark db:seed Demo` dari terminal kedua. Seeder membuat grup **Liburan ke Malang**, tiga transaksi, dan tiga akun demo lokal.

| Role | Email |
|---|---|
| Admin | ayu@example.test |
| User | dina@example.test |
| User | rani@example.test |

Kata sandi akun dari seeder adalah `SplitbillDemo!26`. Seeder tidak mengubah akun atau kata sandi yang sudah ada. 

## CRUD kategori pengeluaran

Buka **Kategori** untuk mencari kategori dalam grup aktif. Setiap baris menampilkan ikon, warna, jumlah transaksi, dan total pengeluaran. Pilih **Lihat transaksi** untuk membuka riwayat sesuai kategori.

1. Admin mengisi nama, ikon dan warna, kemudian memilih **Tambah kategori**.
2. Pilih **Edit** untuk memperbarui kategori. Perubahan berlaku pada transaksi dan laporan yang merujuk ID kategori tersebut.
3. Pilih **Hapus** lalu konfirmasi untuk menghapus kategori tanpa transaksi. Server menolak penghapusan kategori yang masih digunakan.
4. User dapat membaca daftar dan memilih kategori di formulir transaksi. Pengelolaan kategori hanya tersedia untuk Admin grup aktif.

Nama harus unik dalam satu grup. Grup baru memperoleh lima kategori awal. Migrasi mempertahankan kategori lama dan menambahkan Umum jika grup belum memiliki kategori.

## Hasil pengujian Final Project

Pengujian pada 16 Desember 2026 menggunakan Chromium melalui Playwright dan MariaDB terpisah dari data utama. Gambar menggunakan akun demo grup Liburan ke Malang. Tes HTTP menggunakan akun dan transaksi tersendiri.

| Ketentuan | Skenario dan hasil | Status |
| --- | --- | --- |
| Authentication | Ayu dan Dina berhasil login dan logout. Saat kata sandi salah, aplikasi menolak login. | Lulus |
| CRUD minimal dua modul | Transaksi dan kategori berhasil ditambah, dibaca, diubah, dan dihapus. Rincian pengujian tersedia di bawah. | Lulus |
| Multi Role | Admin dapat mengelola kategori. Server menolak upaya User untuk menambah, mengubah, atau menghapus kategori serta perubahan kategori lintas grup. | Lulus |
| Laporan PDF | Filter Transportasi menghasilkan PDF berisi Tiket kereta dan total Rp225.000. Tes terpisah memeriksa nominal Admin dan User. | Lulus |
| Dashboard | Tiga transaksi Rp100.000, Rp225.000 dan Rp87.000 menghasilkan total Rp412.000. | Lulus |
| Pencarian dan filter | Pencarian kereta dengan kategori Transportasi menampilkan satu transaksi. Pencarian kategori Rekreasi tidak menampilkan Utilitas. | Lulus |
| Responsif | Desktop diuji pada 1366 × 920. Delapan halaman utama pada 390 × 844 tidak melebihi lebar layar. | Lulus |
| Validasi input | Nama kategori duplikat, kategori yang tidak terdaftar, dan jumlah bagian yang berbeda dari total transaksi ditolak. | Lulus |

### Pengujian dua modul CRUD

| Operasi | Transaksi | Kategori |
| --- | --- | --- |
| Create | Menambah transaksi Air sebesar Rp100.001. | Menambah Rekreasi dengan ikon dan warna. |
| Read | Total dua transaksi menjadi Rp200.002. | Rekreasi muncul di daftar dan hasil pencarian. |
| Update | Nominal Air diubah menjadi Rp500. Total menjadi Rp100.501. | Rekreasi berubah menjadi Wisata. |
| Delete | Air dihapus dan total kembali ke Rp100.001. | Wisata dihapus setelah konfirmasi. Penghapusan Utilitas yang terhubung ke transaksi Listrik ditolak. |

### Pengujian navigasi responsif

Pada desktop dengan lebar minimal 992 piksel, latar sidebar membentang hingga akhir halaman. Logo tetap terlihat saat daftar menu digulir. Pada layar yang lebih sempit, navigasi berada di bawah layar.

| Ukuran layar | Hasil pemeriksaan |
| --- | --- |
| 1366 × 920 | Warna sidebar mencapai tepi bawah pada delapan tangkapan layar penuh, termasuk dashboard setinggi 1217 piksel dan riwayat transaksi setinggi 1238 piksel. |
| 1024 × 480 | Setelah halaman dan daftar menu digulir, tautan Profil terlihat sepenuhnya. |
| 390 × 844 | Delapan halaman utama tetap muat tanpa gulir horizontal. |

### Dokumentasi layar

| Kategori baru | Setelah nama diubah |
| --- | --- |
| ![Rekreasi masuk ke daftar](docs/pengujian/tambah.png) | ![Kategori diubah menjadi Wisata](docs/pengujian/ubah.png) |

| Validasi duplikat | Setelah penghapusan |
| --- | --- |
| ![Nama wisata sudah digunakan](docs/pengujian/validasi.png) | ![Daftar kembali berisi lima kategori](docs/pengujian/hapus.png) |

| Autentikasi | Hak akses User |
| --- | --- |
| ![Form login](docs/pengujian/login.png) | ![Daftar kategori Dina tanpa tombol pengelolaan](docs/pengujian/user.png) |

| Pencarian transaksi | Laporan terfilter |
| --- | --- |
| ![Hasil pencarian kereta](docs/pengujian/filter.png) | ![Laporan Transportasi](docs/pengujian/laporan.png) |

[Unduh contoh PDF Transportasi](docs/pengujian/laporan.pdf)

| Dashboard desktop | Dashboard ponsel |
| --- | --- |
| ![Dashboard Ayu](docs/pengujian/dashboard.png) | <img src="docs/pengujian/mobile.png" width="210" alt="Dashboard Dina pada layar 390 piksel"> |

### Menjalankan ulang pengujian


Tes HTTP membuat akun serta transaksi di database terpisah. Buat `splitbill_test` dengan karakter set utf8mb4. Gunakan Node.js 22+ dan jalankan perintah berikut di folder proyek.

```powershell
php tests/local.php migrate
php -d "upload_tmp_dir=$env:TEMP" -S localhost:8096 -t public tests/local.php
```

Di terminal kedua jalankan `node tests/smoke.mjs`. Tes meliputi registrasi, login, undangan, penambahan anggota berdasarkan email, akses antargrup, CRUD transaksi dan kategori, pembagian nominal, konfirmasi dan verifikasi pembayaran, filter, laporan pribadi dan grup, serta isi PDF. Tes juga memeriksa penolakan, pembatalan, akses verifikasi, pelunasan dua arah, pembagian khusus, perpindahan Admin dan aktivitas. Setiap pengujian menambah data di database uji.

## Migrasi instalasi lama

Cadangkan database sebelum menjalankan migrasi Sharing. Migrasi menyalin pembayaran lama dari tabel settlements ke payments. Tabel lama dipertahankan untuk kompatibilitas. Untuk kembali ke versi sebelumnya, pulihkan cadangan database dan kode yang sesuai. Gunakan akun demo hanya untuk pengembangan lokal.

## Deployment Vercel

Runtime PHP komunitas menjalankan `api/index.php`. Gunakan folder SPLITBILL sebagai root proyek. Server memakai sesi MySQL dan penyimpanan sementara untuk cache serta log. Deployment membutuhkan database MySQL online yang mendukung TLS, transaksi dan fungsi GET_LOCK serta RELEASE_LOCK.

1. Siapkan database khusus yang kosong. Jika memakai TiDB Cloud Starter, pilih opsi MySQL-compatible dan paket Free. Gunakan string koneksi MySQL dengan nama database, misalnya test. Pastikan karakter khusus pada username dan kata sandi sudah di-URL-encode.
2. Di folder SPLITBILL buat file lokal `.env.cloud` berisi `DATABASE_URL="mysql://USER:PASSWORD@HOST:4000/test"` dengan kredensial sebenarnya. File ini dikecualikan dari Git dan paket Vercel.
3. Jalankan `npx.cmd --yes vercel@69.2.0 login` menggunakan akun Vercel yang dituju. Untuk deployment pertama di Windows, jalankan `powershell -ExecutionPolicy Bypass -File .\deploy-vercel.ps1`. Skrip menghubungkan proyek, menjalankan migrasi, memasang DATABASE_URL sebagai secret produksi dan meminta deployment. Data lokal serta akun demo tidak disalin.
4. Untuk deployment berikutnya tanpa perubahan skema, jalankan `npx.cmd --yes vercel@69.2.0 deploy --prod --verify` di proyek yang sudah terhubung. Jika memakai domain sendiri, atur SPLITBILL_HOST ke nama domain tanpa awalan https:// sebelum deploy.
5. Setelah deployment, uji registrasi, login, simpan transaksi dan unduh laporan di URL produksi.
