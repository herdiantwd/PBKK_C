# Instalasi dan Menjalankan TIKETIN

## Kebutuhan

- PHP 8.2+ dan Composer 2.
- Ekstensi PHP: `intl`, `mbstring`, `mysqli`, `gd`, `zip`, `dom`, `xml`, `fileinfo`, dan `openssl`. Tambahkan `sqlite3` untuk tes bawaan.
- MySQL 8 atau MariaDB dengan tabel InnoDB.
- Browser modern. Kamera pemindai QR memerlukan HTTPS atau localhost; tersedia juga pemindaian gambar dan input token dari pembaca eksternal.

Dasar proyek adalah starter resmi [CodeIgniter 4](https://codeigniter.com/user_guide/installation/installing_composer.html). Versi hasil instalasi dikunci dalam `composer.lock` agar dapat direproduksi.

## Instalasi

Jalankan dari root repositori `PBKK_C`:

```powershell
cd "14. TIKETIN/final"
composer install
Copy-Item .env.example .env
```

Buat database melalui phpMyAdmin atau klien MySQL:

```sql
CREATE DATABASE tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `.env` dengan koneksi database lokal. Isikan `tiketin.seedPassword` dengan password pilihan sendiri, minimal 10 karakter. Isi `tiketin.bankInstructions` dengan instruksi yang sesuai untuk demonstrasi. Jangan menggunakan rekening atau transaksi nyata untuk pengujian data demo.

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://127.0.0.1:8080/'
database.default.hostname = 127.0.0.1
database.default.port = 3306
database.default.database = tiketin
database.default.username = root
database.default.password = ''
database.default.DBDriver = MySQLi
```

Kemudian jalankan:

```powershell
php spark migrate
php spark db:seed DemoSeeder
php spark serve --host 127.0.0.1 --port 8080
```

Buka **http://127.0.0.1:8080**. `Ctrl+C` menghentikan server pengembangan. Pastikan layanan MySQL/MariaDB tetap aktif. Seeder hanya berjalan pada database tanpa pengguna dan menolak environment production; tidak menghapus data yang sudah ada.

## Jika PHP XAMPP belum masuk PATH

Helper Windows mencari PHP melalui PATH atau lokasi XAMPP umum dan membuat salinan konfigurasi PHP di `writable/runtime/php.ini`. Helper mengaktifkan ekstensi lokal tanpa mengubah `php.ini` XAMPP.

```powershell
.\scripts\dev.cmd migrate
.\scripts\dev.cmd seed
.\scripts\dev.cmd serve
```

Jika lokasi PHP berbeda:

```powershell
.\scripts\dev.cmd serve -PhpPath "D:\Tools\XAMPP\php\php.exe"
```

Wrapper `dev.cmd` menjalankan PowerShell dengan kebijakan eksekusi hanya untuk proses helper, sehingga dapat digunakan ketika pemanggilan `.ps1` langsung diblokir. Kebijakan sistem tidak diubah.

Helper tidak memasang PHP/Composer dan tidak menyalakan MySQL. Keduanya harus tersedia terlebih dahulu. Untuk `composer install`, aktifkan ekstensi yang dibutuhkan pada PHP yang digunakan Composer. Pesan Composer akan menyebut ekstensi yang masih kurang.

## Akun demo

| Email | Role |
| --- | --- |
| `admin@tiketin.test` | Super Admin |
| `organizer@tiketin.test` | Event Organizer |
| `officer@tiketin.test` | Ticket Officer |
| `customer@tiketin.test` | Customer |

Semua akun demo memakai nilai `tiketin.seedPassword` saat seeder pertama kali dijalankan. Nilai kosong tidak memiliki password bawaan; seeder akan menolak dijalankan. Mengubah nilai environment setelah seeding tidak mengganti password akun yang sudah ada. Penggantian dilakukan melalui profil atau halaman pengguna admin.

Seeder membuat lima acara contoh dengan tanggal relatif terhadap waktu seeding, kategori Regular/VIP, dan penugasan officer. Hapus atau ganti akun/data demo sebelum deployment produksi.

## Alur demonstrasi

1. Masuk sebagai customer, pilih acara dan kategori, isi data setiap peserta, lalu buat pemesanan.
2. Pada ringkasan booking, lihat total termasuk biaya admin dan batas pembayaran, lalu kirim referensi transfer contoh.
3. Masuk sebagai admin/organizer melalui browser atau profil browser lain. Buka Pembayaran, cocokkan referensi, dan setujui.
4. Kembali ke customer: buka Tiket Saya dan unduh e-ticket PDF.
5. Masuk sebagai officer, pilih acara, pindai QR dari PDF/gambar, lalu validasi. Pemindaian kedua ditolak.
6. Admin/organizer dapat melihat statistik dan mengekspor laporan PDF/Excel.

Tiket gratis langsung berstatus Paid dan diterbitkan tanpa biaya admin. Transfer manual tidak mengecek rekening secara otomatis: admin/organizer bertanggung jawab mencocokkan mutasi dan nominal. Referensi transfer tidak menambah batas waktu booking.

## Booking kedaluwarsa

Jalankan perintah berikut setiap menit melalui cron atau Windows Task Scheduler:

```powershell
php spark bookings:expire
```

Helper Windows: `.\scripts\dev.cmd expire`. Perintah aman dipanggil berulang. Reservasi dilepas saat status Pending berubah menjadi Expired. Pemeriksaan juga dilakukan saat membuat booking, membuka detail/daftar booking, membuka acara, dan memverifikasi pembayaran. Jadwal otomatis tetap perlu dipasang pada server produksi; repositori tidak memasang scheduled task pada komputer pengguna.

## Deployment

- Jalankan `composer install --no-dev --optimize-autoloader`, lalu migration setelah mencadangkan database.
- Atur `CI_ENVIRONMENT=production`, `app.baseURL` ke domain HTTPS, serta `app.forceGlobalSecureRequests=true` dan `cookie.secure=true` pada `.env` server.
- Document root Apache/Nginx wajib menunjuk ke **`final/public/`**. Jangan menyajikan folder root proyek yang berisi `.env` dan `writable/`.
- Beri hak tulis pada `writable/` dan pasang scheduler kedaluwarsa setiap menit.
- Gunakan akun database aplikasi dengan hak minimum. Akun khusus migrasi dapat memiliki hak DDL; akun runtime tidak memerlukan hak membuat database.
- Siapkan backup database, uji pemulihan, dan pantau log `writable/logs/`. Uptime, beban produksi, serta target waktu respons PRD belum diuji sebagai SLA.
- Konfigurasikan bank nyata dan lakukan pengujian operasional sebelum mengaktifkan pembayaran. Integrasi gateway resmi belum tersedia; lihat [status PRD](PRD_STATUS.md).

## Pengumpulan

Kumpulkan folder `final/` berisi source, `composer.json`, `composer.lock`, `.env.example`, migration, tests, dan dokumentasi. Dependensi dipulihkan dengan `composer install`. Jangan sertakan `.env`, database lokal, log, sesi, atau data runtime. PRD disalin ke `docs/` agar dokumentasi final dapat dibaca tanpa folder landing page.
