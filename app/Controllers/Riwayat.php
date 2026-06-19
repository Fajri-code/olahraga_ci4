<?php

namespace App\Controllers;

use App\Models\BookingModel;

class Riwayat extends BaseController
{
    protected BookingModel $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        return view('riwayat/index', array_merge(
            ['title' => 'Riwayat Booking'],
            $this->getData()
        ));
    }

    public function exportExcel()
    {
        $data    = $this->getData();
        $bookings = $data['bookings'];

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="riwayat-booking-' . date('Ymd') . '.xls"');
        header('Cache-Control: max-age=0');

        echo '<table border="1">';
        echo '<tr style="background:#4e54c8;color:#fff;font-weight:bold;">
            <th>No</th><th>Kode Booking</th><th>Nama Pemesan</th><th>Email</th>
            <th>Lapangan</th><th>Tanggal</th><th>Jam Mulai</th><th>Jam Selesai</th>
            <th>Durasi (jam)</th><th>Harga/Jam</th><th>Total</th><th>Status</th>
        </tr>';

        foreach ($bookings as $i => $b) {
            $durasi = $this->hitungDurasi($b['jam_mulai'], $b['jam_selesai']);
            $total  = $durasi * ($b['harga_per_jam'] ?? 0);
            echo '<tr>
                <td>' . ($i + 1) . '</td>
                <td>' . esc($b['kode_booking'] ?? '-') . '</td>
                <td>' . esc($b['nama_pemesan']) . '</td>
                <td>' . esc($b['email']) . '</td>
                <td>' . esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') . '</td>
                <td>' . esc($b['tanggal']) . '</td>
                <td>' . substr($b['jam_mulai'], 0, 5) . '</td>
                <td>' . substr($b['jam_selesai'], 0, 5) . '</td>
                <td>' . $durasi . '</td>
                <td>' . number_format($b['harga_per_jam'] ?? 0, 0, ',', '.') . '</td>
                <td>' . number_format($total, 0, ',', '.') . '</td>
                <td>' . esc($b['status']) . '</td>
            </tr>';
        }
        echo '</table>';
        exit;
    }

    public function exportPdf()
    {
        $data     = $this->getData();
        $bookings = $data['bookings'];
        $total    = array_sum(array_map(function ($b) {
            $d = $this->hitungDurasi($b['jam_mulai'], $b['jam_selesai']);
            return $d * ($b['harga_per_jam'] ?? 0);
        }, $bookings));

        return view('riwayat/pdf', [
            'bookings' => $bookings,
            'total'    => $total,
            'filters'  => $data,
        ]);
    }

    // ── Private ───────────────────────────────────────────────

    private function getData(): array
    {
        $search        = $this->request->getGet('search');
        $filterStatus  = $this->request->getGet('status');
        $filterTanggal = $this->request->getGet('tanggal');

        $query = $this->bookingModel
            ->select('booking.*, lapangan.nama_lapangan, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->orderBy('booking.created_at', 'DESC');

        if (! empty($search)) {
            $query->groupStart()
                ->like('booking.nama_pemesan', $search)
                ->orLike('booking.email', $search)
                ->orLike('booking.kode_booking', $search)
                ->groupEnd();
        }

        if (! empty($filterStatus)) {
            $query->where('booking.status', $filterStatus);
        }

        if (! empty($filterTanggal)) {
            $query->where('booking.tanggal', $filterTanggal);
        }

        return [
            'bookings'      => $query->findAll(),
            'search'        => $search,
            'filterStatus'  => $filterStatus,
            'filterTanggal' => $filterTanggal,
        ];
    }

    private function hitungDurasi(string $mulai, string $selesai): float
    {
        $a = explode(':', $mulai);
        $b = explode(':', $selesai);
        return (($b[0] * 60 + $b[1]) - ($a[0] * 60 + $a[1])) / 60;
    }
}
