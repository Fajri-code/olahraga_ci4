<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LapanganModel;
use App\Libraries\EmailService;

class Booking extends BaseController
{
    protected $bookingModel;
    protected $lapanganModel;
    protected $activeStatuses = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'];

    public function __construct()
    {
        $this->bookingModel  = new BookingModel();
        $this->lapanganModel = new LapanganModel();
    }

    public function create()
    {
        helper('form');
        $tanggal       = $this->request->getVar('tanggal');
        $jamMulai      = $this->request->getVar('jam_mulai');
        $jamSelesai    = $this->request->getVar('jam_selesai');
        $jenisOlahraga = $this->request->getVar('jenis_olahraga');

        return view('booking/form', [
            'title'             => 'Booking Lapangan',
            'availableLapangan' => $this->fetchAvailableLapangan($tanggal, $jamMulai, $jamSelesai, $jenisOlahraga),
            'sports'            => $this->lapanganModel->select('jenis_olahraga')->distinct()->orderBy('jenis_olahraga')->findColumn('jenis_olahraga'),
            'jenisOlahraga'     => $jenisOlahraga,
            'tanggal'           => $tanggal,
            'jam_mulai'         => $jamMulai,
            'jam_selesai'       => $jamSelesai,
            'jadwalTerpakai'    => $tanggal ? $this->getJadwalTerpakai($tanggal) : [],
            'validation'        => service('validation'),
        ]);
    }

    public function konfirmasi()
    {
        helper('form');
        $tanggal       = $this->request->getPost('tanggal');
        $jamMulai      = $this->request->getPost('jam_mulai');
        $jamSelesai    = $this->request->getPost('jam_selesai');
        $jenisOlahraga = $this->request->getPost('jenis_olahraga');
        $namaPemesan   = $this->request->getPost('nama_pemesan');
        $email         = $this->request->getPost('email');

        return view('booking/form', [
            'title'             => 'Booking Lapangan',
            'availableLapangan' => $this->fetchAvailableLapangan($tanggal, $jamMulai, $jamSelesai, $jenisOlahraga),
            'sports'            => $this->lapanganModel->select('jenis_olahraga')->distinct()->orderBy('jenis_olahraga')->findColumn('jenis_olahraga'),
            'jenisOlahraga'     => $jenisOlahraga,
            'tanggal'           => $tanggal,
            'jam_mulai'         => $jamMulai,
            'jam_selesai'       => $jamSelesai,
            'jadwalTerpakai'    => $tanggal ? $this->getJadwalTerpakai($tanggal) : [],
            'namaPemesan'       => $namaPemesan,
            'emailPemesan'      => $email,
            'validation'        => service('validation'),
        ]);
    }

    public function getSlotLapangan()
    {
        $tanggal    = $this->request->getGet('tanggal');
        $lapanganId = $this->request->getGet('lapangan_id');

        $bookings = $this->bookingModel
            ->where('tanggal', $tanggal)
            ->where('id_lapangan', $lapanganId)
            ->whereIn('status', $this->activeStatuses)
            ->findAll();

        $slots = [];
        for ($jam = 7; $jam < 23; $jam++) {
            $mulai      = sprintf('%02d:00', $jam);
            $selesai    = sprintf('%02d:00', $jam + 1);
            $slotStatus = 'available';
            $slotLabel  = 'Tersedia';

            foreach ($bookings as $b) {
                $bMulai   = substr($b['jam_mulai'], 0, 5);
                $bSelesai = substr($b['jam_selesai'], 0, 5);
                if ($bMulai < $selesai && $bSelesai > $mulai) {
                    $slotStatus = match($b['status']) {
                        'Menunggu Pembayaran' => 'pending',
                        'Menunggu Verifikasi' => 'verifying',
                        default               => 'booked',
                    };
                    $slotLabel = $b['status'];
                    break;
                }
            }
            $slots[] = ['jam' => $mulai . ' - ' . $selesai, 'status' => $slotStatus, 'label' => $slotLabel];
        }

        return $this->response->setJSON(['slots' => $slots]);
    }

    public function store()
    {
        helper('form');

        $rules = [
            'nama_pemesan' => 'required|min_length[3]|max_length[100]',
            'email'        => 'required|valid_email',
            'tanggal'      => 'required',
            'jam_mulai'    => 'required',
            'jam_selesai'  => 'required',
            'id_lapangan'  => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            $qs = http_build_query([
                'tanggal'        => $this->request->getPost('tanggal'),
                'jam_mulai'      => $this->request->getPost('jam_mulai'),
                'jam_selesai'    => $this->request->getPost('jam_selesai'),
                'jenis_olahraga' => $this->request->getPost('jenis_olahraga'),
            ]);
            return redirect()->to(site_url('book') . '?' . $qs)->withInput();
        }

        $tanggal    = $this->request->getPost('tanggal');
        $jamMulai   = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');
        $idLapangan = (int) $this->request->getPost('id_lapangan');

        if ($jamMulai >= $jamSelesai) {
            session()->setFlashdata('error', 'Waktu selesai harus lebih besar dari waktu mulai.');
            return redirect()->back()->withInput();
        }

        if (! $this->isLapanganAvailable($idLapangan, $tanggal, $jamMulai, $jamSelesai)) {
            session()->setFlashdata('error', 'Lapangan tidak tersedia pada jadwal yang dipilih.');
            return redirect()->back()->withInput();
        }

        $lapangan = $this->lapanganModel->find($idLapangan);
        if (! $lapangan) {
            session()->setFlashdata('error', 'Lapangan tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        $kodeBooking = 'BK-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $deadline    = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $this->bookingModel->save([
            'kode_booking'   => $kodeBooking,
            'nama_pemesan'   => $this->request->getPost('nama_pemesan'),
            'email'          => $this->request->getPost('email'),
            'lapangan'       => $lapangan['nama_lapangan'],
            'id_lapangan'    => $idLapangan,
            'tanggal'        => $tanggal,
            'jam_mulai'      => $jamMulai,
            'jam_selesai'    => $jamSelesai,
            'status'         => 'Menunggu Pembayaran',
            'deadline_bayar' => $deadline,
        ]);

        $idBooking = $this->bookingModel->getInsertID();

        // Kirim email notifikasi booking dibuat
        try {
            $newBooking = $this->bookingModel
                ->select('booking.*, lapangan.harga_per_jam')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->where('booking.id_booking', $idBooking)
                ->first();
            if ($newBooking) {
                $durasi = $this->hitungDurasi($newBooking['jam_mulai'], $newBooking['jam_selesai']);
                (new EmailService())->kirimKonfirmasiBooking($newBooking, $durasi * $newBooking['harga_per_jam']);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Email booking gagal: ' . $e->getMessage());
        }

        return redirect()->to('/book/bayar/' . $idBooking);
    }

    public function bayar($id = null)
    {
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.id_booking', $id)
            ->first();

        if (! $booking) {
            return redirect()->to('/book')->with('error', 'Booking tidak ditemukan.');
        }

        if ($booking['status'] === 'Menunggu Pembayaran'
            && ! empty($booking['deadline_bayar'])
            && strtotime($booking['deadline_bayar']) < time()
        ) {
            $this->bookingModel->update($id, ['status' => 'Dibatalkan']);
            $booking['status'] = 'Dibatalkan';
            session()->setFlashdata('error', 'Waktu pembayaran habis. Booking dibatalkan otomatis.');
        }

        $durasi = $this->hitungDurasi($booking['jam_mulai'], $booking['jam_selesai']);

        return view('booking/bayar', [
            'booking' => $booking,
            'durasi'  => $durasi,
            'total'   => $durasi * $booking['harga_per_jam'],
        ]);
    }

    public function uploadBayar($id = null)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking) {
            return redirect()->to('/book')->with('error', 'Booking tidak ditemukan.');
        }

        if (! in_array($booking['status'], ['Menunggu Pembayaran', 'Ditolak'], true)) {
            return redirect()->to('/book/bayar/' . $id)->with('error', 'Status tidak memungkinkan upload bukti.');
        }

        if (! $this->validate(['bukti_bayar' => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|max_size[bukti_bayar,2048]'])) {
            return redirect()->to('/book/bayar/' . $id)->with('error', $this->validator->getError('bukti_bayar'));
        }

        $file    = $this->request->getFile('bukti_bayar');
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/bukti_bayar/', $newName);

        $this->bookingModel->update($id, [
            'bukti_bayar'  => $newName,
            'status'       => 'Menunggu Verifikasi',
            'alasan_tolak' => null,
        ]);

        return redirect()->to('/book/status/' . $booking['kode_booking'])
            ->with('success', 'Bukti berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function kebijakan()
    {
        return view('booking/kebijakan');
    }

    public function cekStatus()
    {
        return view('booking/cek_status', [
            'booking'    => null,
            'searched'   => false,
            'validation' => service('validation'),
        ]);
    }

    public function hasilStatus()
    {
        $kode    = $this->request->getPost('kode_booking');
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.kode_booking', $kode)
            ->first();

        return view('booking/cek_status', [
            'booking'    => $booking,
            'searched'   => true,
            'kode'       => $kode,
            'validation' => service('validation'),
        ]);
    }

    public function status($kode = null)
    {
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.kode_booking', $kode)
            ->first();

        return view('booking/cek_status', [
            'booking'    => $booking,
            'searched'   => true,
            'kode'       => $kode,
            'validation' => service('validation'),
        ]);
    }

    public function serveBukti($filename = null)
    {
        $path = WRITEPATH . 'uploads/bukti_bayar/' . $filename;
        if (! file_exists($path)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        header('Content-Type: ' . mime_content_type($path));
        readfile($path);
        exit;
    }

    // ── Admin ─────────────────────────────────────────────────

    public function index()
    {
        $bookings = $this->bookingModel
            ->select('booking.*, lapangan.nama_lapangan')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->orderBy('booking.created_at', 'DESC')
            ->findAll();

        return view('booking/index', ['bookings' => $bookings, 'title' => 'Kelola Booking']);
    }

    public function confirm($id = null)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'Menunggu Verifikasi') {
            return redirect()->to('/booking')->with('error', 'Booking tidak bisa dikonfirmasi.');
        }
        $this->bookingModel->update($id, ['status' => 'Dikonfirmasi']);

        // Kirim email dikonfirmasi
        try {
            $full = $this->bookingModel
                ->select('booking.*, lapangan.harga_per_jam')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->where('booking.id_booking', $id)->first();
            if ($full) {
                $durasi = $this->hitungDurasi($full['jam_mulai'], $full['jam_selesai']);
                (new EmailService())->kirimStatusDikonfirmasi($full, $durasi * $full['harga_per_jam']);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Email konfirmasi gagal: ' . $e->getMessage());
        }

        return redirect()->to('/booking')->with('success', 'Booking dikonfirmasi.');
    }

    public function reject($id = null)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'Menunggu Verifikasi') {
            return redirect()->to('/booking')->with('error', 'Booking tidak bisa ditolak.');
        }
        $alasan = $this->request->getPost('alasan_tolak') ?: 'Bukti tidak valid.';
        $this->bookingModel->update($id, [
            'status'       => 'Ditolak',
            'alasan_tolak' => $alasan,
        ]);

        // Kirim email ditolak
        try {
            $full = $this->bookingModel->find($id);
            if ($full) {
                (new EmailService())->kirimStatusDitolak($full, $alasan);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Email tolak gagal: ' . $e->getMessage());
        }

        return redirect()->to('/booking')->with('success', 'Booking ditolak.');
    }

    public function cancel($id = null)
    {
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.id_booking', $id)
            ->first();

        if (! $booking) {
            return redirect()->to('/booking')->with('error', 'Booking tidak ditemukan.');
        }

        $refundInfo  = $this->cekRefundPolicy($booking);
        $statusBatal = $refundInfo['refund'] ? 'Dibatalkan - Refund' : 'Dibatalkan - No Refund';

        $this->bookingModel->update($id, [
            'status'        => $statusBatal,
            'alasan_batal'  => 'Dibatalkan oleh admin.',
            'refund_status' => $refundInfo['refund'] ? 'Pending' : 'Tidak Ada',
        ]);

        // Kirim email notifikasi ke user
        try {
            (new \App\Libraries\EmailService())->kirimBatalBooking($booking, $refundInfo);
        } catch (\Throwable $e) {
            log_message('error', 'Email batal gagal: ' . $e->getMessage());
        }

        $msg = $refundInfo['refund']
            ? 'Booking dibatalkan. Refund akan diproses (H-1 berlaku).'
            : 'Booking dibatalkan. Tidak ada refund (kurang dari H-1).';

        return redirect()->to('/booking')->with('success', $msg);
    }

    public function batalUser($kode = null)
    {
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.kode_booking', $kode)
            ->first();

        if (! $booking) {
            return redirect()->to('/book/cek-status')->with('error', 'Booking tidak ditemukan.');
        }

        $statusTidakBisaBatal = ['Dibatalkan', 'Dibatalkan - Refund', 'Dibatalkan - No Refund', 'Ditolak'];
        if (in_array($booking['status'], $statusTidakBisaBatal, true)) {
            return redirect()->to('/book/status/' . $kode)->with('error', 'Booking ini sudah dibatalkan.');
        }

        $refundInfo  = $this->cekRefundPolicy($booking);
        $statusBatal = $refundInfo['refund'] ? 'Dibatalkan - Refund' : 'Dibatalkan - No Refund';

        // Kalau belum bayar, langsung batal tanpa refund
        if ($booking['status'] === 'Menunggu Pembayaran') {
            $statusBatal = 'Dibatalkan';
            $refundInfo  = ['refund' => false, 'alasan' => 'Belum ada pembayaran.'];
        }

        $this->bookingModel->update($booking['id_booking'], [
            'status'        => $statusBatal,
            'alasan_batal'  => 'Dibatalkan oleh user.',
            'refund_status' => $refundInfo['refund'] ? 'Pending' : 'Tidak Ada',
        ]);

        try {
            (new \App\Libraries\EmailService())->kirimBatalBooking($booking, $refundInfo);
        } catch (\Throwable $e) {
            log_message('error', 'Email batal user gagal: ' . $e->getMessage());
        }

        $msg = $refundInfo['refund']
            ? 'Booking berhasil dibatalkan. Refund akan diproses oleh admin.'
            : 'Booking berhasil dibatalkan. Tidak ada refund.';

        return redirect()->to('/book/status/' . $kode)->with('success', $msg);
    }

    protected function cekRefundPolicy(array $booking): array
    {
        // Kalau belum bayar sama sekali, tidak ada refund
        if ($booking['status'] === 'Menunggu Pembayaran') {
            return ['refund' => false, 'alasan' => 'Belum ada pembayaran.'];
        }

        $jadwal    = strtotime($booking['tanggal'] . ' ' . $booking['jam_mulai']);
        $sekarang  = time();
        $selisihJam = ($jadwal - $sekarang) / 3600;

        if ($selisihJam >= 24) {
            return ['refund' => true, 'alasan' => 'Pembatalan H-1, refund 100%.'];
        }

        return ['refund' => false, 'alasan' => 'Pembatalan kurang dari H-1, tidak ada refund.'];
    }

    public function refundSelesai($id = null)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'Dibatalkan - Refund') {
            return redirect()->to('/booking')->with('error', 'Booking tidak valid untuk refund.');
        }
        $this->bookingModel->update($id, ['refund_status' => 'Selesai']);
        return redirect()->to('/booking')->with('success', 'Refund ditandai selesai.');
    }

    protected function hitungDurasi($mulai, $selesai)
    {
        $a = explode(':', $mulai);
        $b = explode(':', $selesai);
        return (($b[0] * 60 + $b[1]) - ($a[0] * 60 + $a[1])) / 60;
    }

    protected function getJadwalTerpakai($tanggal)
    {
        return $this->bookingModel
            ->select('booking.id_lapangan, booking.jam_mulai, booking.jam_selesai, booking.status, lapangan.nama_lapangan')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.tanggal', $tanggal)
            ->whereIn('booking.status', $this->activeStatuses)
            ->orderBy('booking.jam_mulai')
            ->findAll();
    }

    protected function fetchAvailableLapangan($tanggal, $jamMulai, $jamSelesai, $jenisOlahraga = null)
    {
        $query = $this->lapanganModel->where('status', 'Tersedia');
        if (! empty($jenisOlahraga)) {
            $query->where('jenis_olahraga', $jenisOlahraga);
        }
        if (! empty($tanggal) && ! empty($jamMulai) && ! empty($jamSelesai)) {
            $blocked = $this->bookingModel
                ->select('id_lapangan')
                ->where('tanggal', $tanggal)
                ->whereIn('status', $this->activeStatuses)
                ->groupStart()->where('jam_mulai <', $jamSelesai)->where('jam_selesai >', $jamMulai)->groupEnd()
                ->findColumn('id_lapangan');
            if (! empty($blocked)) {
                $query->whereNotIn('id_lapangan', $blocked);
            }
        }
        return $query->findAll();
    }

    protected function isLapanganAvailable($idLapangan, $tanggal, $jamMulai, $jamSelesai)
    {
        return $this->bookingModel
            ->where('id_lapangan', $idLapangan)
            ->where('tanggal', $tanggal)
            ->whereIn('status', $this->activeStatuses)
            ->groupStart()->where('jam_mulai <', $jamSelesai)->where('jam_selesai >', $jamMulai)->groupEnd()
            ->first() === null;
    }
}
