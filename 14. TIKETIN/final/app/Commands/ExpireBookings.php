<?php
namespace App\Commands;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
class ExpireBookings extends BaseCommand
{
    protected $group = 'TIKETIN';
    protected $name = 'bookings:expire';
    protected $description = 'Batalkan booking kedaluwarsa dan kembalikan reservasi stok.';
    public function run(array $params) { CLI::write('Booking expired: ' . (new \App\Services\BookingService())->expireDue(), 'green'); }
}
