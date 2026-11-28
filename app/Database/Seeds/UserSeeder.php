<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'     => 'Admin Sport Center',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
        ];

        // Cek apakah admin sudah ada agar tidak duplikat
        $existing = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();
        if (! $existing) {
            $this->db->table('users')->insertBatch($data);
        } else {
            $this->db->table('users')->where('username', 'admin')->update([
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
            ]);
        }
    }
}
