<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        if (ENVIRONMENT === 'production') throw new \RuntimeException('Seeder demo tidak boleh dijalankan di production.');
        $password = (string) env('tiketin.seedPassword', '');
        if (strlen($password) < 10) throw new \RuntimeException('Isi tiketin.seedPassword minimal 10 karakter di .env sebelum menjalankan seeder.');
        if ($this->db->table('users')->countAllResults() > 0) { echo "Seeder dilewati: pengguna sudah tersedia.\n"; return; }
        $this->db->transStart();
        $roles = [];
        foreach (['admin' => 'Super Admin', 'organizer' => 'Event Organizer', 'officer' => 'Ticket Officer', 'customer' => 'Customer'] as $role => $description) {
            $this->db->table('roles')->insert(['role_name' => $role, 'description' => $description]); $roles[$role] = (int) $this->db->insertID();
        }
        $users = [];
        foreach ($roles as $role => $roleId) {
            $this->db->table('users')->insert(['role_id' => $roleId, 'name' => ucfirst($role) . ' Demo', 'email' => $role . '@tiketin.test', 'password' => password_hash($password, PASSWORD_DEFAULT), 'phone' => '', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]); $users[$role] = (int) $this->db->insertID();
        }
        $categories = [];
        foreach (['Konser', 'Seminar & Workshop', 'Festival & Pameran', 'Pendidikan', 'Komunitas'] as $name) { $this->db->table('event_categories')->insert(['category_name' => $name, 'description' => 'Kategori acara ' . $name]); $categories[] = (int) $this->db->insertID(); }
        $samples = [['Sound of the City', 'Surabaya', 'Grand City', 150000], ['Design Forward Workshop', 'Jakarta', 'Creative Hub', 99000], ['Ruang Rasa Festival', 'Bandung', 'Taman Kota', 35000], ['Digital Class', 'Online', 'Kelas daring', 0], ['Weekend Connect', 'Yogyakarta', 'Ruang Kolaborasi', 25000]];
        foreach ($samples as $i => [$name, $city, $venue, $price]) {
            $eventDate = date('Y-m-d', strtotime('+' . (30 + $i * 7) . ' days'));
            $this->db->table('events')->insert(['organizer_id' => $users['organizer'], 'category_id' => $categories[$i], 'event_name' => $name, 'slug' => strtolower(str_replace(' ', '-', $name)), 'description' => 'Acara contoh untuk demonstrasi TIKETIN. Jelajahi pengalaman baru, bertemu komunitas, dan nikmati rangkaian kegiatan di ' . $venue . '. Data ini digunakan untuk pengujian aplikasi, bukan penawaran komersial.', 'poster' => '', 'event_date' => $eventDate, 'start_time' => '09:00:00', 'end_time' => '21:00:00', 'venue' => $venue, 'address' => 'Lokasi contoh, ' . $city, 'city' => $city, 'status' => 'published', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            $eventId = (int) $this->db->insertID();
            foreach (['Regular' => $price, ...($price > 0 ? ['VIP' => $price + 100000] : [])] as $tier => $cost) $this->db->table('ticket_categories')->insert(['event_id' => $eventId, 'ticket_name' => $tier, 'price' => $cost, 'quota' => 100, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 5, 'sale_start' => date('Y-m-d H:i:s', strtotime('-1 day')), 'sale_end' => $eventDate . ' 08:00:00', 'status' => 'active']);
            $this->db->table('event_officers')->insert(['event_id' => $eventId, 'officer_id' => $users['officer'], 'assigned_at' => date('Y-m-d H:i:s')]);
        }
        $this->db->transComplete();
        if (!$this->db->transStatus()) throw new \RuntimeException('Seeder gagal.');
        echo "Data demo dibuat untuk admin, organizer, officer, dan customer @tiketin.test.\n";
    }
}
