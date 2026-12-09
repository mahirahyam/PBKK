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

## Dokumentasi tampilan

Halaman yang perlu didokumentasikan adalah daftar produk (`/manage/products`), form tambah produk, form edit produk, serta daftar karyawan (`/manage/employees`). Screenshot dapat ditambahkan setelah program dijalankan.

## Kesimpulan

Dengan penambahan CRUD, data pada ShopEase dapat dikelola melalui form tanpa perlu mengubah isi database secara manual. Model yang dipakai untuk menyimpan perubahan produk juga digunakan pada katalog, sehingga kedua halaman membaca sumber data yang sama.