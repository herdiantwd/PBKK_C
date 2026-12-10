# TIKETIN — Aplikasi Final

## 1. Deskripsi Singkat Tugas

Aplikasi pemesanan dan pengelolaan tiket online berbasis **CodeIgniter 4, PHP, MySQL/MariaDB, dan Bootstrap 5**, mengacu pada [PRD TIKETIN](docs/PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf). Pelanggan dapat mencari acara, memesan tiket, mengirim referensi transfer, dan memperoleh e-ticket setelah pembayaran disetujui. Penyelenggara mengelola acara, kuota, peserta, dan laporan; petugas memvalidasi QR saat check-in.

Versi ini sudah menggunakan backend dan database. Pembayaran berjalan melalui **transfer manual dengan verifikasi admin/organizer**. Gateway provider resmi, email e-ticket, dan lupa password belum diintegrasikan. Rincian kesesuaian setiap fitur terdapat di [status implementasi PRD](docs/PRD_STATUS.md).

## 2. Direktori Tugas

Lokasi dari root repositori: **`14. TIKETIN/final/`**. Aplikasi ini terpisah dari folder tugas landing page.

```text
final/
├── app/
│   ├── Commands/              # Perintah pelepasan booking kedaluwarsa
│   ├── Config/                # Route, filter, database, dan sesi
│   ├── Controllers/           # Auth, katalog, booking, tiket, manajemen, laporan
│   ├── Database/
│   │   ├── Migrations/        # 13 tabel utama dan constraint
│   │   └── Seeds/             # Role, akun, dan acara demonstrasi
│   ├── Filters/               # Autentikasi dan pembatasan role
│   ├── Helpers/
│   ├── Models/
│   ├── Services/              # Transaksi, akses acara, audit, dan laporan
│   └── Views/                 # Antarmuka dan template PDF
├── database/                  # SQL struktur dan ERD
├── docs/                      # PRD, instalasi, status fitur, webhook, pengujian
├── public/                    # Document root web server
│   └── assets/                # CSS, JavaScript, dan pustaka browser lokal
├── screenshots/
├── scripts/dev.ps1            # Helper PHP lokal untuk Windows/XAMPP
├── tests/
├── writable/                  # Log, sesi, upload, dan runtime; tidak dikumpulkan
├── .env.example
├── composer.json
├── composer.lock
└── spark
```

**Cara menjalankan:** ikuti [panduan instalasi](docs/SETUP.md) untuk memasang dependensi, membuat database, mengisi `.env`, migration, dan seeder. Setelah konfigurasi siap:

```powershell
cd "14. TIKETIN/final"
php spark serve --host 127.0.0.1 --port 8080
```

Buka **http://127.0.0.1:8080**. Jika PHP XAMPP belum masuk PATH atau ekstensi belum aktif, gunakan `.\scripts\dev.cmd serve`. Berbeda dari tugas landing page, aplikasi final dijalankan melalui PHP; membuka berkas HTML langsung tidak menjalankan backend.

## 3. Fitur-Fitur yang Dibuat

### Autentikasi, Profil, dan Role

- Registrasi akun Customer, login email/password, serta logout.
- Password di-hash, sesi dirotasi saat login, dan percobaan login dibatasi.
- Profil dengan perubahan nama, telepon, dan password menggunakan password lama.
- Empat role: **Super Admin**, **Event Organizer**, **Ticket Officer**, dan **Customer**.
- Role, status akun, kepemilikan acara, serta penugasan officer diperiksa di server.

### Katalog dan Detail Acara

- Homepage berisi hero, pencarian, kategori, pilihan kota, dan pengurutan terdekat/populer/terbaru.
- Kartu acara mengambil data acara terpublikasi dari database.
- Detail berisi poster, deskripsi, jadwal, alamat, kategori tiket, harga, dan stok tersedia.
- Jumlah tiket dan data peserta dapat diisi dengan estimasi total di browser; server menghitung ulang harga dan memvalidasi stok.

### Booking dan Pembayaran

- Kode booking unik, snapshot harga saat pemesanan, serta ringkasan biaya.
- Reservasi stok secara atomik dan batas awal pembayaran **15 menit**.
- Riwayat booking, pembatalan Pending, serta pelepasan stok kedaluwarsa.
- Pengiriman referensi transfer oleh pelanggan dan persetujuan/penolakan admin atau organizer pemilik acara.
- Tiket gratis langsung diselesaikan tanpa biaya admin.
- Adapter callback HMAC generik untuk pengujian signature, nominal, transisi status, dan idempotency; nonaktif secara default. Lihat [kontrak webhook](docs/WEBHOOK.md).

### E-ticket dan Check-in

- Satu tiket unik dan token QR acak untuk setiap peserta setelah pembayaran terverifikasi.
- Halaman Tiket Saya dengan jadwal, lokasi, kategori, status, QR, dan unduhan PDF.
- Pemindai QR menggunakan kamera atau gambar, serta input token dari pembaca eksternal.
- Petugas hanya memvalidasi acara yang ditugaskan; tiket harus Paid dan belum Used.
- Check-in atomik satu kali dengan pencatatan petugas, waktu, dan histori.

### Pengelolaan Admin dan Organizer

- Dashboard statistik acara, tiket terjual, pendapatan, grafik, booking terbaru, dan jumlah check-in.
- Buat/edit/arsip acara, publikasi draft/published, poster tervalidasi, serta penugasan officer.
- Kategori tiket, harga, kuota, periode penjualan, status aktif, dan batas pembelian.
- Kuota tidak dapat dikurangi di bawah jumlah tiket terjual dan direservasi.
- Admin mengelola kategori acara, akun pengguna, role, dan status aktif. Akun dinonaktifkan agar histori tetap tersimpan.
- Organizer hanya mengelola data acara miliknya; customer hanya membuka booking dan tiketnya sendiri.

### Laporan, Keamanan, dan Tampilan

- Tujuh laporan: daftar acara, penjualan tiket, pembayaran, pendapatan per acara, penjualan per kategori, peserta, dan kehadiran.
- Filter acara/tanggal serta unduhan **PDF dan XLSX**.
- Pencarian dan pagination tabel menggunakan DataTables; grafik menggunakan Chart.js.
- CSRF, validasi input server, SQL binding/query builder, escaping output, upload image nonpublik, dan audit aktivitas.
- Desain responsif dengan Bootstrap 5 dan aset lokal.

**Pengujian:** 14 tes domain/integrasi dengan 39 assertion lolos pada SQLite dan MariaDB. Uji delapan proses booking dan delapan proses check-in serentak, alur HTTP end-to-end, unduhan PDF/Excel, serta browser desktop/390 piksel juga lolos. Detail dan batas verifikasi tersedia di [panduan pengujian](docs/TESTING.md).

## 4. Snapshot / Screenshot Halaman

Screenshot diambil dari aplikasi CI4 yang berjalan dengan database dan data demo lokal.

### Homepage dan Pencarian Acara

![Homepage aplikasi final TIKETIN](screenshots/homepage.png)

### Dashboard Admin

![Dashboard admin dengan statistik dan grafik](screenshots/dashboard.png)

### Laporan

![Halaman laporan dengan filter dan ekspor](screenshots/reports.png)

### Tampilan Mobile

Tangkapan halaman pada lebar viewport 390 piksel.

![Tampilan mobile aplikasi final TIKETIN](screenshots/mobile.png)
