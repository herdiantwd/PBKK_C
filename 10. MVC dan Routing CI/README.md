# MVC dan Routing CodeIgniter — Landing Page ShopEase

## 1. Deskripsi Tugas

Tugas minggu 10 **Pemrograman Berbasis Kerangka Kerja (PBKK)** ini membangun **landing page ShopEase** sebagai fondasi aplikasi toko online berbasis CodeIgniter 4. Deskripsi tugas:

> Buatlah halaman landing page untuk aplikasi E-Commerce atau Toko Online ShopEase seperti pada deskripsi PRD studi kasus di atas. Modifikasi routing, controlling, dan view.

Acuan produk adalah [PRD ShopEase versi 1.0](PRD_ShopEase_CodeIgniter4.docx.pdf), terutama spesifikasi homepage pada bagian 10 dan pemisahan tanggung jawab aplikasi pada bagian 12. Landing page memperkenalkan ShopEase melalui header, navigasi, banner, pencarian sederhana, kategori, produk pilihan, dan footer.

Implementasi menggunakan **CodeIgniter 4.7.7**, **PHP 8.2+**, serta **Bootstrap 5.3.3** dengan CSS khusus. Aset tersedia lokal. Pengunjung dapat membuka beranda, memilih kategori, mencari nama produk contoh, dan membaca halaman tentang.

**Cakupan tugas dibatasi pada routing, controller, dan view.** Enam produk contoh disimpan sebagai array dalam controller untuk kebutuhan presentasi. Belum ada Model, database, CRUD, login, registrasi, keranjang, checkout, pembayaran, atau pengelolaan stok. Kartu produk hanya menampilkan informasi dan tidak memiliki aksi pembelian.

Penerapan minggu ini berfokus pada alur **route → controller → view**, dengan contoh kode pada bagian 2. Pengembangan Model untuk login dan registrasi dibahas pada [tugas minggu 11](../11.%20Model%20pada%20CI/README.md). Kedua folder tugas dapat dijalankan sendiri-sendiri.

## 2. Direktori Tugas

Lokasi dari root repositori: **`10. MVC dan Routing CI/`**. Kode aplikasi berada dalam **`shopease/`**; README, PRD, dan screenshot berada di luarnya. Path kode dalam penjelasan berikut relatif terhadap folder `shopease/`.

```text
10. MVC dan Routing CI/
├── README.md
├── PRD_ShopEase_CodeIgniter4.docx.pdf
├── screenshots/
│   ├── beranda-desktop.png
│   ├── kategori-elektronik.png
│   └── tentang.png
└── shopease/
    ├── .env.example
    ├── .gitignore
    ├── composer.json
    ├── composer.lock
    ├── spark
    ├── app/
    │   ├── Config/Routes.php
    │   ├── Controllers/
    │   │   ├── BaseController.php
    │   │   ├── HomeController.php
    │   │   └── PageController.php
    │   └── Views/
    │       ├── layouts/main.php
    │       ├── partials/
    │       │   ├── header.php
    │       │   └── footer.php
    │       └── pages/
    │           ├── home.php
    │           └── about.php
    ├── public/
    │   ├── index.php
    │   ├── .htaccess
    │   └── assets/
    ├── scripts/
    │   ├── dev.cmd
    │   ├── dev.ps1
    │   └── screenshots.mjs
    ├── writable/
    └── vendor/                 # Dibuat Composer; tidak masuk Git
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| [Routes.php](shopease/app/Config/Routes.php) | Mendefinisikan tiga pola route GET dan menonaktifkan auto-routing. |
| [HomeController.php](shopease/app/Controllers/HomeController.php) | Menyiapkan enam produk contoh, membaca keyword, dan memilih kategori berdasarkan parameter URL. |
| [PageController.php](shopease/app/Controllers/PageController.php) | Mengirim judul dan status navigasi ke halaman tentang. |
| [layouts/main.php](shopease/app/Views/layouts/main.php) | Kerangka HTML, metadata, stylesheet, serta tempat header, konten, dan footer. |
| [pages/home.php](shopease/app/Views/pages/home.php) | Hero, pencarian, kategori, dan perulangan kartu produk. |
| [pages/about.php](shopease/app/Views/pages/about.php) | Pengenalan ShopEase dan keterangan tahap demonstrasi. |
| `app/Views/partials/` | Header dan footer yang digunakan bersama. |
| `public/assets/` | Bootstrap CSS, stylesheet aplikasi, dan ilustrasi SVG lokal. |
| `scripts/` | Helper Windows dan script pemeriksaan browser/screenshot. |

### Kebutuhan dan Cara Menjalankan

- PHP **8.2+**, Composer 2, serta ekstensi **intl** dan **mbstring**.
- Browser modern untuk membuka aplikasi.
- Folder `writable/` dapat ditulis oleh PHP.
- Node.js 22+ dan Google Chrome hanya diperlukan untuk mengambil ulang screenshot.

Jalankan dari root repositori menggunakan PowerShell:

```powershell
cd "10. MVC dan Routing CI/shopease"
composer install
Copy-Item .env.example .env
php spark serve --host 127.0.0.1 --port 8091
```

Pada Linux/macOS, ganti `Copy-Item .env.example .env` dengan `cp .env.example .env`. Penyalinan `.env` hanya diperlukan pada instalasi pertama. Untuk menjalankan ulang, cukup jalankan perintah server di atas.

Buka **http://127.0.0.1:8091** dan hentikan server dengan `Ctrl+C`. Jika mengganti port, sesuaikan juga `app.baseURL` pada `.env`. Landing page ini tidak membutuhkan MySQL, migrasi, seeder, atau akun demo. Bootstrap dan gambar sudah tersedia lokal; Composer memerlukan akses paket saat instalasi pertama.

Alternatif Windows jika PHP belum masuk PATH, dari folder `shopease/`:

```powershell
.\scripts\dev.cmd install
.\scripts\dev.cmd serve
```

PHP dan Composer tetap perlu dipasang. Helper mencari PHP pada PATH atau lokasi XAMPP yang dikenali, lalu menyiapkan konfigurasi ekstensi lokal di `writable/runtime/php.ini`. Gunakan argumen `-PhpPath` sesuai lokasi executable PHP pada komputer yang dipakai jika perlu. Helper tidak mengubah konfigurasi PHP global.

### Penerapan Routing

Route pada [app/Config/Routes.php](shopease/app/Config/Routes.php):

```php
$routes->setAutoRoute(false);
$routes->get('/', 'HomeController::index');
$routes->get('kategori/(:segment)', 'HomeController::category/$1');
$routes->get('tentang', 'PageController::about');
```

| Method | URL | Tujuan | Contoh hasil |
| --- | --- | --- | --- |
| GET | `/` | `HomeController::index()` | Landing page dengan enam produk contoh. |
| GET | `/kategori/{slug}` | `HomeController::category($slug)` | `/kategori/elektronik` menampilkan dua produk elektronik. |
| GET | `/tentang` | `PageController::about()` | Halaman tentang dengan layout yang sama. |

`(:segment)` menangkap satu bagian URL. Pada `/kategori/elektronik`, nilai `elektronik` diteruskan sebagai `$slug`. Controller memeriksa apakah slug terdaftar; kategori yang tidak dikenal menghasilkan HTTP **404**. Auto-routing dinonaktifkan sehingga method controller tidak otomatis menjadi endpoint publik.

### Penerapan Controller

Controller menjadi penghubung antara request dan view. Contoh method lengkap pada [PageController.php](shopease/app/Controllers/PageController.php):

```php
public function about(): string
{
    return view('pages/about', [
        'title' => 'Tentang ShopEase',
        'nav' => 'about',
    ]);
}
```

Saat browser meminta `/tentang`, route memilih method ini. Controller mengirim `title` untuk judul halaman dan `nav` untuk menandai navigasi aktif, lalu CodeIgniter merender view `pages/about.php`.

Untuk halaman kategori, berikut method lengkap dari [HomeController.php](shopease/app/Controllers/HomeController.php):

```php
public function category(string $slug): string
{
    if (!isset(self::CATEGORIES[$slug])) {
        throw PageNotFoundException::forPageNotFound();
    }
    return $this->landing($slug);
}
```

Method privat `landing()` membaca query `q`, menyaring array contoh berdasarkan kategori/nama, kemudian mengirim `products`, `categories`, `activeCategory`, `keyword`, `title`, dan `nav` ke view. Karena method ini privat dan route ditetapkan eksplisit, ia hanya digunakan sebagai proses internal controller.

Contoh **`/kategori/elektronik?q=headphone`** melewati route kategori yang sama. Slug memilih Elektronik, sedangkan `$this->request->getGet('q')` membaca kata `headphone`. Controller menampilkan satu hasil. Query string bukan route tambahan dan tidak menjalankan query database.

### Penerapan View dan Layout

[pages/home.php](shopease/app/Views/pages/home.php) dan [pages/about.php](shopease/app/Views/pages/about.php) mewarisi layout yang sama:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<!-- Isi halaman masing-masing -->
<?= $this->endSection() ?>
```

Cuplikan di atas disederhanakan untuk menunjukkan struktur pewarisan view. [layouts/main.php](shopease/app/Views/layouts/main.php) menempatkan kontennya di antara partial header dan footer:

```php
<?= $this->include('partials/header') ?>
<main id="main"><?= $this->renderSection('content') ?></main>
<?= $this->include('partials/footer') ?>
```

View menggunakan perulangan `$products` untuk kartu etalase dan `esc()` saat menampilkan nama produk atau input pencarian. `site_url()` membentuk tautan route, sedangkan `base_url()` membentuk URL stylesheet dan gambar. Dengan layout bersama, perubahan header/footer cukup dilakukan pada partial terkait.

## 3. Fitur-Fitur yang Dibuat

### Landing Page ShopEase

- Logo, navigasi Beranda/Kategori/Tentang, dan tombol menuju pilihan produk.
- Hero **“Hal baik untuk setiap harimu.”** dengan ilustrasi lokal.
- Enam kartu produk contoh berisi ilustrasi, nama, kategori, dan harga contoh.
- Kategori Elektronik, Alat Tulis, Lifestyle, dan Dekorasi.
- Banner pengenalan ShopEase dan footer dengan keterangan etalase contoh.

### Navigasi dan Pencarian Dasar

- Klik kategori membuka route `/kategori/{slug}` yang diproses server.
- Pencarian nama produk melalui form GET; dapat digabung dengan route kategori.
- Contoh `/?q=keyboard` menampilkan satu produk; `/kategori/elektronik` menampilkan dua produk.
- Kondisi hasil kosong menyediakan tautan kembali ke semua pilihan.
- Halaman tentang membuka route dan view terpisah dengan header/footer yang konsisten.

Pencarian dan kategori digunakan sebagai contoh pengolahan request di controller. Tidak dibuat sorting, pagination, detail produk, atau pengolahan transaksi pada tahap ini.

### Tampilan Desktop dan Aksesibilitas

- Hero dua kolom dengan teks pengenalan dan ilustrasi ShopEase.
- Grid produk tiga kolom pada desktop.
- Label pencarian, alt text ilustrasi, status navigasi aktif, tautan lewati navigasi, dan indikator fokus keyboard.
- Navigasi dan pencarian tetap berfungsi tanpa JavaScript aplikasi.

### Pemeriksaan Hasil

Pemeriksaan dilakukan pada aplikasi yang benar-benar dijalankan:

| Pemeriksaan | Hasil |
| --- | --- |
| Beranda, kategori Elektronik, dan halaman tentang | Berhasil dirender melalui route/controller terkait. |
| Pencarian keyword dan gabungan kategori/keyword | Jumlah produk contoh sesuai. |
| Kata kunci tanpa hasil | Menampilkan pesan hasil kosong. |
| Input berupa markup | Ditampilkan dengan escaping. |
| Route/kategori tidak dikenal | HTTP 404. |
| Route login, registrasi, dan keranjang | HTTP 404 karena belum dibuat pada tugas ini. |
| Chrome desktop pada viewport 1440 × 1000 piksel | Beranda, kategori, dan halaman tentang ditampilkan dengan aset lokal. |

Daftar route dapat diperiksa melalui `php spark routes`. Script `node scripts/screenshots.mjs` dari folder `shopease/` memeriksa halaman dan mengambil screenshot saat server aktif. Script membutuhkan Node.js 22+ serta Chrome; lokasi executable Chrome dapat diberikan sebagai argumen. Tidak ada penyimpanan data atau transaksi dalam pemeriksaan ini. Browser Firefox belum diuji.

## 4. Snapshot / Screenshot Halaman

Screenshot diambil dari aplikasi CodeIgniter pada Chrome dengan viewport desktop **1440 × 1000** piksel; tangkapan halaman penuh dapat lebih tinggi daripada viewport.

### Beranda Desktop

Header, hero, pencarian, kategori, enam produk contoh, banner tentang, dan footer.

![Landing page ShopEase pada desktop](screenshots/beranda-desktop.png)

### Route Kategori

URL `/kategori/elektronik` menampilkan dua produk sesuai parameter yang diterima controller.

![Hasil route kategori Elektronik](screenshots/kategori-elektronik.png)

### Halaman Tentang

URL `/tentang` menggunakan `PageController` dan view tersendiri, dengan layout yang sama seperti beranda.

![Halaman tentang ShopEase](screenshots/tentang.png)
