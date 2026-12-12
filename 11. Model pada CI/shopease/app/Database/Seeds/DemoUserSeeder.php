<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run()
    {
        $password = (string) env('shopease.demoPassword', '');
        if ($password === '') {
            echo "Seeder role dilewati. Isi shopease.demoPassword di .env jika membutuhkan akun demo.\n";
            return;
        }
        if (ENVIRONMENT === 'production' || strlen($password) < 8 || strlen($password) > 72) {
            throw new \RuntimeException('Seeder hanya untuk development/testing; password harus 8-72 byte.');
        }
        $model = new UserModel();
        foreach (['customer' => 'Customer Contoh', 'admin' => 'Administrator Contoh', 'operator' => 'Operator Contoh'] as $role => $name) {
            $email = $role . '@shopease.test';
            if ($model->findByEmail($email)) { continue; }
            if (!$model->insert(['name' => $name, 'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT), 'role' => $role, 'is_active' => 1])) {
                throw new \RuntimeException('Akun demo gagal dibuat.');
            }
        }
        echo "Akun demo tersedia. Akun yang sudah ada tidak diubah.\n";
    }
}
