<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLapanganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_lapangan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_lapangan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'jenis_olahraga' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'harga_per_jam' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Tersedia', 'Tidak Tersedia'],
                'default'    => 'Tersedia',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_lapangan', true);
        $this->forge->createTable('lapangan', true);
    }

    public function down()
    {
        $this->forge->dropTable('lapangan');
    }
}
