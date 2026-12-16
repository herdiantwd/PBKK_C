<?php
namespace Config;
class Database extends \CodeIgniter\Database\Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';
    public array $default = [
        'DSN' => '', 'hostname' => '127.0.0.1', 'username' => 'root', 'password' => '',
        'database' => 'db_shopease_12', 'DBDriver' => 'MySQLi', 'DBPrefix' => '',
        'pConnect' => false, 'DBDebug' => true, 'charset' => 'utf8mb4',
        'DBCollat' => 'utf8mb4_unicode_ci', 'port' => 3306,
        'strictOn' => true, 'failover' => [],
        'dateFormat' => ['date' => 'Y-m-d', 'datetime' => 'Y-m-d H:i:s', 'time' => 'H:i:s'],
    ];

    public function __construct()
    {
        parent::__construct();
        if ($this->default['DBDriver'] === 'SQLite3') {
            // SQLite lokal tidak memakai kredensial server MySQL dari .env.
            $this->default['password'] = '';
            $this->default['foreignKeys'] = true;
            $this->default['busyTimeout'] = 5000;
        }
    }
}
