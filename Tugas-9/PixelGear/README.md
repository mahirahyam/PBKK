# PixelGear

Aplikasi latihan PBKK pertemuan 9 menggunakan CodeIgniter 4, MVC, Bootstrap dan MySQL.

## Instalasi
1. Aktifkan MySQL di XAMPP. Pastikan PHP dan Composer tersedia pada PATH.
2. Import `database.sql` melalui phpMyAdmin (sekali saja).
3. Jalankan `powershell -ExecutionPolicy Bypass -File setup.ps1` dari folder ini.
4. `cd runtime` lalu `php spark serve`. Buka http://localhost:8080.
5. Login admin: `admin@example.com` / `Admin123!` (khusus lokal).

## Pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Aset tampilan dari CDN dimuat dari salinan lokal saat pengujian.

Registrasi dan login akun pelanggan berhasil. Saat pelanggan membuka `/manage/products`, server mengembalikan HTTP 403. Admin berhasil membuka halaman yang sama.

Dua Mechanical Keyboard seharga Rp450.000 per unit menghasilkan pesanan COD **Rp900.000**. Stok berkurang dari 10 menjadi 8. Admin mengubah status dari Pending ke Diproses lalu Selesai. Pada checkout kedua, satu Gaming Mouse senilai Rp220.000 dibayar melalui simulasi transfer dan stok turun dari 15 menjadi 14.

| Dua keyboard di keranjang | Pesanan COD dan stok setelah checkout |
| --- | --- |
| ![Dua keyboard di keranjang](docs/pengujian/keranjang.png) | ![Pesanan COD dan stok setelah checkout](docs/pengujian/checkout.png) |

| Admin memproses pesanan | Pesanan selesai |
| --- | --- |
| ![Admin memproses pesanan](docs/pengujian/diproses.png) | ![Pesanan selesai](docs/pengujian/selesai.png) |

![Pesanan kedua dengan metode Transfer](docs/pengujian/transfer.png)

## Entitas
- products: name, price, stock, description
