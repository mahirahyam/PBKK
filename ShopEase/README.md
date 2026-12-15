# ShopEase — PBKK 10–12

Website latihan toko perlengkapan gaming dengan CodeIgniter 4 dan MySQL. Ketiga tugas menggunakan source code yang sama; laporan dibedakan berdasarkan materi.

- [Tugas 10 — MVC dan routing](README-10.md)
- [Tugas 11 — Model dan database](README-11.md)
- [Tugas 12 — CRUD](README-12.md)

## Menjalankan program

1. Aktifkan Apache dan MySQL di XAMPP. Import `database.sql` melalui phpMyAdmin. Database `shopease11` akan dibuat jika belum ada. Import ulang menambahkan data contoh yang belum ada berdasarkan ID; data yang sudah ada tidak ditimpa.
2. Pastikan PHP CLI, Composer dan ekstensi mysqli tersedia. Dari folder ShopEase, jalankan `powershell -ExecutionPolicy Bypass -File setup.ps1`.
3. Periksa `runtime/.env`. Jika memakai runtime lama, salin pengaturan dari `env.example` secara manual, sesuaikan password dan port MySQL. Jangan menimpa kredensial sendiri tanpa memeriksanya.
4. Jalankan `cd runtime` lalu `php spark serve` dan buka http://localhost:8080.

Panel lokal: `/manage/products` dan `/manage/employees`. Panel belum dilindungi login; gunakan hanya untuk praktikum lokal. Framework diunduh saat setup, bukan disertakan dalam ZIP.

Jika muncul Whoops, pastikan `CI_ENVIRONMENT = development` aktif pada `runtime/.env` dan lihat log di `runtime/writable/logs`.

## Hasil pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah.

| Laporan | Hasil |
| --- | --- |
| [Tugas 10](README-10.md#pengujian) | Enam URL valid terbuka dan ID produk 999 menghasilkan HTTP 404. |
| [Tugas 11](README-11.md#hasil-pengujian-model) | Katalog menampilkan enam produk. Filter keyboard dan stok produk ID 1 sesuai database. |
| [Tugas 12](README-12.md#pengujian-dan-dokumentasi) | Tambah, ubah, dan hapus produk serta karyawan berhasil. Harga negatif dan email tidak valid ditolak. |

| Beranda toko | Panel pengelolaan produk |
| --- | --- |
| ![Beranda toko](docs/pengujian/beranda.png) | ![Panel pengelolaan produk](docs/pengujian/produk.png) |
