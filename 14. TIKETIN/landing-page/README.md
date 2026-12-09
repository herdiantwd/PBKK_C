# TIKETIN — Landing Page

## 1. Deskripsi Singkat Tugas

Tugas ini membuat landing page **TIKETIN**, sebuah konsep aplikasi pemesanan dan pengelolaan tiket online berdasarkan [PRD TIKETIN](../PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf). Halaman memperkenalkan produk dan membantu pengunjung menjelajahi acara, melihat informasi tiket, serta mencoba perhitungan estimasi harga.

Landing page dibuat menggunakan **HTML5, CSS3, dan JavaScript**, dengan tampilan responsif dan Bahasa Indonesia. Seluruh aset tersedia secara lokal sehingga halaman dapat dibuka tanpa instalasi paket maupun koneksi internet.

Implementasi mencakup frontend dengan data contoh. Pemesanan nyata, login, pembayaran, e-ticket, dan backend CodeIgniter 4 belum dibuat. Aplikasi final ditempatkan terpisah dari tugas landing page.

## 2. Direktori Tugas

Lokasi tugas dari root repositori: **`14. TIKETIN/landing-page/`**.

```text
landing-page/
├── README.md
├── index.html
├── assets/
│   ├── app.js
│   ├── style.css
│   └── favicon.svg
└── screenshots/
    ├── desktop.png
    └── mobile.png
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `index.html` | Struktur dan section landing page. |
| `assets/style.css` | Warna, tata letak responsif, dan ilustrasi tiket. |
| `assets/app.js` | Data contoh, pencarian, filter, menu, dialog, dan estimasi harga. |
| `assets/favicon.svg` | Ikon halaman pada tab browser. |
| `screenshots/` | Screenshot halaman untuk dokumentasi tugas. |
| `PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf` | Dokumen acuan kebutuhan produk. |

Untuk melihat hasilnya, buka [index.html](index.html) di browser. Alternatif melalui server lokal, jalankan dari root repositori `PBKK_C`:

```powershell
cd "14. TIKETIN/landing-page"
python -m http.server 8080 --bind 127.0.0.1
```

Buka **http://127.0.0.1:8080** dan hentikan server dengan `Ctrl+C`. Seluruh folder `landing-page/` dapat dikumpulkan sendiri tanpa bergantung pada folder aplikasi final.

## 3. Fitur-Fitur yang Dibuat

### Header dan Navigasi

- Logo TIKETIN sebagai identitas halaman dan tautan kembali ke atas.
- Navigasi menuju Jelajah Acara, Cara Pesan, Bantuan, serta informasi penyelenggara.
- Header tetap terlihat saat halaman digulir.
- Menu yang dapat dibuka dan ditutup pada layar kecil.

### Hero Section

- Headline **“Momen seru dimulai di sini.”** dan deskripsi singkat TIKETIN.
- Ilustrasi tiket festival yang dibuat menggunakan CSS.
- Tombol **Temukan acaramu** menuju daftar acara dan **Kenali TIKETIN** menuju penjelasan alur pemesanan.

### Pencarian Acara

- Kolom kata kunci untuk mencari nama acara, kategori, kota, atau lokasi.
- Pilihan lokasi: Semua Kota, Surabaya, Jakarta, Bandung, Yogyakarta, dan Online.
- Tombol **Cari acara** menerapkan kata kunci serta kota, kemudian mengarahkan pengunjung ke hasil pencarian.

### Jelajah Acara dan Kategori

- Filter Semua Acara, Konser, Seminar & Workshop, Festival & Pameran, Pendidikan, serta Komunitas.
- Filter kategori dapat digabungkan dengan kata kunci dan kota yang telah diterapkan.
- Tab **Pilihan populer** mengurutkan berdasarkan popularitas contoh; **Acara terbaru** berdasarkan tanggal publikasi contoh.
- Enam kartu acara berisi poster, kategori, nama, tanggal, lokasi, dan harga mulai.
- Penanda acara gratis dan tiket habis, jumlah hasil pencarian, serta keterangan bahwa data merupakan contoh.
- Pesan ketika hasil kosong dan tombol **Reset pencarian** untuk menghapus kata kunci, kota, serta kategori.

### Detail Acara dan Estimasi Tiket

- Tombol **Lihat detail** membuka dialog deskripsi, jadwal, lokasi, dan kuota contoh.
- Pilihan Regular dan VIP untuk acara berbayar; acara gratis hanya menyediakan Regular.
- Estimasi harga otomatis berdasarkan kategori dan jumlah tiket, dengan batas 1–5 tiket per simulasi dan tanpa biaya admin.
- Jumlah di luar batas tidak menghasilkan estimasi; pilihan tiket dinonaktifkan ketika kuota contoh habis.
- Dialog dapat ditutup melalui tombol tutup atau tombol `Escape`.

Contoh: **Design Forward: UI/UX Workshop** dengan 2 tiket Regular menghasilkan estimasi **Rp198.000**, sedangkan 2 tiket VIP menghasilkan **Rp398.000**. Simulasi ini tidak membuat booking, memotong kuota, atau memproses pembayaran.

### Cara Pesan

- Penjelasan tiga tahap: menemukan acara, memilih tiket dan membayar, kemudian menyimpan e-ticket untuk check-in.
- Ikon serta teks singkat pada setiap tahap.
- Section ini menjelaskan rencana alur aplikasi; transaksi dan penerbitan tiket belum tersedia pada landing page.

### Informasi Penyelenggara

- Banner pengenalan TIKETIN untuk penyelenggara acara.
- Tombol **Kenali fitur penyelenggara** menuju ringkasan rencana pengelolaan acara, harga dan kuota, e-ticket, check-in, serta laporan.
- Informasi diberi keterangan sebagai rencana produk berdasarkan PRD.

### FAQ / Bantuan

- Pertanyaan dan jawaban yang dapat dibuka atau ditutup.
- Penjelasan status demo, rencana mendapatkan e-ticket, batas awal pembayaran 15 menit, dan aturan satu kali penggunaan tiket.

### Footer dan Aksesibilitas

- Identitas proyek, navigasi tambahan, tautan dokumen PRD, dan keterangan demo.
- Tata letak menyesuaikan desktop, tablet, dan layar kecil.
- Tautan lewati konten, indikator fokus, navigasi keyboard, serta pemberitahuan jumlah hasil pencarian untuk pembaca layar.
- Pengurangan animasi mengikuti preferensi perangkat pengguna.

## 4. Snapshot / Screenshot Halaman

Screenshot berikut diambil dari landing page di browser Chrome, menggunakan data acara contoh bawaan.

### Tampilan Desktop

Tangkapan **1440 × 4000 piksel**, mencakup hero, pencarian, daftar acara, cara pesan, informasi penyelenggara, FAQ, dan footer.

![Screenshot landing page TIKETIN pada desktop](screenshots/desktop.png)

### Tampilan Layar Kecil

Tangkapan bagian atas halaman pada ukuran **500 × 1100 piksel**, memperlihatkan navigasi ringkas serta susunan hero yang menyesuaikan lebar layar.

![Screenshot bagian atas landing page TIKETIN pada layar kecil](screenshots/mobile.png)
