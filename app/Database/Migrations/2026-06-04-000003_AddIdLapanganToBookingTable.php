<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIdLapanganToBookingTable extends Migration
{
    public function up()
    {
        $fields = [
            'id_lapangan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'lapangan',
            ],
        ];

        $this->forge->addColumn('booking', $fields);

        $this->db->query("UPDATE booking b
            LEFT JOIN lapangan l ON l.nama_lapangan = b.lapangan
            SET b.id_lapangan = l.id_lapangan");
    }

    public function down()
    {
        $this->forge->dropColumn('booking', 'id_lapangan');
    }
}
