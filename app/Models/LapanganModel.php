<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table         = 'lapangan';
    protected $primaryKey    = 'id_lapangan';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'nama_lapangan',
        'jenis_olahraga',
        'harga_per_jam',
        'harga_member',
        'status',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureColumns();
    }

    protected function ensureColumns(): void
    {
        try {
            $db = \Config\Database::connect();
            $forge = \Config\Database::forge();

            if (! $db->fieldExists('harga_member', 'lapangan')) {
                $forge->addColumn('lapangan', [
                    'harga_member' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => true,
                        'default'    => null,
                    ],
                ]);
            }

            // Otomatis isi harga_member default (80% dari harga reguler) jika masih null/0
            $db->query("UPDATE lapangan SET harga_member = ROUND(harga_per_jam * 0.8) WHERE (harga_member IS NULL OR harga_member = 0) AND harga_per_jam > 0");
        } catch (\Throwable $e) {
            log_message('error', 'Ensure harga_member error: ' . $e->getMessage());
        }
    }
}
