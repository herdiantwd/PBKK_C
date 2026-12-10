<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = (new UserModel())->withRole((int) session()->get('user_id'));
        if (!$user || $user['status'] !== 'active') {
            session()->remove('user_id');
            return redirect()->to('/login')->with('error', 'Silakan masuk untuk melanjutkan.');
        }
        if ($arguments && !in_array($user['role_name'], $arguments, true)) return service('response')->setStatusCode(403)->setBody('Akses ditolak.');
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) { $response->setHeader('Cache-Control', 'no-store, private'); }
}
