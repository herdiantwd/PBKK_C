# Panduan Dokumentasi Tugas PBKK

Panduan ini berlaku untuk dokumentasi tugas di seluruh repositori. Gunakan [README tugas minggu 9](9.%20Pengenalan%20Code%20Igniter/README.md) sebagai acuan struktur, bahasa, dan kedalaman penjelasan. Sesuaikan isi dengan tugas yang dikerjakan; instruksi khusus pengguna tetap didahulukan.

## Bahasa dan Sasaran Pembaca

- Tulis dokumentasi dalam Bahasa Indonesia yang jelas dan layak dibaca publik di GitHub.
- Anggap pembaca belum mengikuti percakapan pengerjaan dan belum memiliki lingkungan pengembangan yang sama.
- Gunakan path relatif terhadap repositori atau folder aplikasi. Jangan mencantumkan direktori pribadi, nama akun komputer, lokasi instalasi milik pembuat, atau informasi internal sesi kerja.
- Gunakan contoh konfigurasi yang umum dan data contoh. Jangan menuliskan kredensial, token, atau isi `.env` pribadi.
- Pertahankan perubahan dokumentasi yang sudah dibuat pengguna. Hindari menulis ulang bagian yang tidak berkaitan dengan tugas saat ini.

## Penempatan Berkas

Untuk tugas baru berupa aplikasi, gunakan susunan berikut kecuali pengguna menentukan struktur lain:

```text
<nomor>. <nama tugas>/
├── README.md
├── screenshots/
└── <nama-atau-jenis-aplikasi>/
    ├── <kode sumber dan konfigurasi>
    └── .gitignore
```

- Namai folder kode sesuai nama aplikasi, misalnya `ruang-kerja/` atau `tiketin/`, atau jenis aplikasinya, misalnya `toko-online/` atau `landing-page/`. Gunakan nama yang deskriptif dan konsisten dengan proyek.
- Letakkan README tugas di luar folder kode aplikasi tersebut.
- Simpan screenshot dokumentasi di `screenshots/`, sejajar dengan README.
- Letakkan kode sumber, manifest dependency, lockfile, script, dan konfigurasi aplikasi dalam folder nama atau jenis aplikasi yang dipilih.
- Sesuaikan `.gitignore` dengan teknologi yang digunakan agar dependency hasil instalasi, rahasia, database lokal, log, cache, dan folder sementara pengujian tidak ikut masuk Git. Pertahankan berkas sumber yang diperlukan untuk instalasi ulang.
- Jangan memindahkan tugas lama hanya untuk menyeragamkan struktur jika pengguna tidak meminta penataan ulang.

## Struktur README

Gunakan judul `# <Nama Tugas>` dan empat bagian utama berikut. Tambahkan subbagian sesuai kebutuhan tanpa menyalin fitur yang tidak ada pada implementasi.

### 1. Deskripsi Tugas

Gunakan heading **`## 1. Deskripsi Tugas`**, kemudian jelaskan:

- Nomor minggu atau konteks mata kuliah, tujuan tugas, dan tautan referensi yang diberikan pengguna.
- Nama aplikasi, masalah yang ditangani, serta gambaran alur pengguna.
- Teknologi utama dan versi yang dapat diverifikasi dari proyek.
- Cakupan implementasi dan batasannya, terutama jika memakai data contoh atau transaksi simulasi.

Tambahkan subbagian **`### Fungsi <Teknologi/Framework> dalam Tugas Ini`**. Jelaskan peran teknologi secara konkret dalam aplikasi yang dibuat. Jika relevan, gunakan tabel **Fasilitas | Penerapan dalam Aplikasi**. Bedakan fasilitas framework dengan logika bisnis yang ditulis sendiri.

### 2. Direktori Tugas

Gunakan heading **`## 2. Direktori Tugas`** dan sertakan:

- Lokasi folder tugas dari root repositori.
- Diagram pohon direktori yang sesuai dengan berkas aktual, tanpa merinci seluruh dependency atau runtime.
- Tabel **Berkas / Folder | Kegunaan** untuk komponen penting.
- Keterangan apakah path kode dalam penjelasan relatif terhadap folder tugas atau folder kode aplikasi. Gunakan nama folder yang benar-benar dipakai dalam tautan dan perintah menjalankan.
- Kebutuhan runtime, dependency, ekstensi, database, dan alat tambahan yang benar-benar digunakan. Bedakan kebutuhan menjalankan aplikasi dengan alat opsional untuk tes atau screenshot.
- Langkah instalasi, konfigurasi awal, inisialisasi database/data contoh jika ada, dan perintah menjalankan aplikasi.
- Direktori kerja sebelum menjalankan perintah, URL/port yang sesuai konfigurasi jika berupa web, serta cara menghentikan server jika relevan.
- Cara menjalankan ulang setelah instalasi. Jelaskan dampak migrasi atau seeder jika berpotensi mengubah data.

Utamakan perintah standar teknologi tersebut. Helper khusus sistem operasi boleh menjadi alternatif; jelaskan fungsinya dan jangan mengandalkan lokasi instalasi pribadi. Sebutkan shell yang dipakai dan perbedaan perintah antarplatform bila relevan.

Tambahkan subbagian penerapan konsep atau arsitektur, seperti **`### Penerapan MVC dan Database`** untuk aplikasi MVC. Sertakan contoh implementasi nyata:

- Pilih alur utama aplikasi, misalnya menampilkan data, mencari data, menyimpan pilihan pengguna, atau memvalidasi transaksi.
- Jelaskan pemicu/input, komponen yang memproses, dan hasil yang terlihat oleh pengguna.
- Sertakan potongan kode singkat dari implementasi aktual beserta tautan relatif ke berkas sumbernya.
- Tandai cuplikan yang disederhanakan atau dipotong agar tidak disalahartikan sebagai kode lengkap.
- Jelaskan hubungan antarbagian, bukan hanya menempelkan kode. Jangan memaksakan istilah MVC pada teknologi yang tidak menggunakannya.
- Tambahkan tabel database, endpoint, atau route hanya jika membantu menjelaskan implementasi yang ada.

### 3. Fitur-Fitur yang Dibuat

Gunakan heading **`## 3. Fitur-Fitur yang Dibuat`**. Kelompokkan fitur berdasarkan halaman, alur, atau fungsi aplikasi.

- Jelaskan perilaku yang dapat dicoba pengguna, termasuk input, hasil, validasi, dan kondisi kosong atau gagal yang relevan.
- Berikan contoh konkret jika ada perhitungan, filter, atau perubahan data. Angka harus sesuai dengan aturan dan data contoh aplikasi.
- Dokumentasikan responsivitas dan aksesibilitas sesuai implementasi yang tersedia.
- Jelaskan apakah fungsi bersifat simulasi, memakai data statis, atau sudah terhubung ke penyimpanan/backend.
- Jangan mencantumkan rencana fitur sebagai fitur yang sudah dibuat.
- Jika menyertakan hasil pengujian, sebutkan pemeriksaan yang benar-benar dijalankan dan keterbatasannya. Jangan mengklaim tes atau dukungan platform yang belum diverifikasi.

### 4. Snapshot / Screenshot Halaman

Gunakan heading **`## 4. Snapshot / Screenshot Halaman`**.

- Gunakan screenshot dari aplikasi yang benar-benar dijalankan, dengan data contoh yang sesuai.
- Tampilkan halaman atau keadaan utama yang membantu pembaca memahami hasil tugas; jumlah screenshot mengikuti kebutuhan aplikasi.
- Beri subjudul, deskripsi singkat, dan alt text yang bermakna untuk setiap gambar.
- Gunakan tautan relatif, misalnya `![Halaman katalog](screenshots/katalog.png)`.
- Sebutkan viewport atau kondisi pengambilan jika diketahui dan relevan. Bedakan ukuran viewport dengan ukuran gambar halaman penuh.
- Jika screenshot belum dapat diambil, tulis keterbatasannya secara jujur. Jangan mengarang gambar atau membuat tautan ke berkas yang belum ada.

## Pemeriksaan Sebelum Selesai

- Cocokkan dokumentasi dengan struktur, konfigurasi, fitur, dan kode terbaru.
- Pastikan tautan sumber serta gambar dapat ditemukan dari lokasi README, terutama setelah pemindahan folder.
- Pastikan perintah instalasi menggunakan direktori kerja yang benar dan URL sesuai dengan port server.
- Periksa format Markdown: heading berurutan, code fence memiliki penanda bahasa, dan baris kosong sebelum daftar atau tabel.
- Gunakan UTF-8 agar karakter Bahasa Indonesia dan diagram direktori tampil dengan benar.
- Tambahkan tautan tugas baru pada README root sesuai pola daftar tugas yang sudah ada, tanpa menghapus entri pengguna.
- Untuk perubahan dokumentasi saja, cukup periksa isi, tautan, dan format; jalankan aplikasi atau tes bila diperlukan untuk memverifikasi klaim baru.
