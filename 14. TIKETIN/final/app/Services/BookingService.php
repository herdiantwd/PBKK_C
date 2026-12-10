<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use DomainException;
use Throwable;

class BookingService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null) { $this->db = $db ?? db_connect(); }

    private function atomic(callable $operation): mixed
    {
        $this->db->transBegin();
        try {
            $result = $operation();
            if (!$this->db->transStatus()) throw new DomainException('Transaksi tidak dapat disimpan. Silakan coba lagi.');
            $this->db->transCommit();
            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    private function lock(string $table, int $id): ?array
    {
        // SQLite dipakai untuk pengujian; MySQL/MariaDB produksi memakai row lock.
        $suffix = $this->db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
        return $this->db->query('SELECT * FROM ' . $this->db->protectIdentifiers($this->db->prefixTable($table)) . ' WHERE id = ?' . $suffix, [$id])->getRowArray();
    }

    public function create(array $actor, int $ticketId, int $quantity, array $attendees): string
    {
        if (!in_array($actor['role_name'], ['customer', 'admin', 'organizer'], true) || $actor['status'] !== 'active') throw new DomainException('Akun tidak dapat memesan tiket.');
        $this->expireDue();
        return $this->atomic(function () use ($actor, $ticketId, $quantity, $attendees) {
            $ticket = $this->lock('ticket_categories', $ticketId);
            if (!$ticket) throw new DomainException('Kategori tiket tidak ditemukan.');
            $event = $this->db->table('events')->where('id', $ticket['event_id'])->get()->getRowArray();
            $now = date('Y-m-d H:i:s');
            if (!$event || $event['status'] !== 'published' || $event['event_date'] < date('Y-m-d') || $ticket['status'] !== 'active' || $ticket['sale_start'] > $now || $ticket['sale_end'] < $now) throw new DomainException('Penjualan tiket tidak aktif.');
            if ($actor['role_name'] === 'organizer' && (int) $event['organizer_id'] !== (int) $actor['id']) throw new DomainException('Organizer hanya dapat memesan untuk acara sendiri.');
            if ($quantity < 1 || $quantity > (int) $ticket['max_per_order'] || count($attendees) !== $quantity) throw new DomainException('Jumlah tiket atau data peserta tidak valid.');
            foreach ($attendees as $person) {
                if (!is_array($person) || !isset($person['name'], $person['email']) || !is_string($person['name']) || !is_string($person['email']) || trim($person['name']) === '' || mb_strlen($person['name']) > 120 || strlen($person['email']) > 190 || !filter_var($person['email'], FILTER_VALIDATE_EMAIL)) throw new DomainException('Nama dan email setiap peserta wajib diisi dengan benar.');
            }
            $reserved = $this->db->table('ticket_categories')->where('id', $ticketId)->where('quota - reserved_qty - sold_qty >=', $quantity, false)->set('reserved_qty', 'reserved_qty + ' . $quantity, false)->update();
            if (!$reserved || $this->db->affectedRows() !== 1) throw new DomainException('Sisa tiket tidak cukup.');
            $subtotal = (int) $ticket['price'] * $quantity;
            $fee = $subtotal === 0 ? 0 : max(0, (int) env('tiketin.adminFee', 5000));
            $code = 'TK-' . strtoupper(bin2hex(random_bytes(8)));
            $this->db->table('bookings')->insert(['booking_code' => $code, 'user_id' => $actor['id'], 'event_id' => $event['id'], 'booking_date' => $now, 'subtotal' => $subtotal, 'admin_fee' => $fee, 'discount' => 0, 'total_amount' => $subtotal + $fee, 'status' => 'Pending', 'expired_at' => date('Y-m-d H:i:s', time() + max(1, (int) env('tiketin.bookingMinutes', 15)) * 60)]);
            $bookingId = (int) $this->db->insertID();
            $this->db->table('booking_items')->insert(['booking_id' => $bookingId, 'ticket_category_id' => $ticketId, 'quantity' => $quantity, 'unit_price' => $ticket['price'], 'subtotal' => $subtotal, 'attendees' => json_encode(array_values($attendees), JSON_THROW_ON_ERROR)]);
            $this->db->table('payments')->insert(['booking_id' => $bookingId, 'payment_reference' => 'PAY-' . strtoupper(bin2hex(random_bytes(12))), 'payment_method' => $subtotal === 0 ? 'free' : 'manual', 'amount' => $subtotal + $fee, 'payment_status' => 'Pending', 'proof_reference' => '', 'paid_at' => null, 'created_at' => $now]);
            $paymentId = (int) $this->db->insertID();
            if ($subtotal === 0) $this->complete($this->lock('bookings', $bookingId), $paymentId);
            Access::audit((int) $actor['id'], 'booking.created', $code);
            return $code;
        });
    }

    private function complete(array $booking, int $paymentId): void
    {
        $now = date('Y-m-d H:i:s');
        $items = $this->db->table('booking_items')->where('booking_id', $booking['id'])->orderBy('ticket_category_id')->get()->getResultArray();
        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            $this->db->table('ticket_categories')->where('id', $item['ticket_category_id'])->where('reserved_qty >=', $qty)->set('reserved_qty', 'reserved_qty - ' . $qty, false)->set('sold_qty', 'sold_qty + ' . $qty, false)->update();
            if ($this->db->affectedRows() !== 1) throw new DomainException('Reservasi stok tidak konsisten.');
            foreach (json_decode($item['attendees'], true, 512, JSON_THROW_ON_ERROR) as $person) {
                $this->db->table('e_tickets')->insert(['booking_item_id' => $item['id'], 'ticket_code' => 'ET-' . strtoupper(bin2hex(random_bytes(8))), 'attendee_name' => $person['name'], 'attendee_email' => $person['email'], 'qr_token' => bin2hex(random_bytes(32)), 'status' => 'Valid', 'issued_at' => $now]);
            }
        }
        $this->db->table('bookings')->where('id', $booking['id'])->update(['status' => 'Paid']);
        $this->db->table('payments')->where('id', $paymentId)->update(['payment_status' => 'Paid', 'paid_at' => $now]);
    }

    private function release(array $booking, string $status): void
    {
        foreach ($this->db->table('booking_items')->where('booking_id', $booking['id'])->orderBy('ticket_category_id')->get()->getResultArray() as $item) {
            $qty = (int) $item['quantity'];
            $this->db->table('ticket_categories')->where('id', $item['ticket_category_id'])->where('reserved_qty >=', $qty)->set('reserved_qty', 'reserved_qty - ' . $qty, false)->update();
            if ($this->db->affectedRows() !== 1) throw new DomainException('Reservasi stok tidak konsisten.');
        }
        $this->db->table('bookings')->where('id', $booking['id'])->update(['status' => $status]);
        $this->db->table('payments')->where('booking_id', $booking['id'])->where('payment_status', 'Pending')->update(['payment_status' => $status === 'Expired' ? 'Expired' : 'Failed']);
    }

    public function expireDue(): int
    {
        $ids = $this->db->table('bookings')->select('id')->where('status', 'Pending')->where('expired_at <=', date('Y-m-d H:i:s'))->orderBy('id')->get()->getResultArray();
        $count = 0;
        foreach ($ids as $row) {
            $count += $this->atomic(function () use ($row) {
                $booking = $this->lock('bookings', (int) $row['id']);
                if ($booking['status'] !== 'Pending' || $booking['expired_at'] > date('Y-m-d H:i:s')) return 0;
                $this->release($booking, 'Expired');
                Access::audit(null, 'booking.expired', $booking['booking_code']);
                return 1;
            });
        }
        return $count;
    }

    public function cancel(array $actor, string $code): void
    {
        $row = $this->db->table('bookings')->where('booking_code', $code)->get()->getRowArray();
        if (!$row || (int) $row['user_id'] !== (int) $actor['id']) throw new DomainException('Pemesanan tidak ditemukan.');
        $this->atomic(function () use ($row, $actor) {
            $booking = $this->lock('bookings', (int) $row['id']);
            if ($booking['status'] !== 'Pending') throw new DomainException('Hanya pemesanan pending yang dapat dibatalkan.');
            $this->release($booking, $booking['expired_at'] <= date('Y-m-d H:i:s') ? 'Expired' : 'Cancelled');
            Access::audit((int) $actor['id'], 'booking.cancelled', $booking['booking_code']);
        });
    }

    public function submitProof(array $actor, string $code, string $reference): void
    {
        if (trim($reference) === '' || mb_strlen($reference) > 255) throw new DomainException('Isi referensi transfer, maksimal 255 karakter.');
        $row = $this->db->table('bookings')->where('booking_code', $code)->where('user_id', $actor['id'])->get()->getRowArray();
        if (!$row) throw new DomainException('Pemesanan tidak ditemukan.');
        $this->expireDue();
        $this->atomic(function () use ($row, $actor, $reference) {
            $booking = $this->lock('bookings', (int) $row['id']);
            if ($booking['status'] !== 'Pending' || $booking['expired_at'] <= date('Y-m-d H:i:s')) throw new DomainException('Pemesanan tidak lagi menunggu pembayaran.');
            $this->db->table('payments')->where('booking_id', $booking['id'])->where('payment_status', 'Pending')->update(['proof_reference' => $reference]);
            Access::audit((int) $actor['id'], 'payment.submitted', $booking['booking_code']);
        });
    }

    public function verify(array $actor, int $paymentId, bool $approved): void
    {
        $payment = $this->db->table('payments')->where('id', $paymentId)->get()->getRowArray();
        if (!$payment) throw new DomainException('Pembayaran tidak ditemukan.');
        $row = $this->db->table('bookings')->where('id', $payment['booking_id'])->get()->getRowArray();
        Access::event($actor, (int) $row['event_id']);
        $this->expireDue();
        $this->atomic(function () use ($actor, $paymentId, $payment, $approved) {
            $booking = $this->lock('bookings', (int) $payment['booking_id']);
            $payment = $this->lock('payments', $paymentId);
            if ($booking['status'] === 'Paid' && $payment['payment_status'] === 'Paid' && $approved) return;
            if ($booking['status'] !== 'Pending' || $booking['expired_at'] <= date('Y-m-d H:i:s') || $payment['payment_status'] !== 'Pending') throw new DomainException('Status pembayaran sudah berubah atau kedaluwarsa.');
            if ($approved && $payment['proof_reference'] === '') throw new DomainException('Pelanggan belum mengirim referensi transfer.');
            if ($approved) $this->complete($booking, $paymentId);
            else $this->release($booking, 'Cancelled');
            Access::audit((int) $actor['id'], $approved ? 'payment.approved' : 'payment.rejected', $booking['booking_code']);
        });
    }

    public function webhook(string $raw, string $signature): array
    {
        $secret = (string) env('tiketin.webhookSecret', '');
        if (strlen($secret) < 32 || !hash_equals(hash_hmac('sha256', $raw, $secret), $signature)) throw new DomainException('Signature callback tidak valid atau adapter belum dikonfigurasi.');
        $data = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($data) || !isset($data['event_id'], $data['reference'], $data['amount'], $data['status']) || !is_string($data['event_id']) || !is_string($data['reference']) || strlen($data['event_id']) > 100 || $data['event_id'] === '' || !is_int($data['amount']) || !in_array($data['status'], ['Paid', 'Failed', 'Expired'], true)) throw new DomainException('Payload callback tidak valid.');
        $payment = $this->db->table('payments')->where('payment_reference', $data['reference'])->get()->getRowArray();
        if (!$payment || (int) $payment['amount'] !== $data['amount']) throw new DomainException('Referensi atau nominal tidak cocok.');
        return $this->atomic(function () use ($data, $payment, $raw) {
            $booking = $this->lock('bookings', (int) $payment['booking_id']);
            $payment = $this->lock('payments', (int) $payment['id']);
            $log = $this->db->table('payment_logs')->where('gateway_event_id', $data['event_id'])->get()->getRowArray();
            if ($log) {
                if ((int) $log['payment_id'] !== (int) $payment['id'] || $log['payload'] !== $raw) throw new DomainException('ID callback sudah digunakan untuk payload lain.');
                return ['duplicate' => true];
            }
            if ($booking['status'] === 'Pending' && $booking['expired_at'] <= date('Y-m-d H:i:s')) $this->release($booking, 'Expired');
            elseif ($booking['status'] === 'Pending') {
                if ($data['status'] === 'Paid') $this->complete($booking, (int) $payment['id']);
                else $this->release($booking, $data['status'] === 'Expired' ? 'Expired' : 'Cancelled');
            } elseif (!($booking['status'] === 'Paid' && $payment['payment_status'] === 'Paid' && $data['status'] === 'Paid')) throw new DomainException('Transisi status pembayaran ditolak.');
            $this->db->table('payment_logs')->insert(['payment_id' => $payment['id'], 'gateway_event_id' => $data['event_id'], 'payload' => $raw, 'signature_valid' => 1, 'processed_at' => date('Y-m-d H:i:s')]);
            Access::audit(null, 'payment.callback', $data['event_id']);
            return ['duplicate' => false];
        });
    }

    public function checkin(array $actor, int $eventId, string $token): array
    {
        Access::event($actor, $eventId, true);
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) throw new DomainException('Format QR token tidak valid.');
        return $this->atomic(function () use ($actor, $eventId, $token) {
            $ticket = $this->db->table('e_tickets t')->select('t.*, b.status AS booking_status, b.event_id')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->where('t.qr_token', $token)->get()->getRowArray();
            if (!$ticket || (int) $ticket['event_id'] !== $eventId || $ticket['booking_status'] !== 'Paid') throw new DomainException('Tiket tidak valid untuk acara ini.');
            $this->db->table('e_tickets')->where(['id' => $ticket['id'], 'status' => 'Valid'])->update(['status' => 'Used']);
            if ($this->db->affectedRows() !== 1) throw new DomainException('Tiket sudah digunakan atau dibatalkan.');
            $this->db->table('check_ins')->insert(['e_ticket_id' => $ticket['id'], 'officer_id' => $actor['id'], 'checkin_time' => date('Y-m-d H:i:s'), 'status' => 'success']);
            Access::audit((int) $actor['id'], 'ticket.checkin', $ticket['ticket_code']);
            return $ticket;
        });
    }
}
