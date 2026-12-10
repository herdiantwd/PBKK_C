<?php
namespace App\Services;

class ReportService
{
    public const TYPES = ['events' => 'Daftar acara', 'sales' => 'Penjualan tiket', 'payments' => 'Transaksi pembayaran', 'revenue' => 'Pendapatan per acara', 'categories' => 'Penjualan per kategori tiket', 'participants' => 'Daftar peserta', 'attendance' => 'Kehadiran peserta'];
    public function generate(array $actor, string $type, string $from, string $to, int $eventId): array
    {
        if (!isset(self::TYPES[$type]) || !in_array($actor['role_name'], ['admin', 'organizer'], true)) throw new \DomainException('Jenis laporan tidak valid.');
        if ($from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $from)) throw new \DomainException('Tanggal awal tidak valid.');
        if ($to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $to)) throw new \DomainException('Tanggal akhir tidak valid.');
        if ($from !== '' && $to !== '' && $from > $to) throw new \DomainException('Rentang tanggal tidak valid.');
        $db = db_connect();
        $events = $db->table('events');
        if ($actor['role_name'] === 'organizer') $events->where('organizer_id', $actor['id']);
        if ($eventId) $events->where('id', $eventId);
        $ids = array_column($events->get()->getResultArray(), 'id') ?: [0];
        $dateColumn = 'e.event_date';
        $b = match ($type) {
            'events' => $db->table('events e')->select('e.event_name AS Acara, e.event_date AS Tanggal, e.city AS Kota, e.venue AS Lokasi, e.status AS Status'),
            'sales' => $db->table('booking_items i')->select('b.booking_code AS Booking, e.event_name AS Acara, c.ticket_name AS Kategori, i.quantity AS Jumlah, i.unit_price AS Harga, i.subtotal AS Subtotal, b.status AS Status')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('ticket_categories c', 'c.id=i.ticket_category_id'),
            'payments' => $db->table('payments p')->select('p.payment_reference AS Referensi, b.booking_code AS Booking, e.event_name AS Acara, p.payment_method AS Metode, p.amount AS Nominal, p.payment_status AS Status, p.paid_at AS Dibayar')->join('bookings b', 'b.id=p.booking_id')->join('events e', 'e.id=b.event_id'),
            'revenue' => $db->table('bookings b')->select('e.event_name AS Acara, COUNT(b.id) AS Booking, SUM(b.subtotal) AS Subtotal, SUM(b.admin_fee) AS Biaya_admin, SUM(b.total_amount) AS Pendapatan')->join('events e', 'e.id=b.event_id')->where('b.status', 'Paid')->groupBy(['e.id', 'e.event_name']),
            'categories' => $db->table('booking_items i')->select('e.event_name AS Acara, c.ticket_name AS Kategori, SUM(i.quantity) AS Terjual, SUM(i.subtotal) AS Pendapatan_tiket')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('ticket_categories c', 'c.id=i.ticket_category_id')->where('b.status', 'Paid')->groupBy(['e.id', 'e.event_name', 'c.id', 'c.ticket_name']),
            'participants' => $db->table('e_tickets t')->select('e.event_name AS Acara, t.ticket_code AS Tiket, t.attendee_name AS Nama, t.attendee_email AS Email, c.ticket_name AS Kategori, t.status AS Status')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('ticket_categories c', 'c.id=i.ticket_category_id'),
            'attendance' => $db->table('check_ins a')->select('e.event_name AS Acara, t.ticket_code AS Tiket, t.attendee_name AS Peserta, a.checkin_time AS Check_in, u.name AS Petugas')->join('e_tickets t', 't.id=a.e_ticket_id')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('users u', 'u.id=a.officer_id'),
        };
        $dateColumn = match ($type) { 'sales', 'revenue', 'categories' => 'b.booking_date', 'payments' => 'p.created_at', 'participants' => 't.issued_at', 'attendance' => 'a.checkin_time', default => 'e.event_date' };
        $b->whereIn('e.id', $ids);
        if ($from !== '') $b->where($dateColumn . ' >=', $from . ($type === 'events' ? '' : ' 00:00:00'));
        if ($to !== '') $b->where($dateColumn . ' <=', $to . ($type === 'events' ? '' : ' 23:59:59'));
        return $b->limit(10000)->get()->getResultArray();
    }
}
