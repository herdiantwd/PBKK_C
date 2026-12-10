# 14. TIKETIN

Proyek aplikasi pemesanan tiket online berdasarkan [PRD TIKETIN](PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf). Berkas dipisahkan agar landing page dan aplikasi final dapat dikumpulkan sebagai dua tugas berbeda.

| Pengumpulan | Folder | Status |
| --- | --- | --- |
| Landing page | [landing-page](landing-page/README.md) | Frontend demo sudah dapat dijalankan |
| Aplikasi final | [final](final/README.md) | Aplikasi CI4 dengan database; lihat cakupan dan instalasi |

## Struktur

```text
14. TIKETIN/
├── README.md
├── PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf
├── landing-page/
│   ├── README.md
│   ├── PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf
│   ├── index.html
│   └── assets/
└── final/
    ├── README.md
    ├── app/
    ├── public/
    ├── docs/
    ├── tests/
    └── composer.json
```

## Menjalankan landing page

Buka `landing-page/index.html` langsung di browser. Untuk server lokal, jalankan dari root repositori `PBKK_C`:

```powershell
cd "14. TIKETIN/landing-page"
python -m http.server 8080 --bind 127.0.0.1
```

Buka **http://127.0.0.1:8080**. Hentikan server dengan `Ctrl+C`. Penjelasan fitur, batas implementasi, dan pemeriksaan manual tersedia di [README landing page](landing-page/README.md).

## Pengumpulan terpisah

- **Tugas landing page:** salin atau arsipkan seluruh folder `landing-page/`. Semua aset dan salinan PRD tersedia di dalamnya; tidak ada ketergantungan ke folder induk atau `final/`.
- **Tugas aplikasi final:** gunakan folder `final/` untuk implementasi CodeIgniter 4 dan dokumentasi akhirnya. Aplikasi sudah menggunakan backend CI4, database, booking, pembayaran manual, e-ticket, check-in, dan laporan. Ikuti [panduan instalasi final](final/docs/SETUP.md) dan periksa [cakupan PRD](final/docs/PRD_STATUS.md).

PRD asli tetap disimpan di direktori ini sebagai acuan bersama. Salinannya di landing page disertakan agar tautan dokumen tetap berjalan saat dikumpulkan terpisah.
