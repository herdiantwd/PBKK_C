# Model pada CodeIgniter — Login dan Registrasi ShopEase

## 1. Deskripsi Tugas

Tugas minggu 10 **Pemrograman Berbasis Kerangka Kerja (PBKK)** ini menerapkan **Model CodeIgniter 4** untuk fitur **registrasi dan login** pada ShopEase. Kebutuhan aplikasi mengacu pada [PRD ShopEase versi 1.0](PRD_ShopEase_CodeIgniter4.docx.pdf). Referensi materi tugas: [PBKK — Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html). Isi halaman referensi tersebut tidak dapat diakses saat pengerjaan; cakupan implementasi mengikuti permintaan tugas dan PRD lokal.

**ShopEase** merupakan konsep toko online dengan customer, administrator, dan operator. Pada tahap ini, pengguna dapat mendaftar sebagai customer, masuk, melihat profil akun, dan keluar. Akun administrator serta operator dapat membuka halaman khusus sesuai perannya. Halaman tersebut menunjukkan penerapan otorisasi; modul pengelolaan toko belum dibuat.

Implementasi memakai **CodeIgniter 4.7.7**, **PHP 8.2+**, **MySQL/MariaDB**, dan **Bootstrap 5.3.3**. Versi dependency PHP dikunci dalam `shopease/composer.lock`. Bootstrap CSS dan ilustrasi SVG tersedia lokal sehingga tampilan tidak membutuhkan CDN saat aplikasi digunakan.

### Fungsi CodeIgniter dan Model dalam Tugas Ini

CodeIgniter mengatur routing, request, validasi, rendering view, koneksi database, sesi, serta filter akses. **`UserModel` menjadi pusat pengelolaan data pengguna**, termasuk validasi registrasi, normalisasi email, penyimpanan akun, pencarian email, dan pemeriksaan kredensial.

Controller menerima input dan menentukan halaman tujuan, sementara view menampilkan form atau informasi akun. Query pengguna berada di Model sehingga proses login dan registrasi tidak bergantung pada bentuk tampilan form.

| Fasilitas | Penerapan pada ShopEase |
| --- | --- |
| `CodeIgniter\Model` | `UserModel` terhubung ke tabel `users` dan menggunakan `insert()`, `find()`, serta `update()`. |
| Query Builder | `findByEmail()` mencari pengguna melalui `where('email', ...)->first()`. |
| Model validation dan Validation service | Memeriksa field data pengguna serta input registrasi sebelum insert. |
| `$allowedFields` | Membatasi kolom yang dapat diisi melalui operasi Model. |
| `$useTimestamps` | Mengisi `created_at` dan `updated_at` secara otomatis. |
| Session | Menyimpan `user_id` setelah login dan mengganti ID sesi pada autentikasi berhasil. |
| Filter | Melindungi halaman akun dan membatasi halaman administrator/operator. |
| Migration dan seeder | Menyiapkan tabel `users` dan akun lintas-role untuk demonstrasi opsional. |

Hashing dilakukan menggunakan fungsi **PHP `password_hash()` dan `password_verify()`** yang dipanggil dalam Model. Aturan minimum password, normalisasi email, dan penetapan role customer merupakan logika aplikasi yang ditulis untuk tugas ini.

### Kesesuaian dengan PRD

| Kebutuhan PRD | Implementasi tugas minggu 10 |
| --- | --- |
| FR-001 / AC-01: registrasi customer | Form nama, email, password, dan konfirmasi; email unik; role customer ditetapkan server. |
| FR-002 / AC-02: login | Model memeriksa email, hash password, dan status aktif; controller membuat sesi. |
| FR-003 / AC-02: logout | POST dengan CSRF mengakhiri sesi; halaman privat kembali meminta login. |
| FR-004: role dan akses | Filter membaca akun dari database dan membatasi `/admin` serta `/operator`. |
| NFR-003 dan bagian 13: keamanan | Password berbentuk hash, validasi server, CSRF, escaping, dan pesan login generik. |
| Bagian 11: tabel pengguna | Kolom inti `users`, unique index email, dan timestamps. |

Cakupan ini merupakan fondasi autentikasi dari PRD, bukan implementasi seluruh ShopEase. Katalog, CRUD produk, keranjang, checkout, pembayaran, pengiriman, laporan, dan dashboard penjualan belum tersedia. Reset password, verifikasi email, dan login melalui penyedia eksternal juga belum dibuat.

## 2. Direktori Tugas

Lokasi tugas dari root repositori: **`10. Model pada CI/`**. Seluruh kode aplikasi berada dalam **`shopease/`**; README, PRD, dan screenshot berada di luarnya. Path kode pada penjelasan berikut relatif terhadap folder `shopease/`, kecuali disebutkan berbeda.

```text
10. Model pada CI/
├── README.md
├── PRD_ShopEase_CodeIgniter4.docx.pdf
├── screenshots/
│   ├── login-desktop.png
│   ├── register-desktop.png
│   ├── register-mobile.png
│   ├── validasi-register.png
│   ├── akun-desktop.png
│   ├── akun-mobile.png
│   └── akses-ditolak.png
└── shopease/
    ├── .env.example
    ├── .gitignore
    ├── composer.json
    ├── composer.lock
    ├── spark
    ├── app/
    │   ├── Config/
    │   ├── Controllers/
    │   │   ├── AuthController.php
    │   │   └── AccountController.php
    │   ├── Models/UserModel.php
    │   ├── Filters/AuthFilter.php
    │   ├── Database/
    │   │   ├── Migrations/
    │   │   └── Seeds/DemoUserSeeder.php
    │   └── Views/
    │       ├── auth/
    │       ├── account/
    │       ├── layout.php
    │       └── messages.php
    ├── public/assets/
    ├── scripts/
    ├── tests/
    │   ├── smoke.py
    │   └── mysql.php
    ├── writable/
    └── vendor/                 # Dibuat Composer; tidak masuk Git
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| [UserModel.php](shopease/app/Models/UserModel.php) | Validasi registrasi, normalisasi email, hashing, penyimpanan akun, dan pemeriksaan kredensial. |
| [AuthController.php](shopease/app/Controllers/AuthController.php) | Menampilkan form, memanggil Model, mengatur redirect, login session, dan logout. |
| [AccountController.php](shopease/app/Controllers/AccountController.php) | Mengambil profil melalui Model dan menampilkan halaman privat. |
| [AuthFilter.php](shopease/app/Filters/AuthFilter.php) | Memeriksa sesi, status aktif, dan role terbaru dari database. |
| [Routes.php](shopease/app/Config/Routes.php) | Memetakan method HTTP dan URL ke controller serta filter. |
| [CreateUsers.php](shopease/app/Database/Migrations/2026-12-10-000001_CreateUsers.php) | Membuat tabel `users` beserta unique index email. |
| [DemoUserSeeder.php](shopease/app/Database/Seeds/DemoUserSeeder.php) | Membuat akun customer, admin, dan operator secara opsional. |
| `app/Views/auth/` | Form login, registrasi, dan layout autentikasi. |
| `app/Views/account/` | Profil akun, halaman role, dan respons akses ditolak. |
| `public/assets/` | Bootstrap CSS, CSS aplikasi, JavaScript tampil/sembunyi password, dan SVG. |
| `tests/` | Tes integrasi HTTP dan tes Model pada MySQL/MariaDB. |

### Kebutuhan

- PHP **8.2+**, Composer 2, serta ekstensi **intl**, **mbstring**, dan **mysqli**.
- MySQL atau MariaDB aktif; akun database memiliki izin membuat tabel dalam database aplikasi.
- Folder `writable/` dapat ditulis oleh PHP.
- Ekstensi **sqlite3** dan Python 3 diperlukan untuk tes HTTP otomatis atau demonstrasi alternatif dengan SQLite.
- Node.js 22+ dan Google Chrome diperlukan hanya untuk mengambil ulang screenshot.

### Instalasi dan Menjalankan dengan MySQL

Contoh berikut menggunakan PowerShell, dimulai dari root repositori:

```powershell
cd "10. Model pada CI/shopease"
composer install
Copy-Item .env.example .env
```

Pada Linux/macOS, gunakan `cp .env.example .env`. Penyalinan dilakukan saat instalasi pertama; pertahankan konfigurasi yang sudah ada saat menjalankan ulang.

Buat database melalui klien MySQL atau phpMyAdmin:

```sql
CREATE DATABASE db_shopease
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `database.default.hostname`, `port`, `database`, `username`, dan `password` dalam `.env` dengan akun database pada lingkungan yang digunakan. Nilai `root` dengan password kosong dalam template adalah contoh konfigurasi lokal, bukan jaminan konfigurasi setiap instalasi. Jangan memasukkan `.env` pribadi ke Git.

Setelah koneksi sesuai:

```powershell
php spark migrate
php spark serve --host 127.0.0.1 --port 8090
```

Buka **http://127.0.0.1:8090**. Registrasi customer dapat dilakukan langsung tanpa seeder. Hentikan server dengan `Ctrl+C`; untuk menjalankan ulang cukup jalankan perintah server tersebut. Jika mengganti port, sesuaikan juga `app.baseURL` dalam `.env`.

### Helper Windows

Jika PHP belum tersedia di PATH, gunakan helper dari folder `shopease/`:

```powershell
.\scripts\dev.cmd install
.\scripts\dev.cmd setup
.\scripts\dev.cmd serve
```

PHP dan Composer harus sudah terpasang, serta koneksi database di `.env` sudah disesuaikan sebelum `setup`. Helper mencari PHP di PATH atau lokasi XAMPP yang dikenali; gunakan `-PhpPath` dengan lokasi executable PHP pada komputer yang digunakan jika perlu. Helper membuat konfigurasi PHP lokal di `writable/runtime/php.ini` dan tidak mengubah konfigurasi PHP global.

`setup` menjalankan migrasi dan seeder. Tanpa password demo, seeder dilewati dan pengguna tetap dapat mendaftar melalui form. Helper tidak menyalakan layanan MySQL atau membuat database aplikasi.

### Akun Role Demo — Opsional

Untuk mencoba halaman administrator dan operator, isi `shopease.demoPassword` dalam `.env` dengan password pilihan sendiri sepanjang 8–72 byte, kemudian jalankan:

```powershell
php spark db:seed DemoUserSeeder
```

| Email contoh | Role dalam database | Hak halaman |
| --- | --- | --- |
| `customer@shopease.test` | `customer` | `/akun` |
| `admin@shopease.test` | `admin` | `/akun`, `/admin` |
| `operator@shopease.test` | `operator` | `/akun`, `/operator` |

Password seluruh akun demo mengikuti nilai konfigurasi saat pertama dibuat. Seeder tidak mengubah akun yang sudah ada dan tidak dijalankan pada environment production. Mengubah konfigurasi setelah seeding tidak otomatis mengganti password akun lama. Akun admin/operator disediakan lewat seeder, bukan lewat pendaftaran publik.

### Alternatif Demonstrasi Lokal dengan SQLite

Database utama PRD tetap MySQL. Untuk mencoba modul autentikasi tanpa menyiapkan akun MySQL, aktifkan ekstensi `sqlite3` dan ganti konfigurasi berikut dalam `.env`:

```ini
database.default.DBDriver = SQLite3
database.default.database = shopease.sqlite
database.default.password = ''
```

Jalankan migrasi dan server seperti langkah sebelumnya. Nama file tanpa direktori akan ditempatkan oleh driver CodeIgniter di `writable/shopease.sqlite`. Database ini terpisah dari MySQL; akun yang dibuat pada satu database tidak otomatis tersedia pada database lain.

### Penerapan Model dalam Registrasi

Alurnya: **form → `AuthController::processRegister()` → `UserModel::registerCustomer()` → tabel `users` → redirect ke login**.

Konfigurasi dasar Model berikut merupakan cuplikan dari [UserModel.php](shopease/app/Models/UserModel.php); daftar field ditampilkan lengkap, sedangkan aturan validasi berada di bagian lain berkas yang sama:

```php
protected $table = 'users';
protected $primaryKey = 'id';
protected $returnType = 'array';
protected $useTimestamps = true;
protected $allowedFields = [
    'name', 'email', 'password_hash', 'role', 'phone', 'is_active',
];
```

`registerCustomer()` menormalisasi nama dan email, memvalidasi input, lalu melakukan insert. Cuplikan penyimpanan akun berikut diambil dari method tersebut:

```php
$id = $this->insert([
    'name' => $data['name'], 'email' => $data['email'],
    'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
    'role' => 'customer', 'is_active' => 1,
]);
```

Walaupun `role` termasuk `$allowedFields` agar seeder terpercaya dapat membuat akun lintas-role, method registrasi publik **menetapkan sendiri** nilainya menjadi `customer`. Input tambahan seperti `role=admin`, `is_active=0`, atau `id` tidak disalin ke data insert. Password mentah dan konfirmasinya tidak termasuk kolom penyimpanan.

Contoh: nama **Nadia Putri**, email **` NADIA@EXAMPLE.TEST `**, dan password yang valid menghasilkan akun aktif dengan email `nadia@example.test`. Registrasi berikutnya memakai email yang sama ditolak. Unique index database juga melindungi email ketika ada permintaan registrasi bersamaan.

### Penerapan Model dalam Login

Alurnya: **form → `AuthController::processLogin()` → `UserModel::authenticate()` → pencarian email dan verifikasi hash → sesi → `/akun`**.

Pencarian pengguna terpusat pada method Model:

```php
public function findByEmail(string $email): ?array
{
    return $this->where('email', self::normalizeEmail($email))->first();
}
```

`authenticate()` memanggil method tersebut, memeriksa password menggunakan `password_verify()`, dan menolak akun yang `is_active` bernilai `0`. Saat gagal, Model mengembalikan `null`; saat berhasil, Model mengembalikan data akun tanpa `password_hash`.

Controller kemudian menjalankan:

```php
session()->regenerate(true);
session()->set('user_id', (int) $user['id']);
return redirect()->to('/akun');
```

Sesi menyimpan ID pengguna; role dan status aktif dibaca ulang dari database oleh filter pada setiap akses privat. Dengan demikian, penonaktifan akun berlaku juga untuk sesi yang sudah login. Password tidak disimpan ke sesi atau ditampilkan pada profil.

### Tabel Pengguna dan Routing

| Kolom `users` | Fungsi |
| --- | --- |
| `id` | Primary key otomatis. |
| `name` | Nama, 3–100 karakter. |
| `email` | Email tervalidasi, dinormalisasi menjadi huruf kecil, maksimal 150 karakter, dan unik. |
| `password_hash` | Hasil bcrypt, bukan password mentah. |
| `role` | `customer`, `admin`, atau `operator`. |
| `phone` | Kolom opsional dari PRD; belum diisi melalui form registrasi. |
| `is_active` | Status akun; hanya akun aktif yang dapat masuk. |
| `created_at`, `updated_at` | Audit waktu otomatis melalui Model. |

| Method | Route | Akses / fungsi |
| --- | --- | --- |
| GET | `/` | Mengarahkan ke login. |
| GET / POST | `/register` | Form / proses registrasi customer. |
| GET / POST | `/login` | Form / proses autentikasi. |
| GET | `/akun` | Profil akun aktif yang sudah login. |
| GET | `/admin` | Halaman khusus administrator. |
| GET | `/operator` | Halaman khusus operator. |
| POST | `/logout` | Mengakhiri sesi dengan token CSRF. |

## 3. Fitur-Fitur yang Dibuat

### Registrasi Customer

- Nama, email, kata sandi, serta konfirmasi kata sandi.
- Nama minimal 3 karakter; kata sandi minimal 8 karakter dan maksimal 72 byte sesuai batas bcrypt yang digunakan.
- Validasi server untuk field wajib, format/keunikan email, dan kecocokan konfirmasi.
- Normalisasi email agar perbedaan kapitalisasi dan spasi luar tidak membuat akun ganda.
- Pesan kesalahan dalam Bahasa Indonesia; nama dan email dipertahankan ketika validasi gagal.
- Password dan konfirmasinya dikosongkan setelah gagal serta tidak disimpan dalam flashdata.
- Setelah berhasil, pengguna diarahkan ke login dengan pesan konfirmasi.

### Login, Sesi, dan Logout

- Login memakai email serta password yang diperiksa melalui Model.
- Pesan gagal yang sama untuk email tidak dikenal, password salah, dan akun nonaktif.
- ID sesi diganti setelah login berhasil untuk mencegah pemakaian ulang sesi sebelum autentikasi.
- Form login/register mengarahkan pengguna yang sudah masuk ke halaman akun.
- Logout memakai POST dan mengakhiri sesi. Akses berikutnya ke halaman privat meminta login kembali.

### Halaman Akun dan Pembatasan Role

- Menampilkan nama, email, jenis akun, status, dan tanggal bergabung dari database.
- Password atau hash tidak ditampilkan.
- Pengunjung tanpa sesi diarahkan ke login.
- Customer mendapat HTTP **403** jika membuka `/admin` atau `/operator` langsung.
- Administrator dan operator hanya mendapat akses halaman role masing-masing serta halaman akun bersama.
- Halaman privat memakai header `Cache-Control: no-store, private`.

### Tampilan dan Perlindungan Input

- Bootstrap lokal dengan tampilan dua panel pada desktop dan satu kolom pada ponsel.
- Label form, autocomplete, indikator fokus keyboard, tautan lewati navigasi, serta pesan error yang dapat dibaca pembaca layar.
- Tombol lihat/sembunyikan password; fungsi registrasi/login tetap berjalan tanpa JavaScript.
- CSRF pada form POST, escaping output, route eksplisit, dan validasi data sebelum penyimpanan.

### Pengujian yang Dilakukan

Tes HTTP dijalankan pada server dan SQLite sementara agar tidak mengubah database aplikasi. Dari folder `shopease/`:

```powershell
.\scripts\dev.cmd test
```

Jika PHP dan ekstensi sudah tersedia di PATH, dapat pula menjalankan `python tests/smoke.py`.

| Pemeriksaan | Hasil |
| --- | --- |
| Registrasi, normalisasi/duplikat email, validasi, timestamps, dan hashing | Lulus. |
| Manipulasi role/status/ID saat registrasi | Role tetap customer dan status aktif. |
| Kredensial salah/tidak dikenal, akun nonaktif, login dan logout | Lulus. |
| Regenerasi ID sesi dan pembatasan akses antar-role | Lulus. |
| CSRF, escaping markup, aset lokal, dan header no-store halaman akun | Lulus. |
| Model dan migrasi pada MariaDB 10.4.32 dalam server terisolasi | Lulus untuk insert, hash, timestamps, email unik, autentikasi, dan status aktif. |
| Chrome desktop/ponsel | Alur daftar → login → akun → 403 → logout serta tombol password lulus; login diperiksa hingga lebar 320 piksel. |

Tes Model MySQL/MariaDB tersedia melalui `php tests/mysql.php` atau `scripts\dev.cmd test-mysql`. Tes membuat dan menghapus **skema acak khusus pengujian**, sehingga akun pengujian memerlukan izin `CREATE DATABASE` dan `DROP DATABASE`. Atur environment `SHOPEASE_TEST_MYSQL_HOST`, `SHOPEASE_TEST_MYSQL_PORT`, `SHOPEASE_TEST_MYSQL_USER`, dan `SHOPEASE_TEST_MYSQL_PASSWORD` sesuai lingkungan; nilai default adalah host lokal, port 3306, user root, dan password kosong. Tes ini tidak memakai database `db_shopease` sebagai skema pengujian.

Pengujian HTTP dan browser menggunakan SQLite; kompatibilitas Model/migrasi diuji terpisah pada MariaDB. Firefox dan pengujian beban belum dilakukan.

## 4. Snapshot / Screenshot Halaman

Screenshot diambil langsung dari aplikasi CodeIgniter yang berjalan di Chrome, memakai database demonstrasi SQLite terpisah dan akun contoh. Viewport desktop **1440 × 1000** dan ponsel **390 × 844** piksel; gambar halaman penuh dapat lebih tinggi daripada viewport.

### Login

Form masuk dengan email, kata sandi, navigasi registrasi, dan tombol tampil/sembunyi password.

![Halaman login ShopEase pada desktop](screenshots/login-desktop.png)

### Registrasi

Form pendaftaran customer dengan empat input dan petunjuk batas password.

![Halaman registrasi ShopEase pada desktop](screenshots/register-desktop.png)

### Validasi Registrasi

Respons server ketika email salah format, nama terlalu pendek, password terlalu pendek, dan konfirmasinya berbeda.

![Pesan validasi registrasi](screenshots/validasi-register.png)

### Akun Setelah Login

Profil dibaca dari tabel `users` berdasarkan ID sesi, dengan role customer.

![Halaman akun customer setelah login](screenshots/akun-desktop.png)

### Akses Ditolak

Customer membuka halaman administrator dan menerima HTTP 403.

![Halaman akses ditolak untuk role customer](screenshots/akses-ditolak.png)

### Tampilan Ponsel

Form registrasi dan profil akun menyesuaikan lebar layar kecil.

![Halaman registrasi pada ponsel](screenshots/register-mobile.png)

![Halaman akun pada ponsel](screenshots/akun-mobile.png)

Untuk mengambil ulang screenshot saat server aktif, jalankan `node scripts/screenshots.mjs` dari folder `shopease/`. Node.js 22+ dan Chrome diperlukan. Path executable Chrome dapat diberikan sebagai argumen. Script membuat satu akun customer contoh baru dengan email acak, mencoba login dan logout, serta menyimpan gambar ke `../screenshots/`. Gunakan database demonstrasi untuk menjalankannya.
