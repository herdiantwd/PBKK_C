<?php

namespace App\Services;

use CodeIgniter\Exceptions\PageNotFoundException;

class Access
{
    public static function event(array $actor, int $id, bool $checkin = false): array
    {
        $event = db_connect()->table('events')->where('id', $id)->get()->getRowArray();
        if (!$event) throw PageNotFoundException::forPageNotFound();
        $allowed = $actor['status'] === 'active' && ($actor['role_name'] === 'admin' || ($actor['role_name'] === 'organizer' && (int) $event['organizer_id'] === (int) $actor['id']));
        if ($checkin && $actor['role_name'] === 'officer' && $actor['status'] === 'active') $allowed = db_connect()->table('event_officers')->where(['event_id' => $id, 'officer_id' => $actor['id']])->countAllResults() > 0;
        if (!$allowed) throw new \DomainException('Anda tidak memiliki akses ke acara ini.');
        return $event;
    }

    public static function audit(?int $user, string $action, string $description): void
    {
        db_connect()->table('activity_logs')->insert(['user_id' => $user, 'activity' => $action, 'description' => $description, 'ip_address' => is_cli() ? 'CLI' : service('request')->getIPAddress(), 'created_at' => date('Y-m-d H:i:s')]);
    }
}
