<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('isLoggedIn') !== true || ! session('user_id')) {
            return redirect()->to(site_url('login'))->setHeader('Cache-Control', 'no-store, private');
        }
        $staff = (new \App\Models\UserModel())->publicRecord((int) session('user_id'));
        if ($staff === null) {
            session()->remove(['isLoggedIn', 'user_id', 'username', 'full_name']);
            session()->regenerate(true);
            return redirect()->to(site_url('login'))->with('error', 'Your staff account is no longer available.')
                ->setHeader('Cache-Control', 'no-store, private');
        }
        session()->set(['username' => $staff['username'], 'full_name' => $staff['full_name']]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, private');
        $response->setHeader('Pragma', 'no-cache');
    }
}
