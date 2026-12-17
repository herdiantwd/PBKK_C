# Pengenalan Laravel: Halo Bro

## 1. Deskripsi Tugas

Tugas minggu 13 mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)** ini memperkenalkan alur dasar Laravel melalui pembuatan halaman web sederhana. Acuan tugas adalah artikel [Halo Bro: Membuat Halaman Web Pertama Dengan Laravel](https://id-laravel.com/post/halo-bro-membuat-halaman-web-pertama-dengan-laravel/).

Aplikasi **Halo Bro** mendemonstrasikan tiga bagian dasar aplikasi Laravel:

- route `/halo` mengembalikan teks sederhana secara langsung;
- route `/halo-juga` meneruskan request ke `SiteController`;
- method controller merender view HTML yang terpisah dari logika request.

Artikel rujukan ditulis untuk Laravel 4 dan menggunakan `app/routes.php`. Implementasi ini mengikuti konsep yang sama pada struktur Laravel modern, yaitu `routes/web.php`, `app/Http/Controllers/`, dan `resources/views/`. Versi dependency ditetapkan pada Laravel **^12.0** dengan PHP **^8.2**.

Implementasi hanya mencakup halaman statis untuk pembelajaran routing, controller, dan view. Tidak ada database, autentikasi, form, API, atau transaksi di dalam tugas ini.

### Fungsi Laravel dalam Tugas Ini

Laravel menyediakan router untuk mencocokkan URL dengan aksi, controller untuk menerima request dan menentukan respons, serta Blade view untuk menyusun HTML. Kalimat “Halo, bro” dan tampilan halaman ditulis sebagai logika aplikasi tugas; Laravel menyediakan mekanisme untuk menghubungkan ketiganya.

## 2. Direktori Tugas

Lokasi tugas dari root repositori adalah **`13. Pengenalan Laravel/`**. Seluruh path kode pada bagian berikut relatif terhadap folder kode aplikasi **`halo-bro/`**.

```text
13. Pengenalan Laravel/
├── README.md
├── screenshots/
└── halo-bro/
    ├── .env.example
    ├── .gitignore
    ├── composer.json
    ├── app/
    │   └── Http/Controllers/SiteController.php
    ├── public/
    │   └── css/app.css
    ├── resources/views/
    │   ├── halo-juga.blade.php
    │   └── layouts/app.blade.php
    └── routes/web.php
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `halo-bro/routes/web.php` | Mendefinisikan route `/halo` dan `/halo-juga`. |
| `halo-bro/app/Http/Controllers/SiteController.php` | Menghubungkan route `/halo-juga` dengan view. |
| `halo-bro/resources/views/halo-juga.blade.php` | Isi halaman HTML “Halo juga, bro”. |
| `halo-bro/resources/views/layouts/app.blade.php` | Kerangka HTML dan navigasi sederhana. |
| `halo-bro/public/css/app.css` | Gaya visual halaman pada desktop. |
| `halo-bro/composer.json` | Dependency Laravel dan batas versi PHP. |
| `screenshots/` | Tempat screenshot hasil aplikasi jika sudah dijalankan. |

### Kebutuhan dan Cara Menjalankan

Kebutuhan menjalankan aplikasi:

- PHP 8.2 atau lebih baru;
- Composer 2;
- browser modern.

Database dan Node.js tidak diperlukan untuk implementasi ini. Setelah Composer terpasang, buka PowerShell pada root repositori lalu jalankan:

```powershell
cd "13. Pengenalan Laravel/halo-bro"
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Buka [http://127.0.0.1:8000/halo](http://127.0.0.1:8000/halo) untuk route teks atau [http://127.0.0.1:8000/halo-juga](http://127.0.0.1:8000/halo-juga) untuk halaman berbasis controller dan view. Hentikan server dengan `Ctrl+C`. Setelah instalasi pertama, server dapat dijalankan kembali dengan `php artisan serve --host=127.0.0.1 --port=8000`.

### Penerapan Routing, Controller, dan View

Alur halaman `/halo-juga` adalah: browser mengirim request → route memanggil `SiteController@haloJuga` → controller mengembalikan view `halo-juga` → Blade menyusun dokumen HTML → browser menampilkan “Halo juga, bro”.

Route langsung pada [routes/web.php](halo-bro/routes/web.php) menunjukkan perbedaan dua pendekatan:

```php
Route::get('/halo', function () {
    return 'Halo, bro';
});

Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
```

Route pertama mengembalikan string tanpa controller. Route kedua memakai controller agar logika request terpisah dari tampilan. Implementasi controller pada [SiteController.php](halo-bro/app/Http/Controllers/SiteController.php) adalah:

```php
public function haloJuga(): View
{
    return view('halo-juga');
}
```

View [halo-juga.blade.php](halo-bro/resources/views/halo-juga.blade.php) memakai layout Blade sehingga struktur HTML tetap rapi dan stylesheet tidak bercampur dengan controller. Contoh di atas adalah potongan inti; kode lengkap tersedia pada berkas yang ditautkan.

## 3. Fitur-Fitur yang Dibuat

### Route `/halo`

Route ini menampilkan teks **“Halo, bro”** secara langsung sebagai respons HTTP. Fitur ini memperagakan pemetaan URL ke closure tanpa controller.

### Route `/halo-juga`

Route ini menampilkan halaman HTML dengan judul, navigasi, kartu pesan, dan penjelasan singkat. Request diproses oleh `SiteController`, kemudian controller merender view Blade.

### Tampilan Halaman

Halaman menggunakan markup HTML semantik, kontras warna yang jelas, fokus keyboard, dan layout desktop dengan lebar konten terpusat. Tidak ada data dinamis atau penyimpanan backend; seluruh isi merupakan contoh statis untuk latihan Laravel.

### Pemeriksaan

Source diperiksa secara manual untuk memastikan route, namespace controller, nama view, path stylesheet, dan perintah menjalankan konsisten. Aplikasi belum dijalankan di lingkungan ini karena Composer belum tersedia, sehingga status HTTP dan screenshot belum diverifikasi.

## 4. Snapshot / Screenshot Halaman

### Halaman Halo Bro
![Halaman Halo Bro](screenshots/halo.png)

### Halaman Halo Juga, Bro
![Halaman Halo Bro](screenshots/halo-bro.png)
