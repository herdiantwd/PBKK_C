<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateStore extends Migration
{
    public function up()
    {
        $this->db->query('CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, category TEXT NOT NULL,
            description TEXT NOT NULL, price INTEGER NOT NULL CHECK(price >= 0),
            stock INTEGER NOT NULL CHECK(stock >= 0), image TEXT NOT NULL, badge TEXT NOT NULL DEFAULT ""
        )');
        $this->db->query('CREATE TABLE orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT, reference TEXT NOT NULL UNIQUE,
            customer_name TEXT NOT NULL, email TEXT NOT NULL, phone TEXT NOT NULL,
            address TEXT NOT NULL, subtotal INTEGER NOT NULL, shipping INTEGER NOT NULL,
            total INTEGER NOT NULL, created_at TEXT NOT NULL
        )');
        $this->db->query('CREATE TABLE order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT, order_id INTEGER NOT NULL REFERENCES orders(id),
            product_id INTEGER NOT NULL REFERENCES products(id), name TEXT NOT NULL,
            price INTEGER NOT NULL, quantity INTEGER NOT NULL CHECK(quantity > 0)
        )');
    }
    public function down()
    {
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('products', true);
    }
}
