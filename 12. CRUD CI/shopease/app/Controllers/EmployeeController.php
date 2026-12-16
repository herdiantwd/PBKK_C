<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EmployeeController extends BaseController
{
    public function index(): string
    {
        return view('employees/index', [
            'title' => 'Data karyawan',
            'employees' => (new EmployeeModel())->orderBy('employee_code', 'ASC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('employees/form', ['title' => 'Tambah karyawan', 'employee' => null]);
    }

    public function store()
    {
        return $this->persist();
    }

    public function show(int $id): string
    {
        return view('employees/show', ['title' => 'Detail karyawan', 'employee' => $this->findEmployee($id)]);
    }

    public function edit(int $id): string
    {
        return view('employees/form', ['title' => 'Ubah karyawan', 'employee' => $this->findEmployee($id)]);
    }

    public function update(int $id)
    {
        $this->findEmployee($id);
        return $this->persist($id);
    }

    public function confirmDelete(int $id): string
    {
        return view('employees/delete', ['title' => 'Hapus karyawan', 'employee' => $this->findEmployee($id)]);
    }

    public function delete(int $id)
    {
        $this->findEmployee($id);
        if (!(new EmployeeModel())->delete($id)) {
            return redirect()->to('/admin/karyawan')->with('error', 'Data belum dapat dihapus.');
        }
        return redirect()->to('/admin/karyawan')->with('success', 'Data karyawan berhasil dihapus.');
    }

    private function findEmployee(int $id): array
    {
        $employee = (new EmployeeModel())->find($id);
        if (!$employee) { throw PageNotFoundException::forPageNotFound(); }
        return $employee;
    }

    private function persist(?int $id = null)
    {
        $model = new EmployeeModel();
        $input = [];
        foreach (['employee_code', 'name', 'email', 'position', 'phone', 'status'] as $field) {
            $value = $this->request->getPost($field);
            $input[$field] = is_string($value) ? $value : '';
        }
        $formUrl = $id === null ? '/admin/karyawan/tambah' : '/admin/karyawan/' . $id . '/ubah';
        try {
            $result = $model->saveEmployee($input, $id);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $exception) {
            log_message('error', 'Penyimpanan karyawan gagal: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to($formUrl)->with('form', $input)
                ->with('error', 'Data belum tersimpan. Periksa keunikan kode dan email, lalu coba kembali.');
        }
        if ($result === false) {
            return redirect()->to($formUrl)->with('form', $input)->with('errors', $model->errors());
        }
        $employeeId = $id ?? (int) $result;
        return redirect()->to('/admin/karyawan/' . $employeeId)
            ->with('success', $id === null ? 'Karyawan berhasil ditambahkan.' : 'Data karyawan berhasil diperbarui.');
    }
}
