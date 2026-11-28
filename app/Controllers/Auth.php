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

        $username = trim((string) $this->request->getPost('username'));
        $password = trim((string) $this->request->getPost('password'));

        $userModel = new \App\Models\UserModel();

        // 1. Pastikan tabel users ada jika belum dibuat
        $db = \Config\Database::connect();
        if (! $db->tableExists('users')) {
            $forge = \Config\Database::forge();
            $forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'nama' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                ],
                'username' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                ],
                'password' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                ],
                'role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '20',
                    'default'    => 'admin',
                ],
            ]);
            $forge->addKey('id', true);
            $forge->createTable('users', true);
        }

        // 2. Cari user (case-insensitive)
        $user = $userModel->where('LOWER(username)', strtolower($username))->first();

        // 3. Jika mencoba login dengan admin / admin123
        if (strtolower($username) === 'admin' && $password === 'admin123') {
            if (! $user) {
                // Buat user admin otomatis
                $hashed = password_hash('admin123', PASSWORD_DEFAULT);
                $newId = $userModel->insert([
                    'nama'     => 'Admin Sport Center',
                    'username' => 'admin',
                    'password' => $hashed,
                    'role'     => 'admin',
                ]);
                $user = [
                    'id'       => $newId,
                    'nama'     => 'Admin Sport Center',
                    'username' => 'admin',
                    'role'     => 'admin',
                ];
            } else {
                // Update password admin jika hash sebelumnya berbeda
                $userModel->update($user['id'], [
                    'password' => password_hash('admin123', PASSWORD_DEFAULT),
                ]);
            }

            session()->set([
                'isLoggedIn' => true,
                'adminName'  => $user['nama'] ?? 'Admin Sport Center',
                'role'       => $user['role'] ?? 'admin',
            ]);
            return redirect()->to('/dashboard')->with('success', 'Login berhasil. Selamat datang!');
        }

        // 4. Verifikasi user biasa lainnya
        if ($user) {
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                session()->set([
                    'isLoggedIn' => true,
                    'adminName'  => $user['nama'],
                    'role'       => $user['role'],
                ]);
                return redirect()->to('/dashboard')->with('success', 'Login berhasil. Selamat datang, ' . $user['nama'] . '.');
            }
        }

        return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }

    public function initAdmin()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        // 1. Buat tabel users jika belum ada
        if (! $db->tableExists('users')) {
            $forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'nama' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                ],
                'username' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                ],
                'password' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                ],
                'role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '20',
                    'default'    => 'admin',
                ],
            ]);
            $forge->addKey('id', true);
            $forge->createTable('users', true);
        }

        // 2. Cek apakah user admin sudah ada atau belum
        $userModel = new \App\Models\UserModel();
        $existing = $userModel->where('username', 'admin')->first();

        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);

        if (! $existing) {
            $userModel->insert([
                'nama'     => 'Admin Sport Center',
                'username' => 'admin',
                'password' => $hashedPassword,
                'role'     => 'admin',
            ]);
            $msg = 'Akun admin baru berhasil dibuat!';
        } else {
            $userModel->update($existing['id'], [
                'password' => $hashedPassword,
                'role'     => 'admin',
            ]);
            $msg = 'Password akun admin berhasil di-reset!';
        }

        return '<div style="font-family:sans-serif;max-width:500px;margin:50px auto;padding:24px;border:1px solid #ddd;border-radius:12px;background:#f8f9fa;box-shadow:0 4px 12px rgba(0,0,0,0.05);text-align:center;">'
            . '<h2 style="color:#198754;margin-top:0;">✅ ' . $msg . '</h2>'
            . '<p style="color:#555;">Gunakan kredensial berikut untuk login:</p>'
            . '<div style="background:#fff;padding:15px;border-radius:8px;border:1px solid #e9ecef;display:inline-block;text-align:left;margin-bottom:20px;">'
            . '<b>Username:</b> <code style="color:#d63384;font-size:1.1em;">admin</code><br>'
            . '<b>Password:</b> <code style="color:#d63384;font-size:1.1em;">admin123</code>'
            . '</div><br>'
            . '<a href="' . base_url('login') . '" style="display:inline-block;background:#0d6efd;color:#fff;text-decoration:none;padding:10px 24px;border-radius:6px;font-weight:bold;">👉 Pergi ke Halaman Login</a>'
            . '</div>';
    }
}
