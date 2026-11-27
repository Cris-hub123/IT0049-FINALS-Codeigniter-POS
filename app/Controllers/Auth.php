<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function index(): string
    {
        return view('auth/login', ['title' => 'Login']);
    }

    public function login(): RedirectResponse
    {
        $postedUsername = $this->request->getPost('username');
        $postedPassword = $this->request->getPost('password');
        $username = is_string($postedUsername) ? trim($postedUsername) : '';
        $password = is_string($postedPassword) ? $postedPassword : '';
        $data = ['username' => $username, 'password' => $password];

        // Validate explicitly and retain only safe input. withInput() would retain the password.
        if (! $this->validateData($data, [
            'username' => ['label' => 'Username', 'rules' => 'required|min_length[3]|max_length[50]|regex_match[/^[A-Za-z0-9_.-]+$/D]'],
            'password' => ['label' => 'Password', 'rules' => 'required|max_length[72]'],
        ])) {
            return redirect()->to(site_url('login'))
                ->with('login_username', $username)
                ->with('login_errors', $this->validator->getErrors());
        }

        $key = 'pos_login_' . hash('sha256', $this->request->getIPAddress() . chr(0) . mb_strtolower($username));
        $policy = config('POS');
        if (! service('throttler')->check($key, $policy->loginAttemptCapacity, $policy->loginAttemptWindow)) {
            return redirect()->to(site_url('login'))->with('login_username', $username)
                ->with('error', 'Too many login attempts. Please wait a minute before trying again.');
        }
        if (str_contains($password, chr(0)) || strlen($password) > 72) {
            return redirect()->to(site_url('login'))->with('login_username', $username)
                ->with('error', 'Invalid username or password. Please try again.');
        }

        $user = (new UserModel())->where('username', $username)->first();
        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->to(site_url('login'))
                ->with('login_username', $username)
                ->with('error', 'Invalid username or password. Please try again.');
        }

        $session = session();
        $session->remove(['login_username', 'login_errors', 'error', '_ci_old_input']);
        $session->regenerate(true);
        $session->set([
            'isLoggedIn' => true,
            'user_id' => (int) $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
        ]);

        return redirect()->to(site_url('dashboard'))->with('message', 'You are now logged in.');
    }

    public function logout(): RedirectResponse
    {
        $session = session();
        $session->destroy();
        $_SESSION = [];
        session_id('');
        service('superglobals')->unsetCookie(config('Session')->cookieName);
        $session->start();
        $session->regenerate(true);
        $session->setFlashdata('message', 'You have been logged out.');

        return redirect()->to(site_url('login'));
    }
}
