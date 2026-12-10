# Adapter Callback Pembayaran

Pembayaran default memakai transfer manual dan persetujuan admin/organizer. Endpoint berikut adalah **adapter HMAC generik untuk pengujian integrasi**, bukan endpoint yang langsung kompatibel dengan Midtrans/Xendit atau provider lain. Jangan memakai payload ini sebagai bukti bahwa pembayaran bank sungguhan terjadi.

## Kontrak

`POST /webhooks/payment`, `Content-Type: application/json`. Adapter nonaktif dan merespons 503 jika `tiketin.webhookSecret` kosong atau kurang dari 32 karakter. Isi dengan secret acak yang disimpan pada `.env` server, tidak di browser atau Git.

```json
{
  "event_id": "unique-provider-event-id",
  "reference": "PAY-REFERENSI-DARI-DATABASE",
  "amount": 155000,
  "status": "Paid"
}
```

- `amount`: integer rupiah, harus persis cocok dengan total pembayaran yang tersimpan.
- `status`: `Paid`, `Failed`, atau `Expired`.
- `event_id`: identitas notifikasi unik maksimal 100 karakter.
- Header `X-TIKETIN-Signature`: hex HMAC-SHA256 atas **raw request body** menggunakan secret. Serialisasi ulang JSON akan mengubah signature.
- Body maksimal 16 KB. Endpoint tidak menggunakan sesi atau CSRF, tetapi wajib signature dan pencocokan referensi/nominal.

Request pertama yang valid mengembalikan `{"duplicate":false}`. Pengiriman ulang ID dan payload yang sama mengembalikan `{"duplicate":true}`. ID yang sama dengan payload lain ditolak. Callback sukses berbeda untuk pembayaran yang sudah Paid tidak menambah e-ticket. Perubahan dari Paid ke Failed/Expired ditolak.

Callback yang datang setelah batas waktu tidak menghidupkan booking kedaluwarsa dan tidak menerbitkan tiket. Sistem melepas reservasi; kasus dana terlambat perlu rekonsiliasi/refund operasional, yang belum diimplementasikan.

## Sebelum Gateway Nyata

Pilih provider, gunakan SDK/API resmi dan sandbox, buat transaksi outbound di server, lalu implementasikan validasi signature dan mapping status sesuai dokumentasi provider. Cocokkan currency/nominal/referensi dan uji replay, callback terlambat, serta kegagalan jaringan. Pertahankan transaksi, state transition, dan idempotency pada service. Adapter generik harus tetap nonaktif sampai integrasi tersebut selesai.
