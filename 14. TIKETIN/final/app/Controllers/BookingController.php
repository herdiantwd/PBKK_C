<?php
namespace App\Controllers;
use App\Services\BookingService;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookingController extends AppController
{
    public function index()
    {
        (new BookingService())->expireDue();
        $bookings = db_connect()->table('bookings b')->select('b.*, e.event_name')->join('events e', 'e.id=b.event_id')->where('b.user_id', $this->actor()['id'])->orderBy('b.id', 'DESC')->get()->getResultArray();
        return $this->page('bookings/index', ['title' => 'Pemesanan saya', 'bookings' => $bookings]);
    }
    public function store()
    {
        try {
            $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);
            $ticketId = filter_var($this->request->getPost('ticket_id'), FILTER_VALIDATE_INT);
            if (!$quantity || !$ticketId) throw new \DomainException('Kategori dan jumlah tiket tidak valid.');
            $attendees = $this->request->getPost('attendees');
            if (!is_array($attendees)) throw new \DomainException('Data peserta tidak valid.');
            $code = (new BookingService())->create($this->actor(), $ticketId, $quantity, $attendees);
            return redirect()->to('/customer/bookings/' . $code)->with('success', 'Pemesanan berhasil dibuat.');
        } catch (\DomainException $error) { return redirect()->to('/events')->with('error', $error->getMessage()); }
    }
    public function show(string $code)
    {
        (new BookingService())->expireDue();
        $db = db_connect();
        $booking = $db->table('bookings b')->select('b.*, e.event_name, e.event_date, e.venue')->join('events e', 'e.id=b.event_id')->where(['b.booking_code' => $code, 'b.user_id' => $this->actor()['id']])->get()->getRowArray();
        if (!$booking) throw PageNotFoundException::forPageNotFound();
        $items = $db->table('booking_items i')->select('i.*, t.ticket_name')->join('ticket_categories t', 't.id=i.ticket_category_id')->where('booking_id', $booking['id'])->get()->getResultArray();
        return $this->page('bookings/show', ['title' => $code, 'booking' => $booking, 'items' => $items, 'payments' => $db->table('payments')->where('booking_id', $booking['id'])->get()->getResultArray()]);
    }
    public function cancel(string $code) { return $this->action(function () use ($code) { (new BookingService())->cancel($this->actor(), $code); }, '/customer/bookings/' . $code); }
    public function proof(string $code) { return $this->action(function () use ($code) { (new BookingService())->submitProof($this->actor(), $code, trim((string) $this->request->getPost('reference'))); return 'Referensi dikirim. Tunggu verifikasi penyelenggara sebelum batas waktu pembayaran.'; }, '/customer/bookings/' . $code); }
}
