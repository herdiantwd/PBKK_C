# Pengenalan Code Igniter

## 1. Deskripsi Tugas

Tugas minggu 9 mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)** ini merupakan implementasi awal **CodeIgniter** melalui pembuatan toko online. Acuan tugas adalah [PBKK-2: Pengenalan Framework Code Igniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html), yang memperkenalkan pola **Model, View, Controller (MVC)** dan mencantumkan latihan **Membuat Toko Online**.

**Ruang Kerja** adalah toko perlengkapan meja kerja. Pengunjung dapat mencari produk, melihat detail, mengelola keranjang, mengisi data penerima, dan membuat pesanan simulasi yang tersimpan dalam database.

Implementasi memakai **CodeIgniter 4**, **PHP 8.2+**, **SQLite3**, serta **HTML dan CSS responsif**. Framework terpasang adalah **4.7.7**, dikunci dalam `composer.lock`. Referensi tahun 2019 digunakan sebagai acuan konsep MVC dan latihan; implementasi ini menggunakan CodeIgniter versi 4. SQLite dipilih agar demonstrasi tidak membutuhkan server MySQL terpisah. Seluruh ilustrasi SVG dan stylesheet tersedia secara lokal, tanpa CDN.

Aplikasi berfokus pada alur belanja pengunjung. Login, dashboard admin, CRUD produk melalui antarmuka, unggah gambar, pembayaran nyata, email otomatis, serta integrasi kurir belum termasuk implementasi awal ini. Checkout menyimpan pesanan dan mengurangi stok lokal, tetapi tidak memproses uang atau pengiriman.

### Fungsi CodeIgniter dalam Tugas Ini

CodeIgniter berfungsi sebagai **kerangka kerja backend PHP** yang mengatur proses sejak browser meminta halaman sampai server mengembalikan hasilnya. Pada toko ini, CodeIgniter mengarahkan URL ke controller, menyediakan akses database untuk model, merender view menjadi HTML, mengelola sesi keranjang, dan memvalidasi form checkout. HTML dan CSS mengatur tampilan, sedangkan SQLite menyimpan data yang diakses melalui fasilitas database CodeIgniter.

Pola **MVC** memisahkan tanggung jawab aplikasi: **Model** menangani data produk dan pesanan, **View** menyajikan halaman, sedangkan **Controller** menerima input pengunjung dan menghubungkan keduanya. Pemisahan ini membuat perubahan tampilan katalog dapat dilakukan tanpa mengubah proses penyimpanan pesanan.

| Fasilitas CodeIgniter | Penerapan dalam Ruang Kerja |
| --- | --- |
| Routing | Menghubungkan URL seperti `/produk/2` dengan method controller yang menampilkan detail produk. |
| Model dan Query Builder | Membaca, mencari, serta mengurutkan produk dari tabel `products`. |
| View dan layout | Menampilkan katalog, detail, keranjang, dan checkout dengan header serta footer bersama. |
| Session | Menyimpan jumlah barang dalam keranjang dan referensi pesanan milik pengunjung. |
| Validation dan filter CSRF | Memeriksa data penerima dan token keamanan sebelum form diproses. |
| Transaksi database | Menyimpan pesanan dan mengurangi stok sebagai satu kesatuan perubahan. |
| Migration, seeder, dan Spark CLI | Membuat tabel, mengisi produk contoh, dan menjalankan server pengembangan. |

Logika seperti batas jumlah pembelian, ongkir Rp15.000, dan gratis ongkir mulai Rp300.000 ditulis khusus untuk tugas ini. CodeIgniter menyediakan fasilitas untuk menjalankan logika tersebut; aturan toko tetap ditentukan oleh kode aplikasi.

## 2. Direktori Tugas

Lokasi tugas dari root repositori: **`9. Pengenalan Code Igniter/`**. Kode aplikasi ditempatkan dalam **`aplikasi/`**, sedangkan README dan screenshot dokumentasi berada di luar folder aplikasi. Path kode seperti `app/`, `public/`, dan `writable/` pada penjelasan berikut relatif terhadap folder `aplikasi/`.

```text
9. Pengenalan Code Igniter/
├── README.md                   # Dokumentasi tugas
├── screenshots/                # Gambar untuk dokumentasi
└── aplikasi/                   # Seluruh kode dan kebutuhan aplikasi
    ├── .env.example
    ├── .gitignore
    ├── composer.json
    ├── composer.lock
    ├── LICENSE
    ├── spark
    ├── app/
    │   ├── Config/             # Routing, database, sesi, dan filter
    │   ├── Controllers/Store.php
    │   ├── Models/             # ProductModel dan OrderModel
    │   ├── Libraries/Cart.php
    │   ├── Helpers/store_helper.php
    │   ├── Database/
    │   │   ├── Migrations/     # Skema database
    │   │   └── Seeds/ProductSeeder.php
    │   └── Views/store/        # Layout dan halaman toko
    ├── public/
    │   ├── index.php
    │   ├── .htaccess
    │   └── assets/             # CSS dan ilustrasi SVG lokal
    ├── scripts/
    │   ├── dev.cmd
    │   ├── dev.ps1
    │   └── screenshots.mjs
    ├── tests/smoke.py
    ├── writable/               # Database, sesi, cache, dan log lokal
    └── vendor/                 # Dibuat Composer, tidak masuk Git
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `app/Controllers/Store.php` | Menerima request, memvalidasi input, menghubungkan model dan view, serta mengatur redirect. |
| `app/Models/ProductModel.php` | Membaca, mencari, memfilter, dan mengurutkan katalog dari database. |
| `app/Models/OrderModel.php` | Menyimpan pesanan dan item serta memperbarui stok dalam transaksi database. |
| `app/Libraries/Cart.php` | Mengelola jumlah barang dalam sesi dan menghitung ringkasan belanja. |
| `app/Views/store/` | Layout, katalog, detail, keranjang, checkout, dan ringkasan pesanan. |
| `app/Config/Routes.php` | Mendefinisikan route GET dan POST secara eksplisit. |
| `app/Database/` | Migrasi skema dan delapan produk contoh. |
| `writable/store.sqlite` | Database lokal hasil migrasi; tidak dimasukkan Git. |
| `tests/smoke.py` | Pengujian integrasi HTTP dengan database sementara. |

### Kebutuhan dan Cara Menjalankan

- PHP **8.2+**, Composer 2, dan browser modern.
- Ekstensi PHP **intl**, **mbstring**, dan **sqlite3**. OpenSSL/cURL dan ZIP membantu pengunduhan dependency Composer.
- Folder `writable/` harus dapat ditulis oleh proses PHP.
- Python 3 diperlukan hanya untuk tes; Node.js 22+ dan Chrome hanya untuk mengambil ulang screenshot. Jalankan `node scripts/screenshots.mjs` dari folder `aplikasi/` ketika server aktif; gambar disimpan ke `../screenshots/`.

### Instalasi dan Menjalankan Aplikasi

Unduh atau clone repositori, lalu buka terminal pada direktori root repositori. Pastikan PHP dan Composer tersedia di PATH serta ekstensi yang dibutuhkan sudah aktif.

```powershell
cd "9. Pengenalan Code Igniter/aplikasi"
composer install
Copy-Item .env.example .env
php spark migrate
php spark db:seed ProductSeeder
php spark serve --host 127.0.0.1 --port 8089
```

Contoh di atas menggunakan PowerShell. Pada Linux atau macOS, ganti `Copy-Item .env.example .env` dengan `cp .env.example .env`; perintah Composer dan PHP tetap sama. Penyalinan `.env` hanya diperlukan saat instalasi pertama. Pertahankan konfigurasi yang sudah disesuaikan saat menjalankan ulang.

Migrasi membuat tabel database SQLite secara otomatis. Seeder mengisi delapan produk contoh dan aman dijalankan ulang: jika katalog sudah berisi produk, seeding dilewati tanpa mereset stok atau menghapus pesanan.

Buka **http://127.0.0.1:8089**. Hentikan server dengan `Ctrl+C`. Untuk menjalankan aplikasi kembali setelah instalasi, cukup jalankan perintah `php spark serve` di atas. Server Apache dan MySQL tidak diperlukan karena aplikasi menggunakan server pengembangan PHP dan SQLite.

### Alternatif untuk Windows / XAMPP

Tersedia helper untuk pengguna Windows. Setelah PHP dan Composer terpasang, jalankan perintah berikut dari folder `9. Pengenalan Code Igniter/aplikasi/`:

```powershell
.\scripts\dev.cmd install
.\scripts\dev.cmd setup
.\scripts\dev.cmd serve
```

Helper mencari PHP di PATH atau lokasi instalasi XAMPP yang dikenali. Jika PHP tidak ditemukan, tambahkan argumen `-PhpPath` dengan path executable PHP sesuai lokasi instalasi pada komputer yang digunakan.

Perintah `install` memasang dependency melalui Composer, `setup` menyiapkan database dan produk contoh, sedangkan `serve` menjalankan server lokal. Helper juga menyiapkan `.env` jika belum ada dan konfigurasi PHP lokal di `writable/runtime/php.ini` tanpa mengubah konfigurasi global XAMPP.

Jika mengganti port server, sesuaikan juga `app.baseURL` dalam `.env` agar tautan dan redirect menuju port yang sama. Untuk menjalankan aplikasi melalui Apache, arahkan document root ke **`public/`**. Lihat [panduan menjalankan CodeIgniter](https://codeigniter.com/user_guide/installation/running.html) untuk konfigurasi server lainnya.

### Penerapan MVC dan Database

Alur katalog: browser mengirim `GET /` → route memanggil `Store::index()` → controller meminta data ke `ProductModel::catalog()` → model membaca tabel `products` → controller meneruskan data ke view `catalog.php` → layout menghasilkan HTML.

Alur checkout: form mengirim `POST /checkout` → filter memeriksa CSRF → controller memvalidasi penerima dan token checkout → `OrderModel::place()` memeriksa stok, menghitung harga, dan menyimpan transaksi → browser diarahkan ke ringkasan pesanan.

#### Contoh 1: Menampilkan Detail Produk dengan MVC

Saat pengunjung membuka **`/produk/2`**, route pada [app/Config/Routes.php](aplikasi/app/Config/Routes.php) meneruskan angka `2` sebagai argumen `$id` ke `Store::detail()`:

```php
$routes->get('produk/(:num)', 'Store::detail/$1');
```

Controller pada [app/Controllers/Store.php](aplikasi/app/Controllers/Store.php) meminta data melalui model, menangani produk yang tidak ditemukan, lalu meneruskan hasilnya ke view:

```php
public function detail(int $id)
{
    $product = (new ProductModel())->find($id);
    if (!$product) {
        throw PageNotFoundException::forPageNotFound();
    }
    return $this->page('detail', [
        'product' => $product,
        'title' => $product['name'],
    ]);
}
```

`ProductModel` mewarisi `CodeIgniter\Model` dan menetapkan `$table = 'products'`, sehingga method bawaan `find(2)` mencari produk berdasarkan primary key pada tabel tersebut. Method `page()` milik controller kemudian memanggil helper `view()` untuk merender `app/Views/store/detail.php` sekaligus menambahkan ringkasan keranjang.

View menampilkan data dengan escaping dari CodeIgniter, misalnya:

```php
<h1><?= esc($product['name']) ?></h1>
```

Hasilnya, pengunjung melihat detail **Lampu Meja Arc** dari database. Model mengambil data, controller menentukan respons, dan view menyajikan HTML.

#### Contoh 2: Mencari dan Mengurutkan Produk

Untuk URL **`/?q=K68&urut=termurah`**, controller membaca parameter melalui `$this->request->getGet()` lalu meneruskannya ke `ProductModel::catalog()`. Berikut potongan query pada [app/Models/ProductModel.php](aplikasi/app/Models/ProductModel.php):

```php
if ($keyword !== '') {
    $this->groupStart()
        ->like('name', $keyword)
        ->orLike('description', $keyword)
        ->groupEnd();
}
```

Query Builder CodeIgniter membentuk pencarian nama **atau** deskripsi yang mengandung kata kunci. Untuk pilihan `termurah`, model menambahkan `orderBy('price', 'ASC')`, kemudian `findAll()` mengambil hasilnya. Pada data awal, kata kunci `K68` menampilkan **Keyboard Mekanikal K68**.

#### Contoh 3: Menyimpan Keranjang melalui Session

Pada [app/Libraries/Cart.php](aplikasi/app/Libraries/Cart.php), data keranjang dibaca dan disimpan menggunakan layanan sesi CodeIgniter. Berikut dua baris yang dipakai pada method `set()`:

```php
$cart = $this->quantities();
// Setelah jumlah barang diubah pada array $cart:
session()->set('cart', $cart);
```

Method `quantities()` membaca `session()->get('cart')` dan mengembalikan array kosong jika belum ada keranjang. Array menyimpan pasangan ID produk dan jumlah, misalnya `[2 => 1, 3 => 2]` untuk satu lampu dan dua notebook. Dengan sesi, pilihan tersebut tetap tersedia ketika pengunjung berpindah dari detail ke keranjang atau checkout. Harga barang tetap dibaca dari database saat ringkasan dihitung.

#### Contoh 4: Memvalidasi dan Menyimpan Checkout

Pada `Store::placeOrder()`, aturan validasi mencakup nama minimal tiga karakter, format email, nomor telepon, serta alamat minimal sepuluh karakter. Controller memakai validator CodeIgniter dan mengembalikan form beserta pesan kesalahan jika input tidak valid:

```php
if (!$this->validateData($this->request->getPost(), $rules)) {
    return redirect()->to('/checkout')
        ->withInput()
        ->with('errors', $this->validator->getErrors());
}
```

Form POST menyertakan `csrf_field()`, dan filter `csrf` pada [app/Config/Filters.php](aplikasi/app/Config/Filters.php) memeriksa tokennya sebelum controller dijalankan. Token checkout tambahan dipakai aplikasi untuk mencegah form pesanan yang sama diproses ulang.

Setelah input lolos, [app/Models/OrderModel.php](aplikasi/app/Models/OrderModel.php) memakai `transBegin()`, `transCommit()`, dan `transRollback()` dari koneksi database CodeIgniter. Proses ini mencakup pemeriksaan stok, pengurangan stok, serta penyimpanan tabel `orders` dan `order_items`. Misalnya, ketika stok notebook berubah menjadi habis sebelum checkout, seluruh perubahan dibatalkan sehingga stok lampu yang diproses lebih dahulu tidak ikut berkurang dan pesanan tidak tersimpan sebagian.

#### Struktur Database dan Daftar Route

| Tabel | Data yang disimpan |
| --- | --- |
| `products` | Nama, kategori, deskripsi, harga, stok, aset, dan badge. |
| `orders` | Nomor pesanan, penerima, email, telepon, alamat, subtotal, ongkir, total, dan waktu. |
| `order_items` | Relasi pesanan dan produk, salinan nama serta harga saat checkout, dan jumlah. |

| Method | URL | Fungsi |
| --- | --- | --- |
| GET | `/` | Katalog, pencarian, filter, dan pengurutan. |
| GET | `/produk/{id}` | Detail produk. |
| GET | `/keranjang` | Keranjang dan ringkasan harga. |
| POST | `/keranjang/tambah/{id}` | Menambah produk. |
| POST | `/keranjang/ubah/{id}` | Mengubah jumlah. |
| POST | `/keranjang/hapus/{id}` | Menghapus produk. |
| GET / POST | `/checkout` | Form penerima / menyimpan pesanan. |
| GET | `/pesanan/{referensi}` | Ringkasan pesanan milik sesi browser saat ini. |

## 3. Fitur-Fitur yang Dibuat

### Header, Hero, dan Identitas Toko

- Identitas **Ruang Kerja** dengan warna hijau dan ilustrasi perlengkapan meja.
- Navigasi koleksi, tentang toko, dan keranjang dengan jumlah barang.
- Hero **“Teman baik untuk meja kerjamu.”** dan tombol menuju katalog.
- Informasi gratis ongkir mulai Rp300.000.

### Katalog, Pencarian, dan Kategori

- Delapan produk contoh dengan gambar lokal, nama, kategori, harga Rupiah, dan stok database.
- Kategori Elektronik, Alat Tulis, Lifestyle, dan Dekorasi.
- Pencarian nama/deskripsi, filter kategori, serta urutan pilihan awal, harga terendah, harga tertinggi, atau nama A–Z.
- Semua filter bisa digabungkan; klik **Cari** atau **Terapkan** setelah mengubah pilihan.
- Jumlah hasil, badge, penanda stok habis, serta pesan hasil kosong dan reset pencarian.

### Detail Produk

- Gambar, deskripsi, kategori, harga, dan stok terbaru.
- Input jumlah 1–99, dibatasi stok tersedia.
- Tombol tambah dinonaktifkan saat stok habis; server juga menolak pembelian produk habis.
- Produk yang tidak ditemukan menghasilkan HTTP 404.

### Keranjang Belanja

- Keranjang tersimpan dalam sesi browser dan tetap ada saat berpindah halaman.
- Tambah produk, ubah jumlah melalui **Simpan**, dan hapus item.
- Harga satuan, subtotal item, ongkir, dan total dihitung di server.
- Ongkir **Rp15.000** untuk subtotal di bawah Rp300.000; **gratis** mulai Rp300.000.
- Peringatan jika jumlah melebihi stok yang berubah.
- Keranjang kosong menampilkan tautan ke koleksi dan tidak dapat checkout.

Contoh: 1 **Lampu Meja Arc** (Rp189.000) + 2 **Notebook Daily Notes** (2 × Rp59.000) menghasilkan total **Rp307.000**, termasuk gratis ongkir. Satu notebook saja menghasilkan total **Rp74.000**, termasuk ongkir Rp15.000.

### Checkout dan Ringkasan Pesanan

- Form nama, email, telepon, dan alamat dengan validasi browser serta server.
- Input tidak valid menampilkan pesan dan mempertahankan data form.
- Nomor pesanan acak, penerima, rincian produk, subtotal, ongkir, total, dan waktu tersimpan dalam SQLite.
- Harga dan stok dibaca ulang dari database saat checkout; harga dari browser tidak dipercaya.
- Stok dan pesanan diperbarui dalam satu transaksi. Kegagalan membatalkan seluruh perubahan.
- Keranjang dikosongkan setelah berhasil; token checkout mencegah pemrosesan ulang form yang sama.
- Ringkasan hanya dapat dibuka dari sesi pembuatnya. Sesi lain mendapatkan HTTP 404.
- Status **Simulasi tersimpan**; tidak ada pembayaran atau pengiriman nyata.

### Responsivitas dan Perlindungan Dasar

- Katalog menyesuaikan desktop, tablet, dan ponsel; checkout menjadi satu kolom pada layar kecil.
- Label form, teks alternatif gambar, tautan lewati navigasi, dan indikator fokus keyboard.
- CSRF berbasis sesi pada form POST, escaping output, serta query builder untuk pencarian.
- Route eksplisit dengan auto-routing dinonaktifkan.
- Fungsi utama dapat digunakan tanpa JavaScript.


## 4. Snapshot / Screenshot Halaman

Screenshot diambil langsung dari aplikasi CodeIgniter yang berjalan di Chrome dengan produk hasil seeding. Tinggi gambar mengikuti panjang halaman.

### Tampilan Katalog

Viewport 1440 × 1000 piksel; halaman penuh mencakup hero, pencarian, katalog, informasi toko, dan footer.

![Katalog Ruang Kerja pada desktop](screenshots/desktop.png)


### Detail Produk

Detail Lampu Meja Arc dengan harga, stok, dan form tambah ke keranjang.

![Halaman detail produk](screenshots/detail.png)

### Keranjang Belanja

Contoh 1 lampu dan 2 notebook, total Rp307.000 dengan gratis ongkir.

![Keranjang belanja](screenshots/keranjang.png)

### Checkout

Form penerima dan ringkasan sebelum membuat pesanan simulasi.

![Form checkout](screenshots/checkout.png)
