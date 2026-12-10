<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketin extends Migration
{
    private function table(string $name, array $columns, array $foreign = [], array $unique = [], array $indexes = []): void
    {
        $fields = ['id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true]];
        foreach ($columns as $column => $definition) {
            $fields[$column] = $definition;
        }
        $this->forge->addField($fields);
        $this->forge->addKey('id', true);
        foreach ($unique as $key) $this->forge->addUniqueKey($key);
        foreach ($indexes as $key) $this->forge->addKey($key);
        foreach ($foreign as $column => $target) $this->forge->addForeignKey($column, $target, 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable($name, true, $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB'] : []);
    }

    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true];
        $str = fn(int $size = 255) => ['type' => 'VARCHAR', 'constraint' => $size];
        $text = ['type' => 'TEXT'];
        $date = ['type' => 'DATETIME'];
        $nullableDate = ['type' => 'DATETIME', 'null' => true];
        $qty = ['type' => 'INT', 'unsigned' => true, 'default' => 0];
        $amount = ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0];
        $this->table('roles', ['role_name' => $str(30), 'description' => $str()], [], ['role_name']);
        $this->table('users', ['role_id' => $id, 'name' => $str(120), 'email' => $str(190), 'password' => $str(), 'phone' => $str(30) + ['default' => ''], 'status' => $str(20) + ['default' => 'active'], 'created_at' => $date, 'updated_at' => $date], ['role_id' => 'roles'], ['email']);
        $this->table('event_categories', ['category_name' => $str(80), 'description' => $str() + ['default' => '']], [], ['category_name']);
        $this->table('events', ['organizer_id' => $id, 'category_id' => $id, 'event_name' => $str(160), 'slug' => $str(190), 'description' => $text, 'poster' => $str() + ['default' => ''], 'event_date' => ['type' => 'DATE'], 'start_time' => ['type' => 'TIME'], 'end_time' => ['type' => 'TIME'], 'venue' => $str(160), 'address' => $str(), 'city' => $str(80), 'status' => $str(20), 'created_at' => $date, 'updated_at' => $date], ['organizer_id' => 'users', 'category_id' => 'event_categories'], ['slug'], ['status', 'event_date']);
        $this->table('ticket_categories', ['event_id' => $id, 'ticket_name' => $str(80), 'price' => $amount, 'quota' => $qty, 'reserved_qty' => $qty, 'sold_qty' => $qty, 'max_per_order' => ['type' => 'INT', 'default' => 5], 'sale_start' => $date, 'sale_end' => $date, 'status' => $str(20)], ['event_id' => 'events'], [], ['event_id']);
        $this->table('bookings', ['booking_code' => $str(40), 'user_id' => $id, 'event_id' => $id, 'booking_date' => $date, 'subtotal' => $amount, 'admin_fee' => $amount, 'discount' => $amount, 'total_amount' => $amount, 'status' => $str(20), 'expired_at' => $date], ['user_id' => 'users', 'event_id' => 'events'], ['booking_code'], [['status', 'expired_at'], 'user_id']);
        $this->table('booking_items', ['booking_id' => $id, 'ticket_category_id' => $id, 'quantity' => $qty, 'unit_price' => $amount, 'subtotal' => $amount, 'attendees' => $text], ['booking_id' => 'bookings', 'ticket_category_id' => 'ticket_categories']);
        $this->table('payments', ['booking_id' => $id, 'payment_reference' => $str(80), 'payment_method' => $str(30), 'amount' => $amount, 'payment_status' => $str(20), 'proof_reference' => $str() + ['default' => ''], 'paid_at' => $nullableDate, 'created_at' => $date], ['booking_id' => 'bookings'], ['payment_reference'], ['booking_id']);
        $this->table('e_tickets', ['booking_item_id' => $id, 'ticket_code' => $str(40), 'attendee_name' => $str(120), 'attendee_email' => $str(190), 'qr_token' => $str(64), 'status' => $str(20), 'issued_at' => $date], ['booking_item_id' => 'booking_items'], ['ticket_code', 'qr_token']);
        $this->table('check_ins', ['e_ticket_id' => $id, 'officer_id' => $id, 'checkin_time' => $date, 'status' => $str(20)], ['e_ticket_id' => 'e_tickets', 'officer_id' => 'users'], ['e_ticket_id']);
        $this->table('payment_logs', ['payment_id' => $id, 'gateway_event_id' => $str(100), 'payload' => $text, 'signature_valid' => ['type' => 'INT', 'default' => 0], 'processed_at' => $date], ['payment_id' => 'payments'], ['gateway_event_id']);
        $this->table('activity_logs', ['user_id' => $id + ['null' => true], 'activity' => $str(80), 'description' => $text, 'ip_address' => $str(45), 'created_at' => $date], ['user_id' => 'users'], [], ['created_at']);
        $this->table('event_officers', ['event_id' => $id, 'officer_id' => $id, 'assigned_at' => $date], ['event_id' => 'events', 'officer_id' => 'users'], [['event_id', 'officer_id']]);
    }

    public function down()
    {
        foreach (['event_officers', 'activity_logs', 'payment_logs', 'check_ins', 'e_tickets', 'payments', 'booking_items', 'bookings', 'ticket_categories', 'events', 'event_categories', 'users', 'roles'] as $table) $this->forge->dropTable($table, true);
    }
}
