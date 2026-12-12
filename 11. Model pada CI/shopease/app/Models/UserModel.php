<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Services;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'email', 'password_hash', 'role', 'phone', 'is_active'];
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'password_hash' => 'required|max_length[255]',
        'role' => 'required|in_list[customer,admin,operator]',
        'is_active' => 'required|in_list[0,1]',
    ];
    private array $formErrors = [];

    public static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /** Registrasi publik selalu membuat customer; role dari browser diabaikan. */
    public function registerCustomer(array $input): int|false
    {
        $this->formErrors = [];
        $data = [
            'name' => is_string($input['name'] ?? null) ? trim($input['name']) : '',
            'email' => is_string($input['email'] ?? null) ? self::normalizeEmail($input['email']) : '',
            'password' => $input['password'] ?? '',
            'password_confirmation' => $input['password_confirmation'] ?? '',
        ];
        $validation = Services::validation(null, false);
        $validation->setRules([
            'name' => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.', 'max_length' => 'Nama maksimal 100 karakter.']],
            'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]',
                'errors' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email belum benar.', 'max_length' => 'Email maksimal 150 karakter.', 'is_unique' => 'Email sudah digunakan. Silakan masuk atau gunakan email lain.']],
            'password' => ['label' => 'Kata sandi', 'rules' => 'required|min_length[8]|max_length[72]',
                'errors' => ['required' => 'Kata sandi wajib diisi.', 'min_length' => 'Kata sandi minimal 8 karakter.', 'max_length' => 'Kata sandi maksimal 72 karakter.']],
            'password_confirmation' => ['label' => 'Konfirmasi kata sandi', 'rules' => 'required|matches[password]',
                'errors' => ['required' => 'Konfirmasi kata sandi wajib diisi.', 'matches' => 'Konfirmasi kata sandi tidak sama.']],
        ]);
        if (!$validation->run($data)) {
            $this->formErrors = $validation->getErrors();
            return false;
        }
        // Bcrypt hanya memproses 72 byte, termasuk untuk karakter multibyte.
        if (strlen($data['password']) > 72) {
            $this->formErrors['password'] = 'Kata sandi maksimal 72 byte; kurangi karakter yang digunakan.';
            return false;
        }
        try {
            $id = $this->insert([
                'name' => $data['name'], 'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
                'role' => 'customer', 'is_active' => 1,
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $exception) {
            // Unique index tetap melindungi dua registrasi bersamaan.
            if ($this->findByEmail($data['email'])) {
                $this->formErrors['email'] = 'Email sudah digunakan. Silakan masuk atau gunakan email lain.';
                return false;
            }
            throw $exception;
        }
        if ($id === false) {
            $this->formErrors = $this->errors();
            return false;
        }
        return (int) $id;
    }

    public function registrationErrors(): array
    {
        return $this->formErrors;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', self::normalizeEmail($email))->first();
    }

    /** Mengembalikan null untuk email, password, atau status akun yang tidak valid. */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $valid = password_verify($password, $user['password_hash'] ?? $dummyHash);
        if (!$user || !$valid || (int) $user['is_active'] !== 1) {
            return null;
        }
        unset($user['password_hash']);
        return $user;
    }
}
