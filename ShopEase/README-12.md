# Tugas 12 PBKK – CRUD dalam CodeIgniter

## Pendahuluan

Pada tugas 12 saya melanjutkan website ShopEase dari dua pertemuan sebelumnya. Pada tugas 11, produk sudah diambil dari MySQL, tetapi perubahan data masih dilakukan melalui phpMyAdmin. Kali ini saya menambahkan halaman pengelolaan data supaya produk bisa ditambah, diedit, dan dihapus dari website. Saya juga membuat pengelolaan data karyawan sesuai latihan pada blog dosen.

## Implementasi database dan model

Database yang digunakan tetap `shopease11`. Tabel `products` dipakai untuk katalog, sedangkan tabel `employees` berisi ID, nama, email, dan jabatan karyawan. Kedua tabel tersedia di `database.sql`.

Untuk data karyawan, saya membuat model berikut pada `app/Models/EmployeeModel.php`.

```php
class EmployeeModel extends Model {
    protected $table = 'employees';
    protected $returnType = 'array';
    protected $allowedFields = ['name','email','position'];
}
```

`allowedFields` menentukan kolom yang dapat diisi melalui operasi model. Untuk produk, saya tetap memakai `ProductModel` dari tugas 11.

## Routing dan controller

Saya menggunakan controller `Manage` untuk mengelola kedua jenis data karena alur form dan operasinya hampir sama. Pada `Routes.php`, route GET dipakai untuk membuka daftar dan form, sementara POST digunakan untuk menyimpan atau menghapus data. Contohnya `/manage/products/1/edit` membuka form produk dengan ID 1.

## Penerapan CRUD

### Create

Tombol Tambah data membuka form kosong. Controller memeriksa input sebelum memanggil `$model->insert($data)`. Harga dan stok harus berupa bilangan bulat nonnegatif, sedangkan email karyawan harus memiliki format yang sesuai.

### Read

Data ditampilkan pada tabel pengelolaan menggunakan `findAll()`. Model produk juga digunakan oleh katalog, sehingga produk yang baru ditambahkan dapat dilihat pada halaman toko.

### Update

Saat tombol Edit dipilih, controller mengambil data lama dengan `find($id)`. Form kemudian diisi dengan data tersebut. Setelah validasi, perubahan disimpan melalui `$model->update($id, $data)`.

### Delete

Penghapusan dilakukan melalui form POST setelah pengguna menyetujui konfirmasi. Controller memeriksa keberadaan ID sebelum memanggil `$model->delete($id)`. Form perubahan data menggunakan token CSRF.

## Pengujian dan dokumentasi

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah.

| Skenario | Hasil pengujian |
| --- | --- |
| Produk | Nova 75 ditambahkan dengan harga Rp675.000 dan stok 14. Setelah diedit, nama Nova 75 Pro tersimpan di database. Penghapusan mengembalikan jumlah produk menjadi enam. |
| Karyawan | Rani Putri ditambahkan sebagai Staf Gudang. Nama berhasil diubah menjadi Rani Puspita, lalu data dihapus. Jumlah karyawan kembali menjadi dua. |
| Validasi | Server menolak harga negatif dan email tanpa format yang benar. Jumlah baris tidak berubah pada kedua percobaan. |

### Pengelolaan produk

| Form tambah produk | Perubahan nama produk |
| --- | --- |
| ![Form tambah produk](docs/pengujian/tambah-produk.png) | ![Perubahan nama produk](docs/pengujian/edit-produk.png) |

![Nova 75 Pro pada daftar produk sebelum dihapus](docs/pengujian/produk.png)

### Pengelolaan karyawan

| Form tambah karyawan | Perubahan nama karyawan |
| --- | --- |
| ![Form tambah karyawan](docs/pengujian/tambah-karyawan.png) | ![Perubahan nama karyawan](docs/pengujian/edit-karyawan.png) |

![Rani Puspita pada daftar karyawan sebelum dihapus](docs/pengujian/karyawan.png)

### Validasi harga

Validasi bawaan browser dinonaktifkan pada percobaan ini agar nilai negatif sampai ke server. Aplikasi mengembalikan formulir dengan pesan kesalahan.

![Pesan validasi saat harga diisi minus satu](docs/pengujian/validasi.png)

## Kesimpulan

Dengan penambahan CRUD, data pada ShopEase dapat dikelola melalui form tanpa perlu mengubah isi database secara manual. Model yang dipakai untuk menyimpan perubahan produk juga digunakan pada katalog, sehingga kedua halaman membaca sumber data yang sama.
