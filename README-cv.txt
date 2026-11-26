PRAKTIKUM 6 PHP DAN MYSQL — CV JONZEVEN LA ROYBA

Isi paket:
- koneksi.php: koneksi MySQL ke db_cv.
- database/db_cv_praktikum6.sql: database, tabel admin, skill, dan pesan_kontak.
- admin/login.php: login admin berbasis session.
- admin/dashboard.php: menampilkan daftar skill dan ringkasan pesan.
- admin/tambah_skill.php: Create.
- admin/edit_skill.php: Update dengan WHERE id.
- admin/hapus_skill.php: Delete dengan WHERE id.
- admin/pesan.php: daftar pesan kontak terproteksi login.
- admin/logout.php: mengakhiri session.
- integrasi/index_skill.php.txt: potongan kode untuk diintegrasikan ke index.php lama.

CARA MEMASANG
1. Ekstrak folder cv-portfolio-jonzeven dari RAR yang Anda miliki.
2. Salin folder admin/, folder database/, dan README/integrasi ke folder project CV tersebut.
3. Letakkan koneksi.php pada folder yang sama dengan index.php. Jika sudah ada koneksi.php, bandingkan/ubah agar memakai database db_cv; jangan membuat duplikat.
4. Buka http://localhost/phpmyadmin, pilih Import, lalu impor database/db_cv_praktikum6.sql.
5. Pastikan folder project berada di htdocs, misalnya:
   C:/xampp/htdocs/cv-portfolio-jonzeven/
6. Buka:
   http://localhost/cv-portfolio-jonzeven/admin/login.php
   Login awal: admin
   Password awal: admin123
7. Terapkan potongan pada integrasi/index_skill.php.txt ke index.php yang lama. Jangan menimpa index.php dengan file baru karena markup/class CSS asli perlu dipertahankan.
8. Pastikan form kontak menggunakan method POST dan field name nama, email, pesan, tombol name kirim.
9. Uji tambah, edit, dan hapus keahlian; periksa juga data pesan kontak.

CATATAN
- Koneksi disetel untuk XAMPP default: localhost, root, password kosong, db_cv.
- Akun awal menggunakan hash password. Jika tabel admin sebelumnya sudah ada, pastikan ada kolom id, username, password. Login juga mendukung password teks biasa agar kompatibel dengan contoh praktikum, tetapi untuk penggunaan nyata gunakan hash.
- Jika database db_cv sudah berisi tabel pesan_kontak, perintah CREATE TABLE IF NOT EXISTS tidak mengubah struktur yang lama.
- Untuk laporan, ambil screenshot database/tabel, login, dashboard, tambah/edit/hapus skill, pesan kontak, serta section skill pada CV publik.
