# GameVault

Aplikasi latihan PBKK pertemuan 9 menggunakan CodeIgniter 4, MVC, Bootstrap dan MySQL.

## Instalasi
1. Aktifkan MySQL di XAMPP. Pastikan PHP dan Composer tersedia pada PATH.
2. Import `database.sql` melalui phpMyAdmin (sekali saja).
3. Jalankan `powershell -ExecutionPolicy Bypass -File setup.ps1` dari folder ini.
4. `cd runtime` lalu `php spark serve`. Buka http://localhost:8080.
5. Login admin: `admin@example.com` / `Admin123!` (khusus lokal).

## Pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Aset tampilan dari CDN dimuat dari salinan lokal saat pengujian.

Registrasi dan login akun pelanggan berhasil. Saat pelanggan membuka `/manage/games`, server mengembalikan HTTP 403. Admin berhasil membuka halaman yang sama.

Admin menambahkan **Project Player** dengan gambar PNG. Gambar tampil di daftar game dan tetap terlihat setelah status berubah dari `Playing` menjadi `Completed`. Setelah data dihapus, jumlah game kembali dari tiga menjadi dua.

| Dashboard admin | Dua game tersisa setelah penghapusan |
| --- | --- |
| ![Dashboard admin](docs/pengujian/dashboard.png) | ![Dua game tersisa setelah penghapusan](docs/pengujian/hapus.png) |

| Game baru dan gambar unggahan | Status berubah menjadi Completed |
| --- | --- |
| ![Game baru dan gambar unggahan](docs/pengujian/tambah.png) | ![Status berubah menjadi Completed](docs/pengujian/ubah.png) |

## Entitas
- games: title, genre, platform, status
