<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Services\Access;

class AuthController extends AppController
{
    public function login() { return $this->page('auth', ['title' => 'Masuk', 'register' => false]); }
    public function register() { return $this->page('auth', ['title' => 'Buat akun', 'register' => true]); }
    public function processLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $key = 'login_' . hash('sha256', $this->request->getIPAddress() . $email);
        $attempts = (int) cache($key);
        if ($attempts >= 8) return redirect()->to('/login')->with('error', 'Terlalu banyak percobaan. Coba lagi dalam 10 menit.');
        $model = new UserModel();
        $row = $model->where('email', $email)->first();
        if (!$row || $row['status'] !== 'active' || !password_verify((string) $this->request->getPost('password'), $row['password'])) {
            cache()->save($key, $attempts + 1, 600);
            return redirect()->to('/login')->with('error', 'Email atau password tidak sesuai.');
        }
        cache()->delete($key);
        session()->regenerate(true);
        session()->set('user_id', (int) $row['id']);
        Access::audit((int) $row['id'], 'auth.login', 'Login berhasil');
        return redirect()->to('/dashboard');
    }
    public function processRegister()
    {
        return $this->action(function () {
            $data = ['name' => trim((string) $this->request->getPost('name')), 'email' => strtolower(trim((string) $this->request->getPost('email'))), 'password' => (string) $this->request->getPost('password'), 'phone' => trim((string) $this->request->getPost('phone'))];
            $this->valid($data, ['name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[190]|is_unique[users.email]', 'password' => 'required|min_length[10]|max_length[200]', 'phone' => 'permit_empty|max_length[30]']);
            $role = db_connect()->table('roles')->where('role_name', 'customer')->get()->getRowArray();
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            (new UserModel())->insert($data + ['role_id' => $role['id'], 'status' => 'active']);
            return 'Akun berhasil dibuat. Silakan masuk.';
        }, '/login');
    }
    public function logout() { session()->destroy(); return redirect()->to('/login'); }
    public function profile() { return $this->page('profile', ['title' => 'Profil saya']); }
    public function updateProfile()
    {
        return $this->action(function () {
            $user = $this->actor();
            $data = ['name' => trim((string) $this->request->getPost('name')), 'phone' => trim((string) $this->request->getPost('phone'))];
            $this->valid($data, ['name' => 'required|max_length[120]', 'phone' => 'permit_empty|max_length[30]']);
            $password = (string) $this->request->getPost('password');
            if ($password !== '') {
                if (!password_verify((string) $this->request->getPost('current_password'), $user['password']) || strlen($password) < 10 || strlen($password) > 200) throw new \DomainException('Password lama tidak cocok atau password baru kurang dari 10 karakter.');
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                session()->regenerate(true);
            }
            (new UserModel())->update($user['id'], $data);
            Access::audit((int) $user['id'], 'user.profile', 'Profil diperbarui');
        }, '/profile');
    }
}
