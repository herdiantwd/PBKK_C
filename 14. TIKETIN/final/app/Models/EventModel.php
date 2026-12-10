<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $allowedFields = ['organizer_id', 'category_id', 'event_name', 'slug', 'description', 'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'city', 'status'];
    protected $useTimestamps = true;

    public function catalog(string $query = '', string $category = '', string $city = '', string $sort = 'date'): array
    {
        $ticketTable = $this->db->prefixTable('ticket_categories');
        $eventTable = $this->db->prefixTable('events');
        $this->select('events.*, event_categories.category_name, (SELECT MIN(price) FROM ' . $ticketTable . ' WHERE event_id=' . $eventTable . '.id AND status=\'active\') AS starting_price, (SELECT COALESCE(SUM(sold_qty),0) FROM ' . $ticketTable . ' WHERE event_id=' . $eventTable . '.id) AS sold')
            ->join('event_categories', 'event_categories.id=events.category_id')->where('events.status', 'published')->where('event_date >=', date('Y-m-d'));
        if ($query !== '') $this->groupStart()->like('event_name', $query)->orLike('venue', $query)->groupEnd();
        if ($category !== '') $this->where('category_id', $category);
        if ($city !== '') $this->where('city', $city);
        return $this->orderBy(match ($sort) { 'newest' => 'events.created_at DESC', 'popular' => 'sold DESC', default => 'event_date ASC' })->findAll(60);
    }
}
