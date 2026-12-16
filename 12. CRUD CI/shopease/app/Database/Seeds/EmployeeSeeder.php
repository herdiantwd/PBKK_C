<?php

namespace App\Database\Seeds;

use App\Models\EmployeeModel;
use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $model = new EmployeeModel();
        if ($model->countAllResults() > 0) {
            echo "Data karyawan sudah ada; seeder dilewati.\n";
            return;
        }
        foreach ([
            ['employee_code' => 'SE-001', 'name' => 'Nadia Putri', 'email' => 'nadia@example.test', 'position' => 'Administrasi', 'phone' => '081200000001', 'status' => 'active'],
            ['employee_code' => 'SE-002', 'name' => 'Raka Pratama', 'email' => 'raka@example.test', 'position' => 'Operator Gudang', 'phone' => '081200000002', 'status' => 'active'],
            ['employee_code' => 'SE-003', 'name' => 'Dina Lestari', 'email' => 'dina@example.test', 'position' => 'Layanan Pelanggan', 'phone' => '', 'status' => 'inactive'],
        ] as $employee) {
            if (!$model->saveEmployee($employee)) { throw new \RuntimeException('Seeder karyawan gagal.'); }
        }
        echo "Tiga karyawan contoh ditambahkan.\n";
    }
}
