<?php
namespace Config;
class Database extends \CodeIgniter\Database\Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';
    public array $default = [
        'database' => WRITEPATH . 'store.sqlite',
        'DBDriver' => 'SQLite3', 'DBPrefix' => '', 'DBDebug' => true,
        'foreignKeys' => true, 'busyTimeout' => 5000,
        'dateFormat' => ['date' => 'Y-m-d', 'datetime' => 'Y-m-d H:i:s', 'time' => 'H:i:s'],
    ];
}
