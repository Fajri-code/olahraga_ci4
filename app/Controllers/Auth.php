<?php

namespace App\Controllers;

class Auth extends BaseController
{
    protected $helpers = ['form'];

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title'      => 'Login Admin',
            'validation' => service('validation'),
        ]);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminUsername = 'admin';
        $adminPassword = 'admin123';

        if ($username === $adminUsername && $password === $adminPassword) {
            session()->set([
                'isLoggedIn' => true,
                'adminName'  => 'Admin',
            ]);

            return redirect()->to('/dashboard')->with('success', 'Login berhasil. Selamat datang.');
        }

        return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
