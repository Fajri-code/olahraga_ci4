<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_lapangan'  => 'Lapangan A',
                'jenis_olahraga' => 'Futsal',
                'harga_per_jam'  => 120000,
                'status'         => 'Tersedia',
            ],
            [
                'nama_lapangan'  => 'Lapangan B',
                'jenis_olahraga' => 'Badminton',
                'harga_per_jam'  => 70000,
                'status'         => 'Tidak Tersedia',
            ],
            [
                'nama_lapangan'  => 'Lapangan C',
                'jenis_olahraga' => 'Basket',
                'harga_per_jam'  => 150000,
                'status'         => 'Tersedia',
            ],
        ];

        $this->db->table('lapangan')->insertBatch($data);
    }
}
