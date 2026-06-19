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
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
