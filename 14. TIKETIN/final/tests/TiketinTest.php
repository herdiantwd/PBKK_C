<?php

use App\Models\UserModel;
use App\Services\Access;
use App\Services\BookingService;
use App\Services\ReportService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class TiketinTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;
    protected $namespace = 'App';
    protected $refresh = true;
    protected $migrateOnce = false;
    private BookingService $bookings;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('tiketin.seedPassword=Testing-only-password');
        $_ENV['tiketin.seedPassword'] = 'Testing-only-password';
        $_ENV['tiketin.webhookSecret'] = str_repeat('s', 40);
        ob_start(); $this->seeder->call(\App\Database\Seeds\DemoSeeder::class); ob_end_clean();
        $this->bookings = new BookingService($this->db);
        helper(['tiketin', 'form']);
    }
    private function actor(string $role): array
    {
        $row = $this->db->table('users')->where('email', $role . '@tiketin.test')->get()->getRowArray();
        return (new UserModel())->withRole((int) $row['id']);
    }
    private function order(int $qty = 1, ?int $ticketId = null): string
    {
        $ticketId ??= (int) $this->db->table('ticket_categories')->where('price >', 0)->get()->getRowArray()['id'];
        return $this->bookings->create($this->actor('customer'), $ticketId, $qty, array_fill(0, $qty, ['name' => 'Peserta Test', 'email' => 'peserta@example.test']));
    }
    private function payment(string $code): array
    {
        return $this->db->table('payments p')->select('p.*')->join('bookings b', 'b.id=p.booking_id')->where('b.booking_code', $code)->get()->getRowArray();
    }
    public function testPaymentIssuesExactlyOneTicketPerParticipantAndCheckinIsSingleUse(): void
    {
        $code = $this->order(2); $payment = $this->payment($code);
        $this->assertSame(305000, (int) $payment['amount']);
        $this->bookings->submitProof($this->actor('customer'), $code, 'TRANSFER-TEST');
        $this->bookings->verify($this->actor('organizer'), (int) $payment['id'], true);
        $this->bookings->verify($this->actor('organizer'), (int) $payment['id'], true);
        $this->assertSame(2, $this->db->table('e_tickets')->countAllResults());
        $category = $this->db->table('ticket_categories')->where('id', 1)->get()->getRowArray();
        $this->assertSame(0, (int) $category['reserved_qty']); $this->assertSame(2, (int) $category['sold_qty']);
        $ticket = $this->db->table('e_tickets')->get()->getRowArray();
        $this->bookings->checkin($this->actor('officer'), 1, $ticket['qr_token']);
        $this->assertSame(1, $this->db->table('check_ins')->countAllResults());
        $this->expectException(DomainException::class);
        $this->bookings->checkin($this->actor('officer'), 1, $ticket['qr_token']);
    }
    public function testOversellingRollsBackWithoutPartialBooking(): void
    {
        $this->db->table('ticket_categories')->where('id', 1)->update(['quota' => 1]);
        $this->order();
        try { $this->order(); $this->fail('Oversell should fail'); } catch (DomainException) {}
        $this->assertSame(1, $this->db->table('bookings')->countAllResults());
        $this->assertSame(1, (int) $this->db->table('ticket_categories')->where('id', 1)->get()->getRowArray()['reserved_qty']);
    }
    public function testExpiryReleasesStockExactlyOnce(): void
    {
        $code = $this->order(2);
        $this->db->table('bookings')->where('booking_code', $code)->update(['expired_at' => date('Y-m-d H:i:s', time() - 60)]);
        $this->assertSame(1, $this->bookings->expireDue());
        $this->assertSame(0, $this->bookings->expireDue());
        $this->assertSame(0, (int) $this->db->table('ticket_categories')->where('id', 1)->get()->getRowArray()['reserved_qty']);
        $this->assertSame('Expired', $this->payment($code)['payment_status']);
    }
    public function testFreeBookingIssuesTicketWithoutAdminFee(): void
    {
        $ticket = $this->db->table('ticket_categories')->where('price', 0)->get()->getRowArray();
        $code = $this->order(1, (int) $ticket['id']);
        $this->assertSame('Paid', $this->payment($code)['payment_status']);
        $this->assertSame(0, (int) $this->payment($code)['amount']);
        $this->assertSame(1, $this->db->table('e_tickets')->countAllResults());
    }
    public function testPriceSnapshotSurvivesCategoryPriceChange(): void
    {
        $code = $this->order();
        $this->db->table('ticket_categories')->where('id', 1)->update(['price' => 999999]);
        $this->assertSame(155000, (int) $this->payment($code)['amount']);
        $this->assertSame(150000, (int) $this->db->table('booking_items')->get()->getRowArray()['unit_price']);
    }
    public function testCancelRestoresStockAndRejectsOtherOwner(): void
    {
        $code = $this->order();
        try { $this->bookings->cancel($this->actor('organizer'), $code); $this->fail('Owner check expected'); } catch (DomainException) {}
        $this->bookings->cancel($this->actor('customer'), $code);
        $this->assertSame(0, (int) $this->db->table('ticket_categories')->where('id', 1)->get()->getRowArray()['reserved_qty']);
        $this->assertSame('Failed', $this->payment($code)['payment_status']);
    }
    public function testManualApprovalRequiresSubmittedReference(): void
    {
        $code = $this->order(); $payment = $this->payment($code);
        $this->expectException(DomainException::class);
        $this->bookings->verify($this->actor('admin'), (int) $payment['id'], true);
    }
    public function testOfficerCannotCheckinUnassignedEvent(): void
    {
        $this->db->table('event_officers')->where('event_id', 1)->delete();
        $this->expectException(DomainException::class);
        Access::event($this->actor('officer'), 1, true);
    }
    public function testWebhookValidatesAmountAndRejectsInvalidSignature(): void
    {
        putenv('tiketin.webhookSecret=' . str_repeat('s', 40));
        $code = $this->order(); $payment = $this->payment($code);
        $raw = json_encode(['event_id' => 'bad-amount', 'reference' => $payment['payment_reference'], 'amount' => 1, 'status' => 'Paid']);
        foreach (['invalid', hash_hmac('sha256', $raw, str_repeat('s', 40))] as $signature) {
            try { $this->bookings->webhook($raw, $signature); $this->fail('Callback should fail'); } catch (DomainException) {}
        }
        $this->assertSame(0, $this->db->table('e_tickets')->countAllResults());
    }
    public function testWebhookReplayDoesNotDuplicateTickets(): void
    {
        $secret = str_repeat('s', 40); putenv('tiketin.webhookSecret=' . $secret);
        $payment = $this->payment($this->order());
        $raw = json_encode(['event_id' => 'unique-callback', 'reference' => $payment['payment_reference'], 'amount' => (int) $payment['amount'], 'status' => 'Paid']);
        $signature = hash_hmac('sha256', $raw, $secret);
        $this->assertFalse($this->bookings->webhook($raw, $signature)['duplicate']);
        $this->assertTrue($this->bookings->webhook($raw, $signature)['duplicate']);
        $this->assertSame(1, $this->db->table('e_tickets')->countAllResults());
    }
    public function testRejectedPaymentDoesNotIssueTicket(): void
    {
        $payment = $this->payment($this->order());
        $this->bookings->verify($this->actor('admin'), (int) $payment['id'], false);
        $this->assertSame(0, $this->db->table('e_tickets')->countAllResults());
        $this->assertSame(0, (int) $this->db->table('ticket_categories')->where('id', 1)->get()->getRowArray()['reserved_qty']);
    }
    public function testInvalidParticipantRollsBack(): void
    {
        try { $this->bookings->create($this->actor('customer'), 1, 1, [['name' => 'A', 'email' => 'invalid']]); $this->fail('Validation expected'); } catch (DomainException) {}
        $this->assertSame(0, $this->db->table('bookings')->countAllResults());
    }
    public function testEveryReportTypeCanBeGeneratedAndOtherOrganizerIsScopedOut(): void
    {
        $this->order();
        foreach (array_keys(ReportService::TYPES) as $type) $this->assertIsArray((new ReportService())->generate($this->actor('admin'), $type, '', '', 0));
        $actor = $this->actor('organizer'); $actor['id'] = 9999;
        $this->assertSame([], (new ReportService())->generate($actor, 'sales', '', '', 0));
    }
    public function testGuestRedirectAndCustomerCannotAccessManagement(): void
    {
        $this->get('/customer/bookings')->assertRedirectTo('/login');
        $this->withSession(['user_id' => $this->actor('customer')['id']])->get('/manage/events')->assertStatus(403);
    }
}
