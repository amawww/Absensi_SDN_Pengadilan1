# Deploy ke Vercel

## Penting
- Root project di Vercel harus diarahkan ke folder `absensi_sdn_pengadilan1` jika repository memiliki folder induk.
- Vercel Container runtime menjalankan image sebagai fungsi stateless. Jangan simpan data persisten di filesystem container.
- Database harus MySQL eksternal yang dapat diakses dari internet dengan TLS/IP allowlist yang sesuai.
- PHP file-session bawaan belum ideal untuk skala multi-instance. Untuk penggunaan nyata, implementasikan session store bersama (MySQL/Redis) sebelum digunakan oleh banyak pengguna.
- Jangan gunakan data siswa asli sebelum ada izin sekolah dan peninjauan keamanan.

## 1. Commit file deployment
Pastikan `Dockerfile` dan `Caddyfile` ada di root project yang dipilih Vercel.

## 2. Import project
1. Login ke https://vercel.com
2. Add New > Project.
3. Import Git Repository `amawww/Absensi_SDN_Pengadilan1`.
4. Jika semua file aplikasi berada di subfolder, set Root Directory ke `absensi_sdn_pengadilan1`.
5. Framework preset: Container (jika tersedia/diperlukan).
6. Deploy setelah variabel database tersedia.

## 3. Environment Variables
Tambahkan pada Vercel Project > Settings > Environment Variables:
- DB_HOST = hostname MySQL dari provider
- DB_NAME = nama database
- DB_USER = username database
- DB_PASS = password database
- APP_TIMEZONE = Asia/Jakarta

Jangan menaruh password database dalam GitHub atau file yang dikomit.

## 4. Database
Buat database MySQL di penyedia eksternal. Import `database.sql` melalui panel database/klien SQL provider. Pastikan provider mengizinkan koneksi keluar dari Vercel. Jika provider mewajibkan IP allowlist, cek apakah paket/fitur Vercel yang dipakai menyediakan egress IP tetap atau pilih provider yang menyediakan koneksi aman yang sesuai.

## 5. Catatan aplikasi yang masih harus diperbaiki sebelum produksi
- Implementasikan penyimpanan sesi bersama (database/Redis); sesi file lokal tidak dijamin bertahan atau konsisten antar-instance.
- Batasi akses guru hanya ke kelas yang menjadi tanggung jawabnya.
- Tambahkan fitur edit data, audit log yang lebih lengkap, reset password, dan validasi kepemilikan.
- Uji login, logout, CRUD, absensi, laporan, dan ekspor CSV pada URL produksi.
- Tambahkan backup database, TLS database, rate limit login, dan kebijakan retensi data.
