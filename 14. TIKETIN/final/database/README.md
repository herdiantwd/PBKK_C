# Struktur Database TIKETIN

Sumber utama skema adalah migration di `app/Database/Migrations/`. Jalankan `php spark migrate` untuk instalasi normal. `schema.sql` adalah snapshot struktur tanpa data dari MariaDB untuk pemeriksaan/desain; jangan mengimpor snapshot lalu menjalankan migration awal pada database yang sama karena keduanya membuat tabel yang sama.

Semua tabel menggunakan InnoDB pada MySQL/MariaDB. Nilai uang disimpan sebagai integer rupiah. Ketersediaan tiket dihitung dengan `quota - reserved_qty - sold_qty`; harga saat booking disalin ke `booking_items.unit_price`.

```mermaid
erDiagram
    roles ||--o{ users : memiliki
    users ||--o{ events : menyelenggarakan
    event_categories ||--o{ events : mengelompokkan
    events ||--o{ ticket_categories : menyediakan
    users ||--o{ bookings : memesan
    events ||--o{ bookings : dipesan
    bookings ||--|{ booking_items : berisi
    ticket_categories ||--o{ booking_items : dipilih
    bookings ||--o{ payments : dibayar
    booking_items ||--o{ e_tickets : menerbitkan
    e_tickets ||--o| check_ins : digunakan
    users ||--o{ check_ins : memvalidasi
    payments ||--o{ payment_logs : menerima
    users o|--o{ activity_logs : mencatat
    events ||--o{ event_officers : menugaskan
    users ||--o{ event_officers : bertugas
```

| Tabel | Integritas utama |
| --- | --- |
| `roles` | Nama role unik |
| `users` | Email unik, password hash, status aktif/nonaktif |
| `event_categories` | Nama kategori unik |
| `events` | Slug unik; relasi organizer/kategori; status arsip untuk histori |
| `ticket_categories` | Harga, kuota, jumlah reserved/sold, periode, dan batas per pesanan |
| `bookings` | Kode unik, nominal total, status, dan batas pembayaran |
| `booking_items` | Snapshot harga, jumlah, dan JSON data peserta |
| `payments` | Referensi unik, nominal, metode, status, referensi transfer, dan waktu paid |
| `e_tickets` | Kode tiket/token QR unik per peserta |
| `check_ins` | Tiket unik: paling banyak satu check-in sukses |
| `payment_logs` | ID callback unik untuk idempotency |
| `activity_logs` | Audit pengguna atau proses sistem |
| `event_officers` | Pasangan acara/petugas unik |

Foreign key membatasi penghapusan data yang masih memiliki histori. Penghapusan acara dilakukan dengan arsip; penghapusan akses akun dengan penonaktifan.
