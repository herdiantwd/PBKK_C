<?php
namespace App\Controllers;
use Dompdf\Dompdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use CodeIgniter\Exceptions\PageNotFoundException;

class TicketController extends AppController
{
    private function tickets()
    {
        return db_connect()->table('e_tickets t')->select('t.*, b.booking_code, b.user_id, e.event_name, e.event_date, e.start_time, e.venue, e.address, c.ticket_name')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('ticket_categories c', 'c.id=i.ticket_category_id')->where('b.user_id', $this->actor()['id']);
    }
    public function index() { return $this->page('tickets', ['title' => 'E-ticket saya', 'tickets' => $this->tickets()->orderBy('t.id', 'DESC')->get()->getResultArray()]); }
    private function find(string $code): array { return $this->tickets()->where('t.ticket_code', $code)->get()->getRowArray() ?? throw PageNotFoundException::forPageNotFound(); }
    private function qr(string $token): string { return (new PngWriter())->write(QrCode::create($token)->setSize(240)->setMargin(10))->getString(); }
    public function image(string $code) { $ticket = $this->find($code); return $this->response->setContentType('image/png')->setHeader('Cache-Control', 'no-store')->setBody($this->qr($ticket['qr_token'])); }
    public function pdf(string $code)
    {
        $ticket = $this->find($code);
        $pdf = new Dompdf(['isRemoteEnabled' => false]);
        $pdf->loadHtml(view('exports/ticket', ['ticket' => $ticket, 'qr' => 'data:image/png;base64,' . base64_encode($this->qr($ticket['qr_token']))]));
        $pdf->setPaper('A5', 'landscape'); $pdf->render();
        return $this->response->download($code . '.pdf', $pdf->output());
    }
}
