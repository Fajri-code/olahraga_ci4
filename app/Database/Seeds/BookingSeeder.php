<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_pemesan' => 'Dedi Santoso',
                'email'        => 'dedi@example.com',
                'lapangan'     => 'Lapangan A',
                'id_lapangan'  => 1,
                'tanggal'      => '2026-06-15',
                'jam_mulai'    => '10:00:00',
                'jam_selesai'  => '12:00:00',
                'status'       => 'Menunggu',
            ],
            [
                'nama_pemesan' => 'Rina Permata',
                'email'        => 'rina@example.com',
                'lapangan'     => 'Lapangan B',
                'id_lapangan'  => 2,
                'tanggal'      => '2026-06-16',
                'jam_mulai'    => '14:00:00',
                'jam_selesai'  => '16:00:00',
                'status'       => 'Dikonfirmasi',
            ],
            [
                'nama_pemesan' => 'Yoga Pratama',
                'email'        => 'yoga@example.com',
                'lapangan'     => 'Lapangan C',
                'id_lapangan'  => 3,
                'tanggal'      => '2026-06-17',
                'jam_mulai'    => '18:00:00',
                'jam_selesai'  => '20:00:00',
                'status'       => 'Dibatalkan',
            ],
        ];

        $this->db->table('booking')->insertBatch($data);
    }
}
