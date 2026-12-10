<?php
namespace App\Controllers;
use App\Services\BookingService;
class PaymentController extends AppController
{
    public function verify(int $id) { return $this->action(function () use ($id) {
        $decision = $this->request->getPost('decision');
        if (!in_array($decision, ['approve', 'reject'], true)) throw new \DomainException('Keputusan tidak valid.');
        (new BookingService())->verify($this->actor(), $id, $decision === 'approve');
        return $decision === 'approve' ? 'Pembayaran terverifikasi dan e-ticket diterbitkan.' : 'Pembayaran ditolak dan reservasi dilepas.';
    }, '/manage/payments'); }
    public function webhook()
    {
        if (strlen((string) env('tiketin.webhookSecret', '')) < 32) return $this->response->setStatusCode(503)->setJSON(['error' => 'Adapter callback belum dikonfigurasi.']);
        if (strlen($this->request->getBody()) > 16384) return $this->response->setStatusCode(413)->setJSON(['error' => 'Payload terlalu besar.']);
        try { return $this->response->setJSON((new BookingService())->webhook($this->request->getBody(), $this->request->getHeaderLine('X-TIKETIN-Signature'))); }
        catch (\DomainException|\JsonException $error) { log_message('warning', 'Callback ditolak: {reason}', ['reason' => $error->getMessage()]); return $this->response->setStatusCode(400)->setJSON(['error' => 'Callback ditolak.']); }
    }
}
