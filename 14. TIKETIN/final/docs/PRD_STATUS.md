# Cakupan Implementasi terhadap PRD

Acuan: [PRD TIKETIN versi 1.0](PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf), 2 Desember 2026. Implementasi ini merupakan aplikasi MVP lokal dengan pembayaran transfer manual; tidak mencakup seluruh integrasi produksi.

| ID PRD | Implementasi | Status |
| --- | --- | --- |
| FR-001–003 | Registrasi Customer, login email/password, logout POST | Tersedia |
| FR-004 | Lupa/reset password melalui email | Belum tersedia; password dapat diubah di profil atau direset admin |
| FR-005–007 | Pengelolaan akun/role, penonaktifan, filter role dan kepemilikan acara | Tersedia; penonaktifan menggantikan penghapusan permanen untuk menjaga histori |
| FR-008–017 | Buat/edit/arsip acara, poster tervalidasi, kategori, jadwal/lokasi, draft/published, katalog dan filter | Tersedia |
| FR-018–025 | Kategori tiket, harga, kuota, periode penjualan, batas jumlah, stok dan status aktif | Tersedia; nonaktif menggantikan penghapusan permanen |
| FR-026–035 | Detail, peserta per tiket, snapshot harga, booking unik, total server, reservasi, batas pembayaran, kedaluwarsa, riwayat | Tersedia |
| FR-036–037 | Ringkasan tagihan dan pencatatan transaksi pembayaran | Tersedia |
| FR-038 | Integrasi Virtual Account/QRIS/e-wallet melalui gateway resmi | Belum tersedia; provider dan kredensial belum ditentukan |
| FR-039–043 | Konfirmasi manual; verifikasi admin/organizer, histori Paid/Failed/Expired | Tersedia untuk alur manual; adapter callback HMAC generik tersedia untuk pengujian, bukan integrasi provider resmi |
| FR-044 | Bukti status, nominal, referensi, dan waktu pembayaran pada ringkasan booking | Tersedia di halaman akun; belum ada unduhan kuitansi tersendiri |
| FR-045–049, FR-051 | Kode unik, satu QR acak per peserta, daftar e-ticket, jadwal/lokasi/kategori, PDF | Tersedia |
| FR-050 | Pengiriman e-ticket melalui email | Belum tersedia; unduhan melalui akun tersedia |
| FR-052–060 | Login petugas, penugasan acara, kamera/gambar QR, cek Paid/Valid, penggunaan atomik satu kali, log kehadiran | Tersedia; izin kamera/HTTPS tetap diperlukan |
| FR-061–067 | Tujuh laporan: acara, penjualan, pembayaran, pendapatan, kategori tiket, peserta, kehadiran; PDF dan XLSX | Tersedia dengan filter acara/tanggal dan batas 10.000 baris |
| FR-068 | Dashboard angka, grafik penjualan per acara, booking terbaru, rekap check-in | Tersedia untuk admin/organizer; customer ke pemesanan, officer ke check-in |

## Arsitektur dan Integritas

- CodeIgniter 4 dengan Controller, Model, View, Filter, Service Layer, migration, dan seeder.
- 13 tabel utama dengan foreign key dan unique index untuk email, booking, tiket, token QR, referensi pembayaran, ID callback, penugasan petugas, serta check-in.
- MySQL/MariaDB InnoDB: booking dan pembayaran menggunakan transaksi serta row lock. Perubahan kuota/reservasi/check-in menggunakan kondisi atomik.
- E-ticket hanya diterbitkan saat booking menjadi Paid. Approval/callback berulang tidak menerbitkan tiket ganda.
- Status Paid/Valid/Used merupakan status server. Total/harga/stok pada browser hanya estimasi dan tidak dipercaya saat transaksi.
- Sesi dirotasi saat login; password di-hash. Role dan status pengguna diperiksa dari database pada setiap request terproteksi.
- CSRF untuk form, query builder/binding SQL, escaping tampilan, pembatasan percobaan login, upload image maksimal 2 MB di direktori nonpublik dengan nama acak, serta log aktivitas penting.

## Batasan

- Belum ada pemulihan password/email, gateway provider resmi, refund, promo, pemilihan kursi, WhatsApp, maupun aplikasi mobile native.
- Tidak ada pengiriman uang, email, atau data ke payment provider saat menjalankan demo.
- Satu booking pada antarmuka memilih satu kategori tiket dan maksimal 20 peserta sesuai batas yang diatur organizer. Skema relasional tetap mendukung beberapa `booking_items`.
- Satu akun organizer mengelola beberapa acara; officer hanya mengakses acara penugasannya. Booking organizer dibatasi ke acara sendiri.
- Check-in memverifikasi tiket/acara/status/penugasan, tetapi belum memberlakukan jendela waktu check-in khusus.
- Dashboard pendapatan memasukkan biaya admin; laporan kategori menampilkan pendapatan tiket tanpa biaya admin. Pilih jenis laporan sesuai kebutuhan.
- Backup terjadwal, scheduler expiry, HTTPS, monitoring produksi, uji penetrasi menyeluruh, load test, dan pengujian SLA memerlukan konfigurasi lingkungan deployment.
