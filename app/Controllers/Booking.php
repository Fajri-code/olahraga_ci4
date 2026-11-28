<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LapanganModel;
use App\Models\MemberModel;
use App\Libraries\EmailService;

class Booking extends BaseController
{
    protected $bookingModel;
    protected $lapanganModel;
    protected $memberModel;
    protected $activeStatuses = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'];

    public function __construct()
    {
        $this->bookingModel  = new BookingModel();
        $this->lapanganModel = new LapanganModel();
        $this->memberModel   = new MemberModel();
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

    /**
     * Validasi kepemilikan dan status aktif kartu member
     */
    protected function validateMemberForBooking(array $member, string $namaPemesan, string $email, ?string $tanggal = null): ?string
    {
        if ($member['status'] !== 'Aktif') {
            return 'Member ditemukan tetapi status saat ini: ' . $member['status'] . ' (Belum aktif).';
        }

        if (! empty($tanggal) && ! empty($member['tanggal_berakhir']) && $tanggal > $member['tanggal_berakhir']) {
            return 'Masa berlaku kartu member ini sudah berakhir pada ' . date('d M Y', strtotime($member['tanggal_berakhir'])) . '.';
        }

        $namaInput  = strtolower(trim($namaPemesan));
        $emailInput = strtolower(trim($email));

        if ($namaInput === '' || $emailInput === '') {
            return 'Isi Nama Pemesan dan Email di Step 1 terlebih dahulu untuk memverifikasi kepemilikan kartu member.';
        }

        $namaMember  = strtolower(trim((string) $member['nama_lengkap']));
        $timMember   = strtolower(trim((string) ($member['nama_tim'] ?? '')));
        $emailMember = strtolower(trim((string) $member['email']));

        $namaCocok  = ($namaInput === $namaMember) || ($timMember !== '' && $timMember !== '-' && $namaInput === $timMember);
        $emailCocok = ($emailInput === $emailMember);

        if (! $namaCocok || ! $emailCocok) {
            return 'Kode member ini terdaftar atas nama/email lain. Hanya pemilik kartu member yang dapat menggunakannya.';
        }

        return null;
    }

    public function checkMember()
    {
        $kode        = trim((string) $this->request->getGet('kode'));
        $namaPemesan = trim((string) $this->request->getGet('nama_pemesan'));
        $email       = trim((string) $this->request->getGet('email'));
        $tanggal     = trim((string) $this->request->getGet('tanggal'));

        if (empty($kode)) {
            return $this->response->setJSON(['valid' => false, 'message' => 'Masukkan kode member']);
        }

        $member = $this->memberModel->where('kode_member', $kode)->first();

        if (! $member) {
            return $this->response->setJSON(['valid' => false, 'message' => 'Kode member tidak ditemukan.']);
        }

        $err = $this->validateMemberForBooking($member, $namaPemesan, $email, $tanggal ?: null);
        if ($err !== null) {
            return $this->response->setJSON(['valid' => false, 'message' => $err]);
        }

        return $this->response->setJSON([
            'valid'        => true,
            'kode'         => $member['kode_member'],
            'nama_lengkap' => $member['nama_lengkap'],
            'nama_tim'     => $member['nama_tim'],
            'id_lapangan'  => (int) $member['id_lapangan'],
            'message'      => 'Member Aktif & Terverifikasi! Tarif spesial member (lebih murah) diterapkan.',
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

        $activeMembers = $this->getActiveMembersOnDate($tanggal, $lapanganId);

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

            // Jika masih available, periksa apakah slot terkunci oleh jadwal rutin Member Aktif
            if ($slotStatus === 'available') {
                foreach ($activeMembers as $m) {
                    $mMulai   = substr($m['jam_mulai'], 0, 5);
                    $mSelesai = substr($m['jam_selesai'], 0, 5);
                    if ($mMulai < $selesai && $mSelesai > $mulai) {
                        $slotStatus = 'member';
                        $namaMember = (! empty($m['nama_tim']) && $m['nama_tim'] !== '-') ? $m['nama_tim'] : $m['nama_lengkap'];
                        $slotLabel  = 'Member: ' . $namaMember . ' (Jadwal Rutin)';
                        break;
                    }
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

        $kodeMember   = trim((string) $this->request->getPost('kode_member'));
        $namaPemesan  = (string) $this->request->getPost('nama_pemesan');
        $emailPemesan = (string) $this->request->getPost('email');
        $isMember     = false;
        $hargaDipakai = (int) $lapangan['harga_per_jam'];

        if (! empty($kodeMember)) {
            $m = $this->memberModel->where('kode_member', $kodeMember)->first();
            if (! $m) {
                session()->setFlashdata('error', 'Kode member tidak ditemukan.');
                return redirect()->back()->withInput();
            }

            $err = $this->validateMemberForBooking($m, $namaPemesan, $emailPemesan, $tanggal);
            if ($err !== null) {
                session()->setFlashdata('error', $err);
                return redirect()->back()->withInput();
            }

            $isMember     = true;
            $hargaDipakai = ! empty($lapangan['harga_member']) ? (int) $lapangan['harga_member'] : (int) round($lapangan['harga_per_jam'] * 0.8);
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
            'is_member'      => $isMember ? 1 : 0,
            'kode_member'    => $isMember ? $kodeMember : null,
            'harga_dipakai'  => $hargaDipakai,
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
            ->select('booking.*, lapangan.harga_per_jam, lapangan.harga_member')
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
        $hargaPerJam = ! empty($booking['harga_dipakai']) ? $booking['harga_dipakai'] : ($booking['is_member'] && !empty($booking['harga_member']) ? $booking['harga_member'] : $booking['harga_per_jam']);

        return view('booking/bayar', [
            'booking'     => $booking,
            'durasi'      => $durasi,
            'hargaPerJam' => $hargaPerJam,
            'total'       => $durasi * $hargaPerJam,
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

        $metodePembayaran = $this->request->getPost('metode_pembayaran') ?: 'Transfer Bank';
        $namaPengirim    = $this->request->getPost('nama_pengirim') ?: $booking['nama_pemesan'];
        $bankPengirim    = $this->request->getPost('bank_pengirim') ?: '-';

        $this->bookingModel->update($id, [
            'bukti_bayar'       => $newName,
            'metode_pembayaran' => $metodePembayaran,
            'nama_pengirim'     => $namaPengirim,
            'bank_pengirim'     => $bankPengirim,
            'status'            => 'Menunggu Verifikasi',
            'alasan_tolak'      => null,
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
        $tab     = $this->request->getGet('tab') ?: 'booking';
        $kode    = trim((string) ($this->request->getGet('kode') ?? $this->request->getPost('kode_booking')));
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));

        $booking          = null;
        $member           = null;
        $searched         = false;
        $smartRedirectMsg = null;

        // Pencarian dari Tab Booking
        if (! empty($kode)) {
            $searched = true;
            // Deteksi pintar: apakah user memasukkan kode member di tab booking?
            if (str_starts_with(strtoupper($kode), 'MBR-')) {
                $member = $this->memberModel
                    ->select('members.*, lapangan.harga_per_jam, lapangan.jenis_olahraga')
                    ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
                    ->where('members.kode_member', $kode)
                    ->first();
                $tab = 'member';
                $smartRedirectMsg = 'Kode yang Anda masukkan adalah Kode Member. Kami otomatis menampilkan status membership Anda.';
            } else {
                $booking = $this->bookingModel
                    ->select('booking.*, lapangan.harga_per_jam')
                    ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                    ->where('booking.kode_booking', $kode)
                    ->first();
            }
        }

        // Pencarian dari Tab Member
        if (! empty($keyword)) {
            $searched = true;
            // Deteksi pintar: apakah user memasukkan kode booking di tab member?
            if (str_starts_with(strtoupper($keyword), 'BK-')) {
                $booking = $this->bookingModel
                    ->select('booking.*, lapangan.harga_per_jam')
                    ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                    ->where('booking.kode_booking', $keyword)
                    ->first();
                $tab = 'booking';
                $smartRedirectMsg = 'Kode yang Anda masukkan adalah Kode Booking. Kami otomatis menampilkan status sewa lapangan Anda.';
            } else {
                $tab = 'member';
                $member = $this->memberModel
                    ->select('members.*, lapangan.harga_per_jam, lapangan.jenis_olahraga')
                    ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
                    ->groupStart()
                        ->where('members.kode_member', $keyword)
                        ->orWhere('members.no_telp', $keyword)
                        ->orWhere('members.email', $keyword)
                        ->orLike('members.nama_lengkap', $keyword)
                        ->orLike('members.nama_tim', $keyword)
                    ->groupEnd()
                    ->first();
            }
        }

        return view('booking/cek_status', [
            'booking'          => $booking,
            'member'           => $member,
            'searched'         => $searched,
            'kode'             => $kode ?: $keyword,
            'keyword'          => $keyword ?: $kode,
            'tab'              => $tab,
            'smartRedirectMsg' => $smartRedirectMsg,
            'validation'       => service('validation'),
        ]);
    }

    public function hasilStatus()
    {
        $kode = trim((string) $this->request->getPost('kode_booking'));
        return redirect()->to(base_url('book/cek-status?tab=booking&kode=' . urlencode($kode)));
    }

    public function status($kode = null)
    {
        $booking = $this->bookingModel
            ->select('booking.*, lapangan.harga_per_jam')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.kode_booking', $kode)
            ->first();

        return view('booking/cek_status', [
            'booking'          => $booking,
            'member'           => null,
            'searched'         => true,
            'kode'             => $kode,
            'keyword'          => null,
            'tab'              => 'booking',
            'smartRedirectMsg' => null,
            'validation'       => service('validation'),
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

    /**
     * Konversi nama hari bahasa Inggris ke bahasa Indonesia
     */
    protected function getHariIndonesia($tanggal): string
    {
        $dayOfWeek = date('l', strtotime($tanggal));
        $map = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        return $map[$dayOfWeek] ?? '';
    }

    /**
     * Ambil data member aktif yang memiliki jadwal rutin pada tanggal tertentu
     */
    protected function getActiveMembersOnDate($tanggal, $idLapangan = null): array
    {
        if (empty($tanggal)) {
            return [];
        }

        $hariIndo = $this->getHariIndonesia($tanggal);
        if (empty($hariIndo)) {
            return [];
        }

        $builder = $this->memberModel
            ->select('members.*, lapangan.nama_lapangan')
            ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
            ->where('members.status', 'Aktif')
            ->where('members.hari_rutin', $hariIndo)
            ->where('members.tanggal_mulai <=', $tanggal)
            ->where('members.tanggal_berakhir >=', $tanggal);

        if ($idLapangan) {
            $builder->where('members.id_lapangan', $idLapangan);
        }

        return $builder->findAll() ?: [];
    }

    protected function getJadwalTerpakai($tanggal)
    {
        $jadwalBooking = $this->bookingModel
            ->select('booking.id_lapangan, booking.jam_mulai, booking.jam_selesai, booking.status, lapangan.nama_lapangan')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.tanggal', $tanggal)
            ->whereIn('booking.status', $this->activeStatuses)
            ->orderBy('booking.jam_mulai')
            ->findAll() ?: [];

        // Gabungkan jadwal rutin dari Member Aktif
        $activeMembers = $this->getActiveMembersOnDate($tanggal);
        foreach ($activeMembers as $m) {
            $namaMember = (! empty($m['nama_tim']) && $m['nama_tim'] !== '-') ? $m['nama_tim'] : $m['nama_lengkap'];
            $jadwalBooking[] = [
                'id_lapangan'   => $m['id_lapangan'],
                'jam_mulai'     => $m['jam_mulai'],
                'jam_selesai'   => $m['jam_selesai'],
                'status'        => 'Member: ' . $namaMember,
                'nama_lapangan' => $m['nama_lapangan'],
                'is_member'     => true,
            ];
        }

        usort($jadwalBooking, function($a, $b) {
            return strcmp($a['jam_mulai'], $b['jam_mulai']);
        });

        return $jadwalBooking;
    }

    protected function fetchAvailableLapangan($tanggal, $jamMulai, $jamSelesai, $jenisOlahraga = null)
    {
        $query = $this->lapanganModel->where('status', 'Tersedia');
        if (! empty($jenisOlahraga)) {
            $query->where('jenis_olahraga', $jenisOlahraga);
        }
        if (! empty($tanggal) && ! empty($jamMulai) && ! empty($jamSelesai)) {
            $blocked = (array) ($this->bookingModel
                ->select('id_lapangan')
                ->where('tanggal', $tanggal)
                ->whereIn('status', $this->activeStatuses)
                ->groupStart()->where('jam_mulai <', $jamSelesai)->where('jam_selesai >', $jamMulai)->groupEnd()
                ->findColumn('id_lapangan') ?: []);

            // Blokir juga lapangan yang jadwal rutinnya sudah dipakai oleh Member Aktif
            $activeMembers = $this->getActiveMembersOnDate($tanggal);
            foreach ($activeMembers as $m) {
                $mMulai   = substr($m['jam_mulai'], 0, 5);
                $mSelesai = substr($m['jam_selesai'], 0, 5);
                if ($mMulai < $jamSelesai && $mSelesai > $jamMulai) {
                    $blocked[] = (int) $m['id_lapangan'];
                }
            }

            $blocked = array_unique($blocked);
            if (! empty($blocked)) {
                $query->whereNotIn('id_lapangan', $blocked);
            }
        }
        return $query->findAll();
    }

    protected function isLapanganAvailable($idLapangan, $tanggal, $jamMulai, $jamSelesai)
    {
        // 1. Cek di tabel booking reguler
        $booked = $this->bookingModel
            ->where('id_lapangan', $idLapangan)
            ->where('tanggal', $tanggal)
            ->whereIn('status', $this->activeStatuses)
            ->groupStart()->where('jam_mulai <', $jamSelesai)->where('jam_selesai >', $jamMulai)->groupEnd()
            ->first();

        if ($booked !== null) {
            return false;
        }

        // 2. Cek apakah bertabrakan dengan jadwal rutin Member Aktif
        $activeMembers = $this->getActiveMembersOnDate($tanggal, $idLapangan);
        foreach ($activeMembers as $m) {
            $mMulai   = substr($m['jam_mulai'], 0, 5);
            $mSelesai = substr($m['jam_selesai'], 0, 5);
            if ($mMulai < $jamSelesai && $mSelesai > $jamMulai) {
                return false;
            }
        }

        return true;
    }
}
