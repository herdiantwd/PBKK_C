<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['employee_code', 'name', 'email', 'position', 'phone', 'status'];
    protected $validationRules = [
        'id' => 'permit_empty|is_natural_no_zero',
        'employee_code' => 'required|regex_match[/^[A-Z0-9-]{3,20}$/]|is_unique[employees.employee_code,id,{id}]',
        'name' => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]|is_unique[employees.email,id,{id}]',
        'position' => 'required|min_length[2]|max_length[80]',
        'phone' => 'permit_empty|regex_match[/^[0-9+() -]{8,20}$/]',
        'status' => 'required|in_list[active,inactive]',
    ];
    protected $validationMessages = [
        'employee_code' => [
            'required' => 'Kode karyawan wajib diisi.',
            'regex_match' => 'Kode harus 3–20 karakter: huruf besar, angka, atau tanda hubung.',
            'is_unique' => 'Kode karyawan sudah digunakan.',
        ],
        'name' => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.', 'max_length' => 'Nama maksimal 100 karakter.'],
        'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email belum benar.', 'max_length' => 'Email maksimal 150 karakter.', 'is_unique' => 'Email karyawan sudah digunakan.'],
        'position' => ['required' => 'Jabatan wajib diisi.', 'min_length' => 'Jabatan minimal 2 karakter.', 'max_length' => 'Jabatan maksimal 80 karakter.'],
        'phone' => ['regex_match' => 'Telepon harus 8–20 karakter angka atau simbol + ( ) dan tanda hubung.'],
        'status' => ['required' => 'Status wajib dipilih.', 'in_list' => 'Status karyawan tidak valid.'],
    ];

    /** Normalisasi dan whitelist input sebelum operasi Create atau Update. */
    public function saveEmployee(array $input, ?int $id = null): int|bool
    {
        $data = [];
        foreach ($this->allowedFields as $field) {
            $value = $input[$field] ?? '';
            $data[$field] = is_string($value) ? trim($value) : '';
        }
        $data['employee_code'] = strtoupper($data['employee_code']);
        $data['email'] = strtolower($data['email']);
        if ($id !== null) {
            // ID berasal dari route tervalidasi; digunakan untuk pengecualian unique milik sendiri.
            $data['id'] = $id;
            return $this->update($id, $data);
        }
        return $this->insert($data);
    }
}
