# SkillForge

Aplikasi latihan PBKK pertemuan 9 menggunakan CodeIgniter 4, MVC, Bootstrap dan MySQL.

## Instalasi
1. Aktifkan MySQL di XAMPP. Pastikan PHP dan Composer tersedia pada PATH.
2. Import `database.sql` melalui phpMyAdmin (sekali saja).
3. Jalankan `powershell -ExecutionPolicy Bypass -File setup.ps1` dari folder ini.
4. `cd runtime` lalu `php spark serve`. Buka http://localhost:8080.
5. Login admin: `admin@example.com` / `Admin123!` (khusus lokal).

## Pengujian

Pengujian dilakukan pada 15 Desember 2026 di Chromium menggunakan Playwright. Data awal berasal dari berkas SQL proyek yang diimpor ke database MariaDB terpisah. Aset tampilan dari CDN dimuat dari salinan lokal saat pengujian.

Registrasi dan login akun pelanggan berhasil. Saat pelanggan membuka `/manage/students`, server mengembalikan HTTP 403. Admin berhasil membuka halaman yang sama.

Admin menyimpan Nara Putri sebagai peserta dan Dimas Pratama sebagai mentor. Kelas **Dasar Game Design** memiliki 3 kredit. Nilai peserta berubah dari B menjadi A. Setelah pendaftaran dihapus, tabel `enrollments` kembali kosong.

| Data peserta | Data mentor |
| --- | --- |
| ![Data peserta](docs/pengujian/students.png) | ![Data mentor](docs/pengujian/mentors.png) |

| Menu admin | Kelas dan ID mentor |
| --- | --- |
| ![Menu admin](docs/pengujian/dashboard.png) | ![Kelas dan ID mentor](docs/pengujian/courses.png) |

| Nilai awal B | Nilai setelah diubah menjadi A |
| --- | --- |
| ![Nilai awal B](docs/pengujian/enrollments.png) | ![Nilai setelah diubah menjadi A](docs/pengujian/nilai.png) |

## Entitas
- students: name, email
- mentors: name, expertise
- courses: title, mentor_id, credits
- enrollments: student_id, course_id, grade
