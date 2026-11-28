<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table      = 'booking';
    protected $primaryKey = 'id_booking';

    protected $allowedFields = [
        'kode_booking', 'nama_pemesan', 'email', 'lapangan', 'id_lapangan',
        'tanggal', 'jam_mulai', 'jam_selesai', 'status',
        'bukti_bayar', 'alasan_tolak', 'deadline_bayar',
        'refund_status', 'alasan_batal',
        'metode_pembayaran', 'nama_pengirim', 'bank_pengirim',
        'is_member', 'kode_member', 'harga_dipakai',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        parent::__construct();
        $this->ensureColumns();
        // Batal Otomatis: Batalkan booking yang melewati deadline_bayar
        $this->builder()->where('status', 'Menunggu Pembayaran')
             ->where('deadline_bayar <', date('Y-m-d H:i:s'))
             ->where('deadline_bayar !=', null)
             ->update([
                 'status' => 'Dibatalkan',
                 'alasan_batal' => 'Dibatalkan otomatis oleh sistem (melewati batas waktu)'
             ]);
    }

    protected function ensureColumns(): void
    {
        try {
            $db = \Config\Database::connect();
            $forge = \Config\Database::forge();
            $fieldsToAdd = [];
            if (! $db->fieldExists('metode_pembayaran', 'booking')) {
                $fieldsToAdd['metode_pembayaran'] = ['type' => 'VARCHAR', 'constraint' => '50', 'null' => true];
            }
            if (! $db->fieldExists('nama_pengirim', 'booking')) {
                $fieldsToAdd['nama_pengirim'] = ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true];
            }
            if (! $db->fieldExists('bank_pengirim', 'booking')) {
                $fieldsToAdd['bank_pengirim'] = ['type' => 'VARCHAR', 'constraint' => '50', 'null' => true];
            }
            if (! $db->fieldExists('is_member', 'booking')) {
                $fieldsToAdd['is_member'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0];
            }
            if (! $db->fieldExists('kode_member', 'booking')) {
                $fieldsToAdd['kode_member'] = ['type' => 'VARCHAR', 'constraint' => '30', 'null' => true];
            }
            if (! $db->fieldExists('harga_dipakai', 'booking')) {
                $fieldsToAdd['harga_dipakai'] = ['type' => 'INT', 'constraint' => 11, 'null' => true];
            }
            if (! empty($fieldsToAdd)) {
                $forge->addColumn('booking', $fieldsToAdd);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Add booking columns error: ' . $e->getMessage());
        }
    }
}
