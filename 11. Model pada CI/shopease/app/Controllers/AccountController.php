<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index()
    {
        return view('account/index', [
            'title' => 'Akun saya',
            'user' => (new UserModel())->find(session()->get('user_id')),
        ]);
    }

    public function workspace(string $role)
    {
        return view('account/workspace', [
            'title' => $role === 'admin' ? 'Ruang administrator' : 'Ruang operator',
            'user' => (new UserModel())->find(session()->get('user_id')),
        ]);
    }
}
