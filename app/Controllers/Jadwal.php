<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LapanganModel;

class Jadwal extends BaseController
{
    public function index()
    {
        $bookingModel  = new BookingModel();
        $lapanganModel = new LapanganModel();

        $tanggal    = $this->request->getGet('tanggal');
        $idLapangan = $this->request->getGet('id_lapangan');
        $view       = $this->request->getGet('view') ?? 'kalender';

        // Ambil semua booking aktif untuk kalender
        $query = $bookingModel
            ->select('booking.*, lapangan.nama_lapangan, lapangan.jenis_olahraga')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->whereIn('booking.status', ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'])
            ->orderBy('booking.tanggal', 'ASC')
            ->orderBy('booking.jam_mulai', 'ASC');

        if (! empty($idLapangan)) {
            $query->where('booking.id_lapangan', $idLapangan);
        }

        $allJadwal = $query->findAll();

        // Format untuk FullCalendar
        $events = [];
        foreach ($allJadwal as $j) {
            $color = match($j['status']) {
                'Dikonfirmasi'        => '#059669',
                'Menunggu Verifikasi' => '#0891b2',
                'Menunggu Pembayaran' => '#d97706',
                default               => '#6b7280',
            };
            $events[] = [
                'id'    => $j['id_booking'],
                'title' => $j['nama_lapangan'] . ' — ' . $j['nama_pemesan'],
                'start' => $j['tanggal'] . 'T' . $j['jam_mulai'],
                'end'   => $j['tanggal'] . 'T' . $j['jam_selesai'],
                'color' => $color,
                'extendedProps' => [
                    'lapangan'   => $j['nama_lapangan'],
                    'pemesan'    => $j['nama_pemesan'],
                    'jam'        => substr($j['jam_mulai'],0,5) . ' – ' . substr($j['jam_selesai'],0,5),
                    'status'     => $j['status'],
                    'kode'       => $j['kode_booking'] ?? '-',
                ],
            ];
        }

        // Untuk tabel (filter tanggal)
        $tableQuery = $bookingModel
            ->select('booking.*, lapangan.nama_lapangan')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->orderBy('booking.tanggal', 'ASC')
            ->orderBy('booking.jam_mulai', 'ASC');

        if (! empty($tanggal))    { $tableQuery->where('booking.tanggal', $tanggal); }
        if (! empty($idLapangan)) { $tableQuery->where('booking.id_lapangan', $idLapangan); }

        return view('jadwal/index', [
            'title'      => 'Jadwal Lapangan',
            'jadwal'     => $tableQuery->findAll(),
            'lapangan'   => $lapanganModel->findAll(),
            'tanggal'    => $tanggal,
            'idLapangan' => $idLapangan,
            'view'       => $view,
            'events'     => json_encode($events),
        ]);
    }
}
