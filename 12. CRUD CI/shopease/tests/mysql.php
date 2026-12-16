<?php

/** Tes Model pada skema MySQL/MariaDB terpisah; memerlukan izin CREATE DATABASE. */
$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
define('FCPATH', $root . 'public' . DIRECTORY_SEPARATOR);
define('ENVIRONMENT', 'development');
chdir($root);

$host = getenv('SHOPEASE_TEST_MYSQL_HOST') ?: '127.0.0.1';
$port = (int) (getenv('SHOPEASE_TEST_MYSQL_PORT') ?: 3306);
$username = getenv('SHOPEASE_TEST_MYSQL_USER') ?: 'root';
$password = getenv('SHOPEASE_TEST_MYSQL_PASSWORD') ?: '';
$schema = 'shopease_test_' . bin2hex(random_bytes(8));
$connection = new mysqli($host, $username, $password, '', $port);
$connection->query("CREATE DATABASE `$schema` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

try {
    foreach (['hostname' => $host, 'port' => $port, 'username' => $username,
        'password' => $password, 'database' => $schema, 'DBDriver' => 'MySQLi'] as $key => $value) {
        $_ENV['database.default.' . $key] = $value;
    }
    require $root . 'app/Config/Paths.php';
    $paths = new \Config\Paths();
    require $paths->systemDirectory . '/Boot.php';
    \CodeIgniter\Boot::bootConsole($paths);
    // Hindari password .env aplikasi menimpa password kosong akun tes.
    $config = config('Database');
    $config->default = array_replace($config->default, [
        'hostname' => $host, 'port' => $port, 'username' => $username,
        'password' => $password, 'database' => $schema, 'DBDriver' => 'MySQLi',
    ]);
    service('migrations')->latest();
    $model = new \App\Models\UserModel();
    $secret = 'Demo-' . bin2hex(random_bytes(12));
    $input = ['name' => 'Customer Uji', 'email' => '  UJI@EXAMPLE.TEST ',
        'password' => $secret, 'password_confirmation' => $secret, 'role' => 'admin'];
    $id = $model->registerCustomer($input);
    if (!$id) { throw new RuntimeException('Registrasi MySQL gagal: ' . implode('; ', $model->registrationErrors())); }
    $user = $model->find($id);
    if ($user['role'] !== 'customer' || $user['email'] !== 'uji@example.test'
        || $user['password_hash'] === $secret || !password_verify($secret, $user['password_hash'])
        || !$user['created_at'] || !$user['updated_at']) {
        throw new RuntimeException('Data pengguna tidak memenuhi aturan Model.');
    }
    if ($model->registerCustomer($input) !== false || !$model->registrationErrors()) {
        throw new RuntimeException('Email duplikat tidak ditolak.');
    }
    if (!$model->authenticate('UJI@example.test', $secret) || $model->authenticate('uji@example.test', 'salah')) {
        throw new RuntimeException('Pemeriksaan password gagal.');
    }
    $model->update($id, ['is_active' => 0]);
    if ($model->authenticate('uji@example.test', $secret) !== null) {
        throw new RuntimeException('Akun nonaktif berhasil masuk.');
    }
    $employees = new \App\Models\EmployeeModel();
    $data = ['employee_code' => ' se-001 ', 'name' => 'Karyawan Contoh', 'email' => ' KARYAWAN@EXAMPLE.TEST ', 'position' => 'Administrasi', 'phone' => '', 'status' => 'active'];
    $employeeId = $employees->saveEmployee($data);
    if (!$employeeId) { throw new RuntimeException('Create karyawan gagal: ' . implode('; ', $employees->errors())); }
    $employee = $employees->find($employeeId);
    if ($employee['employee_code'] !== 'SE-001' || $employee['email'] !== 'karyawan@example.test' || !$employee['created_at']) { throw new RuntimeException('Normalisasi atau timestamp karyawan gagal.'); }
    if ($employees->saveEmployee($data) !== false) { throw new RuntimeException('Data duplikat diterima.'); }
    $data['name'] = 'Karyawan Diperbarui';
    $data['status'] = 'inactive';
    if (!$employees->saveEmployee($data, (int) $employeeId) || $employees->find($employeeId)['name'] !== $data['name']) { throw new RuntimeException('Update karyawan gagal.'); }
    if (!$employees->delete($employeeId) || $employees->find($employeeId) !== null) { throw new RuntimeException('Delete karyawan gagal.'); }
    echo "PASS MySQL/MariaDB: autentikasi fondasi, migrasi employees, Create, Read, Update, Delete, normalisasi, unique, timestamps.\n";

} finally {
    // Nama skema dibuat sendiri di atas dan tidak pernah memakai database aplikasi.
    $connection->query("DROP DATABASE `$schema`");
    $connection->close();
}
