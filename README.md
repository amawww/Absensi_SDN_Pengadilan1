# Sistem Informasi Absensi SDN Pengadilan 1 Tasikmalaya

Aplikasi awal PPL Salma Fadilah (NPM 11240022), disusun mengikuti ruang lingkup proposal:
- Peran Admin dan Guru/Wali Kelas
- Data siswa, guru, kelas, tahun ajaran, dan pengguna
- Status Hadir, Sakit, Izin, Alpa
- Input absensi harian, riwayat, rekap bulanan, laporan per siswa/per kelas
- PHP + MySQL/MariaDB + Bootstrap 5

## Persyaratan
- PHP 8.1+ dengan ekstensi PDO MySQL
- MySQL 8+ atau MariaDB 10.5+
- Apache/Nginx (XAMPP dapat digunakan untuk belajar dan pengujian lokal)
- Koneksi internet untuk memuat Bootstrap CDN; untuk penggunaan offline, unduh Bootstrap dan ubah link CSS/JS di `includes/header.php`, `includes/footer.php`, `login.php`, dan `install.php`.

## Cara menjalankan menggunakan XAMPP (Windows)
1. Instal dan jalankan Apache serta MySQL dari XAMPP.
2. Ekstrak folder `absensi_sdn_pengadilan1` ke `C:\\xampp\\htdocs\\`.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab Import, lalu impor file `database.sql` dari folder aplikasi.
5. Periksa `config.php`. Konfigurasi standar XAMPP biasanya host `127.0.0.1`, database `absensi_sdn_pengadilan1`, user `root`, password kosong. Ubah bila berbeda.
6. Buka `http://localhost/absensi_sdn_pengadilan1/install.php`.
7. Buat username dan password Admin pertama (minimal 8 karakter).
8. Hapus file `install.php` setelah admin berhasil dibuat.
9. Buka `http://localhost/absensi_sdn_pengadilan1/login.php`, lalu masuk.
10. Buat data kelas, guru, tahun ajaran (aktif), akun guru, dan siswa. Setelah itu mulai input absensi.

## Catatan penting
- Belum ada data siswa/guru asli. Isi hanya menggunakan data yang telah mendapat izin dari sekolah. Untuk demonstrasi, gunakan data fiktif.
- Akun Guru dibuat melalui menu Pengguna. Hubungkan `teacher_id` lewat pengelolaan database bila dibutuhkan; pembatasan kelas per guru belum diterapkan pada versi awal.
- Form tambah data tersedia. Menu ubah data dan pengaturan wali kelas terperinci perlu dikembangkan berikutnya.
- Versi awal ini adalah prototipe lokal untuk pengembangan dan pengujian, bukan sistem produksi yang sudah diaudit. Sebelum dipakai dengan data siswa sungguhan, perlu audit keamanan, backup, pembatasan akses guru per kelas, HTTPS, dan persetujuan resmi sekolah.
- Cetak menggunakan fitur Print browser; ekspor tersedia sebagai CSV. PDF/Excel khusus belum termasuk.
- Pengujian aktual harus dilakukan pada perangkat yang menjalankan aplikasi. Jangan menyatakan sistem lulus uji sebelum skenario benar-benar dijalankan.

## Struktur folder
- `config.php`: konfigurasi database dan sesi
- `database.sql`: struktur basis data
- `install.php`: membuat admin pertama
- `login.php`, `logout.php`: autentikasi
- `index.php`: dashboard
- `master.php`: data master
- `attendance.php`: absensi harian
- `reports.php`: monitoring, cetak, dan CSV
- `includes/`: koneksi, helper, autentikasi, layout


## Deploy Vercel
Lihat `VERCEL_DEPLOY_GUIDE.md`. Tambahkan `Dockerfile` dan `Caddyfile` di root project. Konfigurasi database dilakukan melalui Environment Variables Vercel, bukan dengan mengubah password di GitHub.
