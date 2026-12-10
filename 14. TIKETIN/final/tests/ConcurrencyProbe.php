<?php
/** Optional integration probe: php tests/ConcurrencyProbe.php (MySQL/MariaDB only). */
define('FCPATH', dirname(__DIR__) . '/public/');
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require FCPATH . '../vendor/autoload.php';
(new CodeIgniter\Config\DotEnv(dirname(FCPATH)))->load();
define('ENVIRONMENT', $_ENV['CI_ENVIRONMENT'] ?? getenv('CI_ENVIRONMENT') ?: 'production');
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

$config = config('Database');
if ($config->default['DBDriver'] !== 'MySQLi') throw new RuntimeException('Probe memerlukan MySQLi.');
if (ENVIRONMENT === 'production') throw new RuntimeException('Probe tidak boleh dijalankan di production.');
$mode = $argv[1] ?? 'parent';
$database = $argv[2] ?? ('tiketin_race_' . bin2hex(random_bytes(5)));
if (!preg_match('/^tiketin_race_[a-f0-9]{10}$/D', $database)) throw new RuntimeException('Nama database probe tidak valid.');
$serverConfig = $config->default; $serverConfig['database'] = '';
$config->default['database'] = $database;

if ($mode !== 'parent') {
    while (microtime(true) < (float) $argv[3]) usleep(10000);
    $db = db_connect(); $service = new App\Services\BookingService();
    try {
        if ($mode === 'order') {
            $actor = (new App\Models\UserModel())->withRole(4);
            $service->create($actor, 1, 1, [['name' => 'Race participant', 'email' => 'race@example.test']]);
        } elseif ($mode === 'checkin') {
            $actor = (new App\Models\UserModel())->withRole(3);
            $token = $db->table('e_tickets')->get()->getRowArray()['qr_token'];
            $service->checkin($actor, 1, $token);
        } else throw new RuntimeException('Mode probe tidak dikenal.');
        echo 'SUCCESS'; exit(0);
    } catch (DomainException) { echo 'REJECTED'; exit(0); }
}

$server = Config\Database::connect($serverConfig, false);
$server->query('CREATE DATABASE `' . $database . '` CHARACTER SET utf8mb4');
try {
    $db = db_connect();
    $migrations = service('migrations', null, $db, false); $migrations->setNamespace('App')->latest();
    $_ENV['tiketin.seedPassword'] = 'Concurrency-probe-password';
    ob_start(); Config\Database::seeder()->call(App\Database\Seeds\DemoSeeder::class); ob_end_clean();
    $db->table('ticket_categories')->where('id', 1)->update(['quota' => 1]);
    $parallel = static function (string $mode) use ($database): array {
        $workers = []; $barrier = (string) (microtime(true) + 3);
        for ($i = 0; $i < 8; $i++) {
            $process = proc_open([PHP_BINARY, '-c', php_ini_loaded_file(), __FILE__, $mode, $database, $barrier], [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
            if (!is_resource($process)) throw new RuntimeException('Worker gagal dimulai.');
            fclose($pipes[0]); $workers[] = [$process, $pipes];
        }
        $results = [];
        foreach ($workers as [$process, $pipes]) {
            $out = stream_get_contents($pipes[1]); $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]); fclose($pipes[2]); $exit = proc_close($process);
            if ($exit !== 0 || !in_array($out, ['SUCCESS', 'REJECTED'], true)) throw new RuntimeException('Worker gagal: ' . $error . $out);
            $results[] = $out;
        }
        if (count(array_filter($results, static fn($r) => $r === 'SUCCESS')) !== 1) throw new RuntimeException('Harus ada tepat satu worker sukses: ' . json_encode($results));
        return $results;
    };
    $parallel('order');
    if ($db->table('bookings')->countAllResults() !== 1) throw new RuntimeException('Jumlah booking tidak konsisten.');
    $booking = $db->table('bookings')->get()->getRowArray(); $payment = $db->table('payments')->get()->getRowArray();
    $service = new App\Services\BookingService();
    $service->submitProof((new App\Models\UserModel())->withRole(4), $booking['booking_code'], 'Race reference');
    $service->verify((new App\Models\UserModel())->withRole(1), (int) $payment['id'], true);
    $parallel('checkin');
    if ($db->table('check_ins')->countAllResults() !== 1) throw new RuntimeException('Check-in ganda terdeteksi.');
    echo "PASS: 8 booking serentak untuk kuota 1 menghasilkan tepat 1 booking; 8 check-in serentak menghasilkan tepat 1 check-in.\n";
} finally {
    // Hanya database acak yang dibuat probe ini yang dihapus.
    if (isset($db)) $db->close();
    $server->query('DROP DATABASE `' . $database . '`'); $server->close();
}
