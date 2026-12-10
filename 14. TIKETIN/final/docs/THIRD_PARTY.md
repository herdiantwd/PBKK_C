# Dependensi Pihak Ketiga

Backend dipulihkan menggunakan `composer install`; versi, sumber, dan lisensi paket tercatat pada `composer.lock` serta file LICENSE masing-masing paket dalam `vendor/`.

| Paket | Penggunaan | Lisensi |
| --- | --- | --- |
| CodeIgniter 4 / appstarter | Framework dan struktur awal | MIT |
| Dompdf | PDF e-ticket dan laporan | LGPL-2.1 |
| Endroid QR Code | QR token tiket menjadi gambar PNG | MIT |
| PhpSpreadsheet | Ekspor XLSX | MIT |
| PHPUnit | Pengujian | BSD-3-Clause |

Aset browser disimpan lokal di `public/assets/vendor/` agar tidak bergantung pada CDN saat aplikasi dijalankan:

| Aset | Versi | Sumber / Lisensi |
| --- | --- | --- |
| Bootstrap | 5.3.3 | [Bootstrap](https://github.com/twbs/bootstrap) / MIT |
| Chart.js | 4.4.8 | [Chart.js](https://github.com/chartjs/Chart.js) / MIT |
| html5-qrcode | 2.3.8 | [html5-qrcode](https://github.com/mebjas/html5-qrcode) / Apache-2.0 |
| DataTables | 2.2.2 | [DataTables](https://github.com/DataTables/DataTablesSrc) / MIT |
| jQuery | 3.7.1 | [jQuery](https://github.com/jquery/jquery) / MIT |

Lisensi dan header distribusi aset tetap dipertahankan. Ilustrasi hero/kartu default merupakan elemen CSS lokal. Poster acara diunggah oleh penyelenggara.
