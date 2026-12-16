# CRUD CodeIgniter — Data Karyawan ShopEase

## 1. Deskripsi Tugas

Tugas minggu 12 **Pemrograman Berbasis Kerangka Kerja (PBKK)** mengembangkan fondasi ShopEase dari tahap MVC/routing dan autentikasi menjadi **CRUD data karyawan**. Deskripsi tugas:

> Membuat Model untuk menyimpan data karyawan.

Implementasi menambahkan **`EmployeeModel`**, tabel `employees`, controller, dan halaman administrator untuk **Create, Read, Update, Delete**. Data yang dikelola adalah kode karyawan, nama, email, jabatan, telepon opsional, dan status kepegawaian.


| Tahap | Fondasi yang digunakan |
| --- | --- |
| [Minggu 10 — MVC dan Routing](../10.%20MVC%20dan%20Routing%20CI/README.md) | Landing page, route publik, controller, serta layout dan partial view. |
| [Minggu 11 — Model](../11.%20Model%20pada%20CI/README.md) | `UserModel`, registrasi, login/logout, sesi, dan filter role. |
| Minggu 12 — CRUD | `EmployeeModel`, tabel karyawan, daftar/detail, form tambah/ubah, dan konfirmasi hapus. |

Teknologi yang digunakan adalah **CodeIgniter 4.7.7**, **PHP 8.2+**, **MySQL/MariaDB**, dan **Bootstrap 5.3.3**. Dependency PHP dikunci dalam `composer.lock`; stylesheet dan ilustrasi tersedia lokal. Dokumentasi serta pemeriksaan tampilan berfokus pada desktop.

**Tambahan minggu ini terbatas pada data karyawan.** Landing page dan autentikasi digunakan kembali sebagai fondasi. Tidak dibuat CRUD kategori/produk, upload gambar, payroll, absensi, laporan, pengiriman, atau transaksi toko. Pencarian/pagination karyawan, ekspor, dan pemulihan data terhapus juga belum dibuat.

Data karyawan dan akun login dipisahkan: `employees` menyimpan informasi kepegawaian, sedangkan `users` menyimpan kredensial dan role. Menambahkan karyawan tidak membuat akun login; menonaktifkan atau menghapus karyawan tidak mengubah akun pengguna. Pemisahan ini menjaga cakupan tugas tetap pada CRUD satu jenis data.

## 2. Direktori Tugas

Lokasi dari root repositori: **`12. CRUD CI/`**. Kode berada dalam **`shopease/`**, sedangkan README, contoh dokumentasi, dan screenshot berada di luarnya. Path kode dalam penjelasan berikut relatif terhadap folder `shopease/`.

```text
12. CRUD CI/
├── README.md
├── screenshots/                # Screenshot desktop modul karyawan
└── shopease/
    ├── .env.example
    ├── .gitignore
    ├── composer.json
    ├── composer.lock
    ├── spark
    ├── app/
    │   ├── Config/Routes.php
    │   ├── Controllers/
    │   │   ├── HomeController.php
    │   │   ├── AuthController.php
    │   │   ├── AccountController.php
    │   │   └── EmployeeController.php
    │   ├── Models/
    │   │   ├── UserModel.php
    │   │   └── EmployeeModel.php
    │   ├── Filters/AuthFilter.php
    │   ├── Database/
    │   │   ├── Migrations/      # Tabel users dan employees
    │   │   └── Seeds/           # Akun role dan karyawan contoh
    │   └── Views/
    │       ├── pages/          # Landing page dari tahap sebelumnya
    │       ├── auth/
    │       ├── account/
    │       └── employees/
    │           ├── shell.php
    │           ├── index.php
    │           ├── form.php
    │           ├── show.php
    │           └── delete.php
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
| [EmployeeModel.php](shopease/app/Models/EmployeeModel.php) | Kolom yang boleh disimpan, validasi, normalisasi, serta operasi insert/update karyawan. |
| [EmployeeController.php](shopease/app/Controllers/EmployeeController.php) | Memproses request daftar, detail, tambah, ubah, konfirmasi, dan hapus. |
| [CreateEmployees.php](shopease/app/Database/Migrations/2026-12-12-000002_CreateEmployees.php) | Membuat tabel karyawan, primary key, serta unique index kode dan email. |
| [EmployeeSeeder.php](shopease/app/Database/Seeds/EmployeeSeeder.php) | Mengisi tiga karyawan contoh jika tabel masih kosong. |
| [Routes.php](shopease/app/Config/Routes.php) | Mengelompokkan route karyawan dengan filter `auth:admin`. |
| [AuthFilter.php](shopease/app/Filters/AuthFilter.php) | Memeriksa sesi, status aktif akun, dan role administrator. |
| [index.php](shopease/app/Views/employees/index.php) | Daftar karyawan dan tautan Detail/Ubah/Hapus. |
| [form.php](shopease/app/Views/employees/form.php) | Form bersama untuk Create dan Update. |
| [show.php](shopease/app/Views/employees/show.php) | Data lengkap karyawan dan waktu pencatatan/perubahan. |
| [delete.php](shopease/app/Views/employees/delete.php) | Konfirmasi sebelum penghapusan permanen melalui POST. |
| `tests/` | Tes HTTP pada database sementara dan tes Model pada MySQL/MariaDB. |

### Kebutuhan dan Instalasi

- PHP **8.2+**, Composer 2, ekstensi **intl**, **mbstring**, dan **mysqli**.
- MySQL/MariaDB aktif serta akun database yang memiliki izin membuat tabel pada database aplikasi.
- Folder `writable/` dapat ditulis oleh PHP.
- Python 3 dan ekstensi **sqlite3** hanya diperlukan untuk tes HTTP otomatis; SQLite juga tersedia sebagai alternatif demonstrasi lokal.
- Node.js 22+ dan Chrome hanya diperlukan untuk mengambil ulang screenshot.

Dari root repositori, gunakan PowerShell:

```powershell
cd "12. CRUD CI/shopease"
composer install
Copy-Item .env.example .env
```

Pada Linux/macOS gunakan `cp .env.example .env`. Penyalinan `.env` dilakukan saat instalasi pertama; pertahankan konfigurasi yang sudah disesuaikan saat menjalankan ulang.

Buat database melalui klien MySQL/phpMyAdmin:

```sql
CREATE DATABASE db_shopease_12
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan koneksi `database.default.*` pada `.env`. Database tugas 12 diberi nama terpisah agar data tugas 11 tidak berubah. Folder ini dapat dijalankan sendiri tanpa memerlukan kode atau dependency dari folder tugas sebelumnya.

Isi **`shopease.demoPassword`** di `.env` dengan password pilihan sendiri sepanjang 8–72 byte untuk menyiapkan akun administrator demonstrasi. Password pribadi tidak perlu dimasukkan ke README atau Git. Kemudian jalankan:

```powershell
php spark migrate
php spark db:seed DemoUserSeeder
php spark db:seed EmployeeSeeder
php spark serve --host 127.0.0.1 --port 8092
```

Buka **http://127.0.0.1:8092**. Pilih **Masuk**, gunakan email **`admin@shopease.test`** dan password yang ditentukan saat seeding. Dari halaman akun, pilih **Kelola data karyawan**, atau buka **`/admin/karyawan`** langsung setelah login.

Hentikan server dengan `Ctrl+C`. Untuk menjalankan ulang, cukup jalankan perintah `php spark serve` di atas. Jika port berubah, sesuaikan juga `app.baseURL` pada `.env`.

Seeder pengguna membuat `customer@shopease.test`, `admin@shopease.test`, dan `operator@shopease.test`. Jika password demo kosong, seeder pengguna dilewati sehingga akun administrator belum tersedia. Registrasi publik tetap hanya membuat customer. Seeder tidak mengganti akun yang sudah ada; mengganti nilai konfigurasi setelah seeding tidak mengganti password akun lama. Seeder karyawan dilewati jika tabel sudah berisi data, tanpa mereset perubahan pengguna.

### Helper Windows dan Alternatif SQLite

Jika PHP belum masuk PATH, jalankan dari folder `shopease/`:

```powershell
.\scripts\dev.cmd install
.\scripts\dev.cmd setup
.\scripts\dev.cmd serve
```

Helper mencari PHP pada PATH/lokasi XAMPP yang dikenali dan menyiapkan konfigurasi lokal `writable/runtime/php.ini`. Argumen `-PhpPath` dapat digunakan sesuai lokasi executable PHP. PHP, Composer, database, dan konfigurasi `.env` tetap harus disiapkan; helper tidak mengubah konfigurasi PHP global atau menyalakan MySQL. `setup` menjalankan migrasi serta kedua seeder.

Untuk demonstrasi tanpa server MySQL, aktifkan ekstensi SQLite3 dan ganti pengaturan berikut dalam `.env`:

```ini
database.default.DBDriver = SQLite3
database.default.database = shopease_12.sqlite
database.default.password = ''
```

Lanjutkan migrasi, seeder, dan server seperti sebelumnya. File database berada di `writable/shopease_12.sqlite`. Pilihan database ini terpisah dari MySQL sehingga data tidak otomatis berpindah antar-driver.

### Penerapan Model Penyimpanan Karyawan

Konfigurasi berikut merupakan cuplikan dari [EmployeeModel.php](shopease/app/Models/EmployeeModel.php):

```php
protected $table = 'employees';
protected $primaryKey = 'id';
protected $returnType = 'array';
protected $useTimestamps = true;
protected $allowedFields = [
    'employee_code', 'name', 'email', 'position', 'phone', 'status',
];
```

`$table` menentukan tabel penyimpanan, `$allowedFields` membatasi kolom yang dapat diubah, dan `$useTimestamps` mengisi `created_at`/`updated_at`. Method `saveEmployee()` mengambil hanya keenam field tersebut, memangkas spasi, mengubah kode menjadi huruf besar dan email menjadi huruf kecil, lalu memanggil `insert()` atau `update()`.

Cuplikan akhir method tersebut, setelah normalisasi:

```php
if ($id !== null) {
    $data['id'] = $id;
    return $this->update($id, $data);
}
return $this->insert($data);
```

ID untuk Update berasal dari route yang diperiksa controller, bukan ID kiriman form. ID dimasukkan dalam data validasi untuk aturan seperti **`is_unique[employees.email,id,{id}]`**, sehingga email milik karyawan yang sedang diubah tetap diperbolehkan. Setelah validasi, perlindungan field Model mencegah perubahan primary key maupun timestamps dari input pengguna.

Contoh: kode **` se-004 `** dan email **` BIMA@EXAMPLE.TEST `** disimpan sebagai **`SE-004`** dan **`bima@example.test`**. Pendaftaran data karyawan lain dengan kode/email yang sama ditolak oleh validasi; unique index database juga menjaga keunikannya.

### Alur CRUD yang Diterapkan

| Operasi | Controller dan Model | Hasil |
| --- | --- | --- |
| **Create** | `store()` → `persist()` → `saveEmployee()` → `insert()` | Karyawan baru tersimpan dan browser menuju detail dengan pesan berhasil. |
| **Read** | `index()` → `orderBy()->findAll()`; `show()` → `find($id)` | Daftar karyawan dan detail data dari database. |
| **Update** | `update($id)` memeriksa data, lalu `persist($id)` → `saveEmployee($input, $id)` → `update()` | Data yang sama diperbarui tanpa membuat baris baru. |
| **Delete** | `confirmDelete($id)` menampilkan konfirmasi; `delete($id)` → Model `delete()` | Baris dihapus permanen setelah POST; browser kembali ke daftar. |

Alur form: **view → route POST → filter admin/CSRF → controller → EmployeeModel → database → redirect → view hasil**. Jika validasi gagal, controller mengirim pesan dari `$model->errors()` dan mempertahankan isian form. Pola redirect setelah POST membantu mencegah form terkirim ulang hanya karena halaman hasil di-refresh.

Berikut method Read daftar, sesuai [EmployeeController.php](shopease/app/Controllers/EmployeeController.php):

```php
public function index(): string
{
    return view('employees/index', [
        'title' => 'Data karyawan',
        'employees' => (new EmployeeModel())
            ->orderBy('employee_code', 'ASC')->findAll(),
    ]);
}
```

View `index.php` melakukan perulangan atas `$employees`; `form.php` dipakai bersama untuk tambah dan ubah. Form POST menyertakan `csrf_field()`. Output teks memakai `esc()`, termasuk nama dan email pada tabel, detail, serta halaman konfirmasi.

### Route Modul Karyawan

Seluruh route berikut memakai filter **`auth:admin`**. Pengunjung tanpa sesi diarahkan ke login; customer/operator mendapat **HTTP 403**, termasuk saat mencoba POST langsung.

| Method | URL | Fungsi |
| --- | --- | --- |
| GET | `/admin/karyawan` | Read daftar. |
| GET | `/admin/karyawan/tambah` | Form Create. |
| POST | `/admin/karyawan` | Menyimpan karyawan baru. |
| GET | `/admin/karyawan/{id}` | Read detail. |
| GET | `/admin/karyawan/{id}/ubah` | Form Update. |
| POST | `/admin/karyawan/{id}/ubah` | Menyimpan perubahan. |
| GET | `/admin/karyawan/{id}/hapus` | Konfirmasi, belum menghapus data. |
| POST | `/admin/karyawan/{id}/hapus` | Menghapus data. |

Kode routing berada di [Routes.php](shopease/app/Config/Routes.php). ID tidak ditemukan menghasilkan HTTP 404. Route beranda, kategori, tentang, registrasi, login, akun, serta logout tetap tersedia dari fondasi sebelumnya.

### Struktur Tabel `employees`

| Kolom | Aturan / kegunaan |
| --- | --- |
| `id` | Primary key otomatis. |
| `employee_code` | Unik, 3–20 karakter huruf besar/angka/tanda hubung. |
| `name` | Wajib, 3–100 karakter. |
| `email` | Wajib, format email valid, maksimal 150 karakter, unik. |
| `position` | Jabatan, wajib 2–80 karakter. |
| `phone` | Opsional; jika diisi, 8–20 karakter angka/simbol telepon yang diizinkan. |
| `status` | `active` atau `inactive`, ditampilkan sebagai Aktif/Nonaktif. |
| `created_at`, `updated_at` | Waktu otomatis dari Model. |

`employees` belum memiliki relasi ke `users` dan tidak menyimpan password. Penghapusan dilakukan permanen karena modul ini hanya menyimpan data karyawan mandiri dan belum terhubung ke transaksi lain.

## 3. Fitur-Fitur yang Dibuat

### Daftar dan Detail Karyawan — Read

- Daftar diurutkan berdasarkan kode karyawan.
- Tabel berisi kode, nama/email, jabatan, status, dan tindakan Detail/Ubah/Hapus.
- Detail menampilkan telepon dan timestamps selain data utama.
- Daftar kosong menampilkan pesan dan arahan menambahkan karyawan.

### Menambah Karyawan — Create

- Form kode, nama, email, jabatan, telepon opsional, dan status.
- Validasi server pada Model, dengan aturan dasar pada input browser.
- Kode/email dinormalisasi dan harus unik.
- Setelah tersimpan, halaman detail menampilkan pesan berhasil.

### Mengubah Karyawan — Update

- Form awal diisi data terbaru dari database.
- Kode/email milik data itu sendiri tetap diterima; nilai milik karyawan lain ditolak.
- Status dapat diubah Aktif/Nonaktif.
- Saat validasi gagal, isian tetap tersedia untuk diperbaiki.

### Menghapus Karyawan — Delete

- Tautan Hapus membuka konfirmasi dengan nama, kode, dan email karyawan.
- Membuka konfirmasi melalui GET tidak mengubah database.
- Tombol **Ya, hapus karyawan** mengirim POST dengan token CSRF.
- Tombol Batal kembali ke daftar. Penghapusan berhasil menampilkan pesan pada daftar.

### Tampilan Desktop dan Akses

- Navigasi administrasi menuju data karyawan, akun, dan beranda.
- Tabel serta form desktop dengan label, indikator fokus, dan pesan validasi yang dapat dibaca pembaca layar.
- Administrator menjadi satu-satunya role yang dapat membuka maupun mengubah modul karyawan.
- Nama karyawan yang mengandung markup ditampilkan sebagai teks melalui escaping.

### Pengujian

Tes HTTP memakai SQLite dan server sementara; data aplikasi utama tidak diubah. Dari folder `shopease/`, jalankan:

```powershell
.\scripts\dev.cmd test
```

Alternatif jika PHP beserta ekstensi sudah tersedia di PATH: `python tests/smoke.py`.

| Pemeriksaan | Hasil |
| --- | --- |
| Create, daftar/detail Read, Update, dan Delete melalui HTTP | Lulus; perubahan diperiksa pada database. |
| Format input, status tidak valid, kode/email duplikat | Ditolak dengan pesan validasi. |
| Update dengan kode/email sendiri dan percobaan mengganti ID | Update berjalan pada ID route; ID input diabaikan. |
| Field timestamps kiriman pengguna | Diabaikan; Model menentukan waktu. |
| GET konfirmasi hapus, pembatalan melalui navigasi | Tidak menghapus data. |
| CSRF dan akses operator pada Create/Delete | Ditolak. |
| ID tidak ditemukan dan data yang sudah dihapus | HTTP 404. |
| Daftar kosong serta markup pada nama | Pesan kosong dan escaping sesuai. |
| Regresi autentikasi dari tahap sebelumnya | Registrasi, login/logout, sesi, dan filter role lulus. |
| Model/migrasi pada MariaDB 10.4.32 terisolasi | CRUD, normalisasi, unique index, dan timestamps lulus. |
| Chrome desktop 1440 × 1000 piksel | Alur admin, form, validasi, detail, ubah, dan hapus lulus. |

Tes MySQL/MariaDB dapat dijalankan dengan `php tests/mysql.php` atau `scripts\dev.cmd test-mysql`. Tes membuat dan menghapus skema acak khusus pengujian sehingga membutuhkan akun dengan izin `CREATE DATABASE`/`DROP DATABASE`. Konfigurasi dapat diberikan melalui environment `SHOPEASE_TEST_MYSQL_HOST`, `SHOPEASE_TEST_MYSQL_PORT`, `SHOPEASE_TEST_MYSQL_USER`, dan `SHOPEASE_TEST_MYSQL_PASSWORD`. Tes tidak memakai `db_shopease_12` sebagai skema pengujian.

Tes HTTP/browser menggunakan SQLite, sementara tes Model/migrasi menggunakan MariaDB. Pengujian beban dan Firefox belum dilakukan.

## 4. Snapshot / Screenshot Halaman

Screenshot diambil langsung dari aplikasi pada Chrome desktop dengan viewport **1440 × 1000** piksel, database SQLite demonstrasi terpisah, dan akun administrator contoh. Tangkapan halaman penuh dapat lebih tinggi daripada viewport. Data contoh bukan data karyawan nyata.

### Daftar Karyawan

Read menampilkan tiga karyawan hasil seeding, dengan status dan tindakan pengelolaan.

![Daftar karyawan ShopEase](screenshots/karyawan-daftar.png)

### Form Tambah Karyawan

Form Create dengan enam field data karyawan.

![Form tambah karyawan](screenshots/karyawan-tambah.png)

### Validasi Penyimpanan

Respons server untuk kode, nama, email, jabatan, dan telepon yang tidak valid.

![Pesan validasi data karyawan](screenshots/karyawan-validasi.png)

### Detail Setelah Create

Data karyawan baru dibaca kembali dari database dan ditampilkan bersama pesan berhasil.

![Detail karyawan setelah ditambahkan](screenshots/karyawan-detail.png)

### Form Ubah Karyawan

Form Update berisi data tersimpan sebelum dilakukan perubahan nama, jabatan, dan status.

![Form ubah karyawan](screenshots/karyawan-ubah.png)

### Konfirmasi Hapus

Halaman memastikan identitas karyawan sebelum POST penghapusan.

![Konfirmasi penghapusan karyawan](screenshots/karyawan-konfirmasi-hapus.png)

### Daftar Setelah Delete

Pesan berhasil setelah data karyawan tambahan dihapus; tiga data contoh awal tetap tersedia.

![Daftar setelah karyawan dihapus](screenshots/karyawan-terhapus.png)

Untuk mengambil ulang screenshot, jalankan server dengan database demonstrasi, tentukan environment `SHOPEASE_SCREENSHOT_PASSWORD` dengan password admin yang digunakan, lalu jalankan `node scripts/screenshots.mjs` dari folder `shopease/`. Email default adalah `admin@shopease.test`, dapat diganti melalui `SHOPEASE_SCREENSHOT_EMAIL`. Script membuat satu karyawan contoh, mengubah lalu menghapusnya, dan menyimpan gambar ke `../screenshots/`. Node.js 22+ dan Chrome diperlukan; path executable Chrome dapat diberikan sebagai argumen.
