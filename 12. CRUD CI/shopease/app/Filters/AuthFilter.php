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
        helper(['url', 'form']);
        $id = session()->get('user_id');
        $user = $id ? (new UserModel())->find($id) : null;
        if (!$user || (int) $user['is_active'] !== 1) {
            session()->remove('user_id');
            return redirect()->to('/login')->with('error', 'Silakan masuk untuk membuka halaman akun.');
        }
        // Role dibaca ulang dari database, bukan dari input atau salinan sesi.
        if ($arguments && !in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody(view('account/forbidden', ['title' => 'Akses terbatas']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, private');
    }
}
