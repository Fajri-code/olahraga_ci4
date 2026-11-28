<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table            = 'members';
    protected $primaryKey       = 'id_member';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'kode_member',
        'nama_lengkap',
        'email',
        'no_telp',
        'nama_tim',
        'id_lapangan',
        'lapangan',
        'paket_member',
        'durasi_bulan',
        'total_sesi',
        'hari_rutin',
        'jam_mulai',
        'jam_selesai',
        'tanggal_mulai',
        'tanggal_berakhir',
        'total_biaya',
        'bukti_bayar',
        'metode_pembayaran',
        'status',
        'catatan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        parent::__construct();
        $this->ensureTable();
    }

    /**
     * Pastikan tabel members otomatis terbuat jika belum ada di database
     */
    protected function ensureTable(): void
    {
        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('members')) {
                $forge = \Config\Database::forge();
                $forge->addField([
                    'id_member' => [
                        'type'           => 'INT',
                        'constraint'     => 11,
                        'unsigned'       => true,
                        'auto_increment' => true,
                    ],
                    'kode_member' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '30',
                    ],
                    'nama_lengkap' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '100',
                    ],
                    'email' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '150',
                    ],
                    'no_telp' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '25',
                    ],
                    'nama_tim' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '100',
                        'null'       => true,
                    ],
                    'id_lapangan' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                    ],
                    'lapangan' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '100',
                    ],
                    'paket_member' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '100',
                    ],
                    'durasi_bulan' => [
                        'type'       => 'INT',
                        'constraint' => 5,
                        'default'    => 1,
                    ],
                    'total_sesi' => [
                        'type'       => 'INT',
                        'constraint' => 5,
                        'default'    => 4,
                    ],
                    'hari_rutin' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '30',
                    ],
                    'jam_mulai' => [
                        'type' => 'TIME',
                    ],
                    'jam_selesai' => [
                        'type' => 'TIME',
                    ],
                    'tanggal_mulai' => [
                        'type' => 'DATE',
                        'null' => true,
                    ],
                    'tanggal_berakhir' => [
                        'type' => 'DATE',
                        'null' => true,
                    ],
                    'total_biaya' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'default'    => 0,
                    ],
                    'bukti_bayar' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '255',
                        'null'       => true,
                    ],
                    'metode_pembayaran' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '50',
                        'null'       => true,
                    ],
                    'status' => [
                        'type'       => 'ENUM',
                        'constraint' => ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Aktif', 'Selesai', 'Ditolak'],
                        'default'    => 'Menunggu Pembayaran',
                    ],
                    'catatan' => [
                        'type' => 'TEXT',
                        'null' => true,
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

                $forge->addKey('id_member', true);
                $forge->addUniqueKey('kode_member');
                $forge->createTable('members', true);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Auto-create members table failed: ' . $e->getMessage());
        }
    }
}
