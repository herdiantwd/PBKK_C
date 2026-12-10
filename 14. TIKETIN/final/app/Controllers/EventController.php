<?php
namespace App\Controllers;
use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EventController extends AppController
{
    public function index()
    {
        $filters = ['q' => substr((string) $this->request->getGet('q'), 0, 120), 'category' => (string) $this->request->getGet('category'), 'city' => (string) $this->request->getGet('city'), 'sort' => (string) $this->request->getGet('sort')];
        return $this->page('events/index', ['title' => 'Jelajah acara', 'events' => (new EventModel())->catalog($filters['q'], $filters['category'], $filters['city'], $filters['sort']), 'categories' => db_connect()->table('event_categories')->get()->getResultArray(), 'cities' => db_connect()->table('events')->distinct()->select('city')->where('status', 'published')->get()->getResultArray(), 'filters' => $filters]);
    }
    public function show(string $slug)
    {
        (new \App\Services\BookingService())->expireDue();
        $event = (new EventModel())->where(['slug' => $slug, 'status' => 'published'])->first();
        if (!$event) throw PageNotFoundException::forPageNotFound();
        $tickets = db_connect()->table('ticket_categories')->where(['event_id' => $event['id'], 'status' => 'active'])->orderBy('price')->get()->getResultArray();
        return $this->page('events/show', ['title' => $event['event_name'], 'event' => $event, 'tickets' => $tickets]);
    }
    public function poster(string $filename)
    {
        if (!preg_match('/^[a-zA-Z0-9_.-]+\.(jpg|jpeg|png|webp)$/D', $filename)) throw PageNotFoundException::forPageNotFound();
        $path = WRITEPATH . 'uploads/' . $filename;
        if (!is_file($path)) throw PageNotFoundException::forPageNotFound();
        return $this->response->setHeader('Content-Type', mime_content_type($path))->setHeader('X-Content-Type-Options', 'nosniff')->setBody(file_get_contents($path));
    }
}
