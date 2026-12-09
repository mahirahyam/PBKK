# SkillForge

Aplikasi latihan PBKK pertemuan 9 menggunakan CodeIgniter 4, MVC, Bootstrap dan MySQL.

## Instalasi
1. Aktifkan MySQL di XAMPP. Pastikan PHP dan Composer tersedia pada PATH.
2. Import `database.sql` melalui phpMyAdmin (sekali saja).
3. Jalankan `powershell -ExecutionPolicy Bypass -File setup.ps1` dari folder ini.
4. `cd runtime` lalu `php spark serve`. Buka http://localhost:8080.
5. Login admin: `admin@example.com` / `Admin123!` (khusus lokal).

## Pengujian
Uji login, tambah, ubah, hapus data, upload foto, serta penolakan akses admin untuk akun customer. Untuk PixelGear uji keranjang, checkout dan status pesanan.

## Entitas
- students: name, email
- mentors: name, expertise
- courses: title, mentor_id, credits
- enrollments: student_id, course_id, grade

Hasil pengujian dan screenshot perlu ditambahkan setelah menjalankan aplikasi.
