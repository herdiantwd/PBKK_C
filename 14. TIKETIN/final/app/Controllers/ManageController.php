<?php
namespace App\Controllers;
use App\Models\EventModel;
use App\Models\UserModel;
use App\Services\Access;
use App\Services\BookingService;

class ManageController extends AppController
{
    private function scopedEvents(bool $officer = false)
    {
        $user = $this->actor();
        $builder = db_connect()->table('events e')->select('e.*');
        if ($user['role_name'] === 'organizer') $builder->where('e.organizer_id', $user['id']);
        elseif ($user['role_name'] === 'officer') $builder->join('event_officers o', 'o.event_id=e.id')->where('o.officer_id', $user['id']);
        return $builder;
    }
    public function dashboard()
    {
        $user = $this->actor();
        if ($user['role_name'] === 'customer') return redirect()->to('/customer/bookings');
        if ($user['role_name'] === 'officer') return redirect()->to('/officer/check-in');
        (new BookingService())->expireDue();
        $events = $this->scopedEvents()->get()->getResultArray();
        $ids = array_column($events, 'id') ?: [0];
        $db = db_connect();
        $stats = ['Acara' => count($events), 'Tiket terjual' => (int) ($db->table('ticket_categories')->selectSum('sold_qty')->whereIn('event_id', $ids)->get()->getRowArray()['sold_qty'] ?? 0), 'Pendapatan' => (int) ($db->table('bookings')->selectSum('total_amount')->whereIn('event_id', $ids)->where('status', 'Paid')->get()->getRowArray()['total_amount'] ?? 0), 'Check-in' => $db->table('check_ins c')->join('e_tickets t', 't.id=c.e_ticket_id')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->whereIn('b.event_id', $ids)->countAllResults()];
        $recent = $db->table('bookings b')->select('b.*, e.event_name')->join('events e', 'e.id=b.event_id')->whereIn('b.event_id', $ids)->orderBy('b.id', 'DESC')->limit(10)->get()->getResultArray();
        return $this->page('manage/dashboard', ['title' => 'Dashboard', 'stats' => $stats, 'recent' => $recent, 'events' => $events]);
    }
    public function events() { return $this->page('manage/events', ['title' => 'Kelola acara', 'events' => $this->scopedEvents()->orderBy('e.id', 'DESC')->get()->getResultArray()]); }
    public function eventForm(int $id = 0)
    {
        try { $event = $id ? Access::event($this->actor(), $id) : null; }
        catch (\DomainException $error) { return $this->response->setStatusCode(403)->setBody('Akses acara ditolak.'); }
        return $this->page('manage/event-form', ['title' => $id ? 'Edit acara' : 'Buat acara', 'event' => $event, 'categories' => db_connect()->table('event_categories')->get()->getResultArray(), 'organizers' => (new UserModel())->select('users.*')->join('roles', 'roles.id=users.role_id')->whereIn('roles.role_name', ['admin', 'organizer'])->where('users.status', 'active')->findAll(), 'officers' => (new UserModel())->select('users.*')->join('roles', 'roles.id=users.role_id')->where('roles.role_name', 'officer')->where('users.status', 'active')->findAll(), 'assigned' => $id ? array_column(db_connect()->table('event_officers')->where('event_id', $id)->get()->getResultArray(), 'officer_id') : [], 'tickets' => $id ? db_connect()->table('ticket_categories')->where('event_id', $id)->get()->getResultArray() : []]);
    }
    public function saveEvent(int $id = 0)
    {
        return $this->action(function () use ($id) {
            $actor = $this->actor();
            if ($id) Access::event($actor, $id);
            $data = [];
            foreach (['event_name', 'description', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'city', 'status', 'category_id'] as $key) $data[$key] = trim((string) $this->request->getPost($key));
            $this->valid($data, ['event_name' => 'required|max_length[160]', 'description' => 'required|max_length[20000]', 'event_date' => 'required|valid_date[Y-m-d]', 'start_time' => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/]', 'end_time' => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/]', 'venue' => 'required|max_length[160]', 'address' => 'required|max_length[255]', 'city' => 'required|max_length[80]', 'status' => 'required|in_list[draft,published,archived]', 'category_id' => 'required|is_natural_no_zero|is_not_unique[event_categories.id]']);
            if (strtotime($data['event_date'] . ' ' . $data['end_time']) <= strtotime($data['event_date'] . ' ' . $data['start_time'])) throw new \DomainException('Waktu selesai harus setelah waktu mulai pada hari yang sama.');
            if ($data['status'] === 'published' && $data['event_date'] < date('Y-m-d')) throw new \DomainException('Acara yang sudah lewat tidak dapat dipublikasikan.');
            $data['organizer_id'] = $actor['role_name'] === 'admin' ? (int) $this->request->getPost('organizer_id') : (int) $actor['id'];
            $owner = (new UserModel())->withRole($data['organizer_id']);
            if (!$owner || $owner['status'] !== 'active' || !in_array($owner['role_name'], ['admin', 'organizer'], true)) throw new \DomainException('Penyelenggara tidak valid.');
            $officers = $this->request->getPost('officers') ?? [];
            if (!is_array($officers)) throw new \DomainException('Penugasan petugas tidak valid.');
            $officers = array_unique(array_map('intval', $officers));
            foreach ($officers as $officerId) {
                $officer = (new UserModel())->withRole($officerId);
                if (!$officer || $officer['role_name'] !== 'officer' || $officer['status'] !== 'active') throw new \DomainException('Petugas tidak valid.');
            }
            $poster = $this->request->getFile('poster');
            if ($poster && $poster->getError() !== UPLOAD_ERR_NO_FILE) {
                if (!$this->validateData([], ['poster' => 'uploaded[poster]|max_size[poster,2048]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]'])) throw new \DomainException('Poster harus JPG, PNG, atau WebP, maksimal 2 MB.');
                $extension = match ($poster->getMimeType()) { 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', default => throw new \DomainException('Format poster tidak didukung.') };
                $data['poster'] = bin2hex(random_bytes(16)) . '.' . $extension;
                $poster->move(WRITEPATH . 'uploads', $data['poster']);
            }
            $db = db_connect(); $db->transBegin();
            try {
                $model = new EventModel();
                if ($id) $model->update($id, $data);
                else { $data['slug'] = url_title($data['event_name'], '-', true) . '-' . bin2hex(random_bytes(4)); $id = (int) $model->insert($data); }
                $db->table('event_officers')->where('event_id', $id)->delete();
                foreach ($officers as $officerId) $db->table('event_officers')->insert(['event_id' => $id, 'officer_id' => $officerId, 'assigned_at' => date('Y-m-d H:i:s')]);
                Access::audit((int) $actor['id'], 'event.saved', (string) $id);
                if (!$db->transStatus()) throw new \DomainException('Data acara gagal disimpan.');
                $db->transCommit();
            } catch (\Throwable $error) { $db->transRollback(); throw $error; }
        }, '/manage/events');
    }
    public function archive(int $id) { return $this->action(function () use ($id) { Access::event($this->actor(), $id); (new EventModel())->update($id, ['status' => 'archived']); Access::audit((int) $this->actor()['id'], 'event.archived', (string) $id); }, '/manage/events'); }
    public function saveTicket(int $eventId, int $id = 0)
    {
        return $this->action(function () use ($eventId, $id) {
            $event = Access::event($this->actor(), $eventId);
            $data = [];
            foreach (['ticket_name', 'price', 'quota', 'max_per_order', 'sale_start', 'sale_end', 'status'] as $field) $data[$field] = trim((string) $this->request->getPost($field));
            $this->valid($data, ['ticket_name' => 'required|max_length[80]', 'price' => 'required|is_natural|less_than_equal_to[100000000]', 'quota' => 'required|is_natural|less_than_equal_to[1000000]', 'max_per_order' => 'required|is_natural_no_zero|less_than_equal_to[20]', 'status' => 'required|in_list[active,inactive]', 'sale_start' => 'required', 'sale_end' => 'required']);
            foreach (['sale_start', 'sale_end'] as $key) { $timestamp = strtotime($data[$key]); if (!$timestamp) throw new \DomainException('Tanggal penjualan tidak valid.'); $data[$key] = date('Y-m-d H:i:s', $timestamp); }
            if ($data['sale_end'] <= $data['sale_start'] || $data['sale_end'] > $event['event_date'] . ' ' . $event['end_time']) throw new \DomainException('Periode penjualan tidak valid atau melewati akhir acara.');
            $builder = db_connect()->table('ticket_categories');
            if ($id) {
                $ticket = $builder->where(['id' => $id, 'event_id' => $eventId])->get()->getRowArray();
                if (!$ticket) throw new \DomainException('Kategori tiket tidak ditemukan.');
                // Kondisi atomik mencegah kuota menyusut di bawah reservasi + penjualan.
                $quota = (int) $data['quota'];
                $builder->where(['id' => $id, 'event_id' => $eventId])->where('reserved_qty + sold_qty <=', $quota, false)->update($data);
                if (db_connect()->affectedRows() === 0) {
                    $fresh = db_connect()->table('ticket_categories')->where('id', $id)->get()->getRowArray();
                    if ($quota < (int) $fresh['reserved_qty'] + (int) $fresh['sold_qty']) throw new \DomainException('Kuota tidak boleh kurang dari tiket terjual dan direservasi.');
                }
            } else $builder->insert($data + ['event_id' => $eventId, 'reserved_qty' => 0, 'sold_qty' => 0]);
            Access::audit((int) $this->actor()['id'], 'ticket.category.saved', (string) $eventId);
        }, '/manage/events/' . $eventId . '/edit');
    }
    public function payments()
    {
        (new BookingService())->expireDue();
        $ids = array_column($this->scopedEvents()->get()->getResultArray(), 'id') ?: [0];
        $rows = db_connect()->table('payments p')->select('p.*, b.booking_code, b.expired_at, b.status AS booking_status, e.event_name, u.name')->join('bookings b', 'b.id=p.booking_id')->join('events e', 'e.id=b.event_id')->join('users u', 'u.id=b.user_id')->whereIn('b.event_id', $ids)->orderBy('p.id', 'DESC')->get()->getResultArray();
        return $this->page('manage/payments', ['title' => 'Verifikasi pembayaran', 'payments' => $rows]);
    }
    public function users()
    {
        return $this->page('manage/users', ['title' => 'Pengguna & role', 'users' => (new UserModel())->select('users.*, roles.role_name')->join('roles', 'roles.id=users.role_id')->findAll(), 'roles' => db_connect()->table('roles')->get()->getResultArray()]);
    }
    public function saveUser(int $id = 0)
    {
        return $this->action(function () use ($id) {
            $data = [];
            foreach (['name', 'email', 'phone', 'role_id', 'status'] as $key) $data[$key] = trim((string) $this->request->getPost($key));
            $data['email'] = strtolower($data['email']);
            $this->valid($data, ['name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[190]', 'phone' => 'permit_empty|max_length[30]', 'role_id' => 'required|is_natural_no_zero|is_not_unique[roles.id]', 'status' => 'required|in_list[active,inactive]']);
            $existing = db_connect()->table('users')->where('email', $data['email'])->where('id !=', $id)->countAllResults();
            if ($existing) throw new \DomainException('Email sudah digunakan.');
            $model = new UserModel();
            if ($id && !$model->find($id)) throw new \DomainException('Pengguna tidak ditemukan.');
            if ($id === (int) $this->actor()['id'] && ($data['status'] !== 'active' || (int) $data['role_id'] !== (int) $this->actor()['role_id'])) throw new \DomainException('Anda tidak dapat mengubah role atau menonaktifkan akun sendiri.');
            $password = (string) $this->request->getPost('password');
            if (!$id || $password !== '') { if (strlen($password) < 10 || strlen($password) > 200) throw new \DomainException('Password minimal 10 karakter.'); $data['password'] = password_hash($password, PASSWORD_DEFAULT); }
            if ($id) $model->update($id, $data); else $model->insert($data);
            Access::audit((int) $this->actor()['id'], 'user.saved', $data['email']);
        }, '/manage/users');
    }
    public function categories() { return $this->page('manage/categories', ['title' => 'Kategori acara', 'categories' => db_connect()->table('event_categories')->get()->getResultArray()]); }
    public function saveCategory(int $id = 0)
    {
        return $this->action(function () use ($id) {
            $data = ['category_name' => trim((string) $this->request->getPost('category_name')), 'description' => trim((string) $this->request->getPost('description'))];
            $this->valid($data, ['category_name' => 'required|max_length[80]', 'description' => 'permit_empty|max_length[255]']);
            if (db_connect()->table('event_categories')->where('category_name', $data['category_name'])->where('id !=', $id)->countAllResults()) throw new \DomainException('Nama kategori sudah digunakan.');
            if ($id) db_connect()->table('event_categories')->where('id', $id)->update($data); else db_connect()->table('event_categories')->insert($data);
            Access::audit((int) $this->actor()['id'], 'category.saved', $data['category_name']);
        }, '/manage/categories');
    }
    public function checkin()
    {
        $events = $this->scopedEvents(true)->get()->getResultArray();
        $ids = array_column($events, 'id') ?: [0];
        $history = db_connect()->table('check_ins c')->select('c.checkin_time, t.ticket_code, t.attendee_name, e.event_name, u.name AS officer_name')->join('e_tickets t', 't.id=c.e_ticket_id')->join('booking_items i', 'i.id=t.booking_item_id')->join('bookings b', 'b.id=i.booking_id')->join('events e', 'e.id=b.event_id')->join('users u', 'u.id=c.officer_id')->whereIn('b.event_id', $ids)->orderBy('c.id', 'DESC')->limit(50)->get()->getResultArray();
        return $this->page('manage/checkin', ['title' => 'Check-in peserta', 'events' => $events, 'history' => $history]);
    }
    public function processCheckin() { return $this->action(function () {
        $eventId = (int) $this->request->getPost('event_id');
        $ticket = (new BookingService())->checkin($this->actor(), $eventId, trim((string) $this->request->getPost('token')));
        return 'Check-in berhasil: ' . $ticket['attendee_name'] . ' (' . $ticket['ticket_code'] . ')';
    }, '/officer/check-in'); }
}
