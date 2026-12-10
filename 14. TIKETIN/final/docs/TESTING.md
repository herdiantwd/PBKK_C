# Pengujian TIKETIN

## Otomatis: SQLite In-Memory

```powershell
php vendor/phpunit/phpunit/phpunit --configuration phpunit.dist.xml --no-coverage
```

Windows XAMPP: `.\scripts\dev.cmd test`. Database pengujian default menggunakan SQLite in-memory, terpisah dari data aplikasi. Extensi `sqlite3` harus aktif. Coverage dimatikan karena tidak memerlukan Xdebug.

`tests/TiketinTest.php` berisi 14 tes dengan 39 assertion untuk reservasi/oversell, snapshot harga, approval berulang, penerbitan per peserta, tiket gratis, expiry idempotent, pembatalan dan owner, penolakan pembayaran, validasi peserta, penugasan officer, check-in sekali pakai, signature/nominal callback, replay, cakupan laporan, serta guest/RBAC.

## Otomatis: MySQL / MariaDB

Buat **database khusus pengujian** `tiketin_tests`; jangan gunakan database aplikasi. Sesuaikan koneksi pada salinan lokal `phpunit.mysql.xml` sesuai server, lalu jalankan:

```powershell
php vendor/phpunit/phpunit/phpunit --configuration phpunit.mysql.xml --no-coverage
```

Atau `.\scripts\dev.cmd test-mysql`. Konfigurasi bawaan menunjuk localhost:3306 dan prefix `test_`. Pengujian melakukan rollback/migration ulang tabel di database pengujian. Jangan menyimpan kredensial asli ke konfigurasi yang dikomit.

## Uji Konkurensi MySQL

```powershell
php tests/ConcurrencyProbe.php
```

Atau `.\scripts\dev.cmd race`. Probe memakai koneksi server dari `.env`, membuat database acak berawalan `tiketin_race_`, lalu menghapus hanya database miliknya setelah selesai. Akun pengujian perlu hak CREATE/DROP DATABASE. Probe menolak environment production.

- Delapan proses booking serentak berebut kuota satu: tepat satu berhasil.
- Setelah pembayaran disetujui, delapan proses check-in untuk QR yang sama: tepat satu berhasil.

## Hasil Verifikasi Implementasi

Pada lingkungan pengembangan Windows dengan PHP 8.2, CI4 4.7.7, dan MariaDB 10.4:

- Migration 13 tabel dan seeder demo berhasil pada MariaDB.
- 14 tes domain/integrasi, 39 assertion, lolos pada SQLite dan MariaDB. Seluruh suite termasuk tes bawaan starter juga lolos: 19 tes, 46 assertion.
- Probe 8 proses booking dan 8 proses check-in lolos.
- Pemeriksaan HTTP lokal lolos untuk login customer/admin/officer, booking dua peserta, kirim referensi, approval, unduhan PDF dan PNG e-ticket, check-in/penolakan penggunaan ulang, halaman manajemen, tujuh jenis laporan dalam PDF/XLSX, penolakan role, dan penolakan POST tanpa CSRF.
- Pemeriksaan manajemen HTTP tambahan lolos: pembuatan pengguna organizer, login organizer kedua, penolakan akses acara milik organizer lain (403), pembuatan acara, upload/penyajian PNG, kategori tiket, dan arsip.
- Composer manifest valid; audit dependensi pada saat implementasi tidak menemukan advisori kerentanan.
- Browser Chrome: katalog, lebar layar 390 piksel tanpa overflow horizontal, pembentukan field dua peserta, estimasi Rp305.000, login admin, grafik dashboard, dan DataTables laporan lolos tanpa exception JavaScript.

Pengujian tersebut tidak menyatakan seluruh keamanan, performa produksi, kamera fisik, email, atau gateway nyata telah diverifikasi. Kamera dipicu oleh interaksi pengguna; pengujian HTTP check-in memakai token dari database demo lokal.

## Pemeriksaan Manual Tambahan

1. Registrasi customer baru, login/logout, dan ubah profil/password.
2. Buat organizer kedua dan pastikan ia tidak dapat membuka atau mengedit acara organizer pertama.
3. Buat acara draft, unggah JPG/PNG/WebP, tentukan petugas, lalu publikasikan. Uji penolakan file non-image dan lebih dari 2 MB.
4. Tambahkan kategori tiket, atur periode penjualan, dan coba menurunkan kuota di bawah jumlah terjual + reservasi.
5. Uji booking gratis, stok habis, penolakan pembayaran, pembatalan, dan batas waktu kedaluwarsa.
6. Pindai gambar QR dan kamera perangkat nyata. Uji tiket untuk acara lain serta petugas yang tidak ditugaskan.
7. Bandingkan angka dashboard dan semua ekspor dengan transaksi yang dibuat.
8. Uji tampilan dan keyboard pada browser/perangkat lain sebelum pengumpulan.
