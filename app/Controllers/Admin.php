<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LapanganModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        $bookingModel  = new BookingModel();
        $lapanganModel = new LapanganModel();

        $data = [
            'title'           => 'Dashboard',
            'totalLapangan'   => $lapanganModel->countAll(),
            'totalBooking'    => $bookingModel->countAll(),
            'totalPending'    => $bookingModel->whereIn('status', ['Menunggu Pembayaran', 'Menunggu Verifikasi'])->countAllResults(),
            'totalConfirmed'  => $bookingModel->where('status', 'Dikonfirmasi')->countAllResults(),
            'totalPendapatan' => $bookingModel
                ->select('SUM(lapangan.harga_per_jam * (TIME_TO_SEC(TIMEDIFF(booking.jam_selesai, booking.jam_mulai))/3600)) as total')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->where('booking.status', 'Dikonfirmasi')
                ->get()->getRow()->total ?? 0,
            'activeBookings'  => $bookingModel
                ->select('booking.*, lapangan.nama_lapangan')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->orderBy('booking.created_at', 'DESC')
                ->limit(7)
                ->findAll(),
            'bookingPerStatus' => [
                'Menunggu Pembayaran' => $bookingModel->where('status', 'Menunggu Pembayaran')->countAllResults(),
                'Menunggu Verifikasi' => $bookingModel->where('status', 'Menunggu Verifikasi')->countAllResults(),
                'Dikonfirmasi'        => $bookingModel->where('status', 'Dikonfirmasi')->countAllResults(),
                'Ditolak'             => $bookingModel->where('status', 'Ditolak')->countAllResults(),
                'Dibatalkan'          => $bookingModel->where('status', 'Dibatalkan')->countAllResults(),
            ],
        ];

        return view('dashboard/index', $data);
    }
}
