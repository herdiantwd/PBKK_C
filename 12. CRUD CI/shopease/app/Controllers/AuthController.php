<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        if (session()->has('user_id')) { return redirect()->to('/akun'); }
        return view('auth/login', ['title' => 'Masuk', 'mode' => 'login']);
    }

    public function register()
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        if (session()->has('user_id')) { return redirect()->to('/akun'); }
        return view('auth/register', ['title' => 'Daftar', 'mode' => 'register']);
    }

    public function processRegister()
    {
        $model = new UserModel();
        try {
            $id = $model->registerCustomer($this->request->getPost());
        } catch (\Throwable $exception) {
            log_message('error', 'Registrasi gagal: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to('/register')->with('error', 'Akun belum dapat dibuat. Silakan coba kembali.');
        }
        if ($id === false) {
            // Hanya nama dan email yang dipertahankan; password tidak disimpan ke flashdata.
            $safe = [];
            foreach (['name', 'email'] as $field) {
                $value = $this->request->getPost($field);
                $safe[$field] = is_string($value) ? $value : '';
            }
            return redirect()->to('/register')->with('form', $safe)->with('errors', $model->registrationErrors());
        }
        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan masuk dengan email dan kata sandimu.');
    }

    public function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user = null;
        if (is_string($email) && is_string($password) && strlen($email) <= 150 && strlen($password) <= 72) {
            $user = (new UserModel())->authenticate($email, $password);
        }
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Email atau kata sandi tidak sesuai, atau akun tidak aktif.')
                ->with('form', ['email' => is_string($email) ? $email : '']);
        }
        session()->regenerate(true);
        session()->set('user_id', (int) $user['id']);
        return redirect()->to('/akun');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->setHeader('Cache-Control', 'no-store');
    }
}
