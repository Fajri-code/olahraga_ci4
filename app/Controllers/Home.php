<?php

namespace App\Controllers;

use App\Models\LapanganModel;
use App\Models\BookingModel;

class Home extends BaseController
{
    public function index()
    {
        $lapanganModel = new LapanganModel();
        $bookingModel  = new BookingModel();

        $sports = $lapanganModel
            ->select('jenis_olahraga, COUNT(*) as jumlah, MIN(harga_per_jam) as harga_min')
            ->where('status', 'Tersedia')
            ->groupBy('jenis_olahraga')
            ->orderBy('jenis_olahraga')
            ->findAll();

        return view('home/landing', [
            'sports'        => $sports,
            'totalLapangan' => $lapanganModel->where('status', 'Tersedia')->countAllResults(),
            'totalBooking'  => $bookingModel->where('status', 'Dikonfirmasi')->countAllResults(),
        ]);
    }
}
