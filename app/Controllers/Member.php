<?php

namespace App\Controllers;

use App\Models\LapanganModel;
use App\Models\MemberModel;

class Member extends BaseController
{
    protected $memberModel;
    protected $lapanganModel;

    public function __construct()
    {
        $this->memberModel   = new MemberModel();
        $this->lapanganModel = new LapanganModel();
    }

    /**
     * Halaman Publik: Informasi & Form Pendaftaran Member
     */
    public function index()
    {
        helper('form');

        $lapangans = $this->lapanganModel->where('status', 'Tersedia')->findAll();

        return view('member/index', [
            'title'      => 'Membership Lapangan Olahraga',
            'lapangans'  => $lapangans,
            'validation' => service('validation'),
        ]);
    }

    /**
     * Proses Simpan Pendaftaran Member
     */
    public function daftar()
    {
        helper('form');

        $rules = [
            'nama_lengkap' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap pemesan wajib diisi.',
                    'min_length' => 'Nama lengkap minimal 3 karakter.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                ],
            ],
            'no_telp' => [
                'rules'  => 'required|min_length[8]|max_length[20]',
                'errors' => [
                    'required'   => 'Nomor WhatsApp / HP wajib diisi.',
                    'min_length' => 'Nomor HP minimal 8 digit.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            $errs = implode('<br>', $this->validator->getErrors());
            return redirect()->to('/member')->withInput()->with('error', $errs);
        }

        $idLapangan = (int) $this->request->getPost('id_lapangan');
        $lapangan   = $this->lapanganModel->find($idLapangan);

        if (! $lapangan) {
            // Ambil lapangan pertama jika id_lapangan belum terpilih
            $lapangan = $this->lapanganModel->where('status', 'Tersedia')->first();
            if (! $lapangan) {
                return redirect()->to('/member')->withInput()->with('error', 'Belum ada data lapangan yang tersedia saat ini.');
            }
            $idLapangan = (int) $lapangan['id_lapangan'];
        }

        $jamMulai   = $this->request->getPost('jam_mulai') ?: '19:00';
        $jamSelesai = $this->request->getPost('jam_selesai') ?: '21:00';

        if ($jamMulai >= $jamSelesai) {
            return redirect()->to('/member')->withInput()->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        $durasiJam = (int) ceil((strtotime($jamSelesai) - strtotime($jamMulai)) / 3600);
        if ($durasiJam < 1) $durasiJam = 1;

        $paket = $this->request->getPost('paket_member') ?: 'Paket 1 Bulan (4 Sesi)';
        [$durasiBulan, $totalSesi, $diskon] = match($paket) {
            'Paket 3 Bulan (12 Sesi)' => [3, 12, 0.20],
            'Paket 6 Bulan (24 Sesi)' => [6, 24, 0.25],
            default                   => [1, 4, 0.10], // Paket 1 Bulan (4 Sesi)
        };

        // Hitung total biaya menggunakan harga member yang lebih murah
        $hargaPerJam = ! empty($lapangan['harga_member']) ? (int) $lapangan['harga_member'] : (int) round($lapangan['harga_per_jam'] * 0.8);
        $biayaNormal = $hargaPerJam * $durasiJam * $totalSesi;
        $totalBiaya  = (int) round($biayaNormal * (1 - $diskon));

        $hariRutin       = $this->request->getPost('hari_rutin') ?: 'Senin';
        $tanggalMulai    = $this->request->getPost('tanggal_mulai') ?: date('Y-m-d');
        $tanggalBerakhir = date('Y-m-d', strtotime("+{$durasiBulan} months", strtotime($tanggalMulai)));

        // Cek apakah jadwal rutin sudah diisi oleh member aktif lain
        $bentrokMember = $this->memberModel
            ->where('id_lapangan', $idLapangan)
            ->where('hari_rutin', $hariRutin)
            ->where('status', 'Aktif')
            ->where('tanggal_berakhir >=', $tanggalMulai)
            ->where('tanggal_mulai <=', $tanggalBerakhir)
            ->groupStart()
                ->where('jam_mulai <', $jamSelesai)
                ->where('jam_selesai >', $jamMulai)
            ->groupEnd()
            ->first();

        if ($bentrokMember) {
            $namaB = (! empty($bentrokMember['nama_tim']) && $bentrokMember['nama_tim'] !== '-') ? $bentrokMember['nama_tim'] : $bentrokMember['nama_lengkap'];
            return redirect()->to('/member')->withInput()->with('error', "Jadwal hari {$hariRutin} pukul {$jamMulai} - {$jamSelesai} di lapangan ini sudah dipakai oleh Member Aktif ({$namaB}). Silakan pilih hari, jam, atau lapangan lain.");
        }

        $kodeMember = 'MBR-' . date('ym') . '-' . strtoupper(substr(uniqid(), -4));

        try {
            $insertId = $this->memberModel->insert([
                'kode_member'       => $kodeMember,
                'nama_lengkap'      => $this->request->getPost('nama_lengkap'),
                'email'             => $this->request->getPost('email'),
                'no_telp'           => $this->request->getPost('no_telp'),
                'nama_tim'          => $this->request->getPost('nama_tim') ?: '-',
                'id_lapangan'       => $idLapangan,
                'lapangan'          => $lapangan['nama_lapangan'],
                'paket_member'      => $paket,
                'durasi_bulan'      => $durasiBulan,
                'total_sesi'        => $totalSesi,
                'hari_rutin'        => $hariRutin,
                'jam_mulai'         => $jamMulai,
                'jam_selesai'       => $jamSelesai,
                'tanggal_mulai'     => $tanggalMulai,
                'tanggal_berakhir'  => $tanggalBerakhir,
                'total_biaya'       => $totalBiaya,
                'status'            => 'Menunggu Pembayaran',
                'catatan'           => $this->request->getPost('catatan'),
            ]);

            // Ambil ID member yang baru dibuat
            if (empty($insertId)) {
                $newMember = $this->memberModel->where('kode_member', $kodeMember)->first();
                $insertId  = $newMember ? (int)$newMember['id_member'] : $this->memberModel->getInsertID();
            }

            return redirect()->to(base_url('member/bayar/' . $insertId))->with('success', 'Pendaftaran member berhasil dibuat. Silakan selesaikan pembayaran.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal simpan member: ' . $e->getMessage());
            return redirect()->to('/member')->withInput()->with('error', 'Gagal menyimpan pendaftaran: ' . $e->getMessage());
        }
    }

    /**
     * Halaman Pembayaran Member
     */
    public function bayar($id = null)
    {
        $member = $this->memberModel
            ->select('members.*, lapangan.harga_per_jam, lapangan.jenis_olahraga')
            ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
            ->find($id);

        if (! $member) {
            return redirect()->to('/member')->with('error', 'Data member tidak ditemukan.');
        }

        return view('member/bayar', [
            'title'  => 'Pembayaran Membership',
            'member' => $member,
        ]);
    }

    /**
     * Upload Bukti Pembayaran Member
     */
    public function uploadBayar($id = null)
    {
        $member = $this->memberModel->find($id);
        if (! $member) {
            return redirect()->to('/member')->with('error', 'Data member tidak ditemukan.');
        }

        if (! $this->validate(['bukti_bayar' => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|max_size[bukti_bayar,2048]'])) {
            return redirect()->to('/member/bayar/' . $id)->with('error', $this->validator->getError('bukti_bayar'));
        }

        $file    = $this->request->getFile('bukti_bayar');
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/bukti_bayar/', $newName);

        $metode = $this->request->getPost('metode_pembayaran') ?: 'Transfer Bank';

        $this->memberModel->update($id, [
            'bukti_bayar'       => $newName,
            'metode_pembayaran' => $metode,
            'status'            => 'Menunggu Verifikasi',
        ]);

        return redirect()->to('/member/status/' . $member['kode_member'])
            ->with('success', 'Bukti pembayaran berhasil diunggah. Admin akan segera memverifikasi kartu membership Anda.');
    }

    /**
     * Halaman Status & Kartu Member Digital
     */
    public function status($kode = null)
    {
        $member = $this->memberModel
            ->select('members.*, lapangan.harga_per_jam, lapangan.jenis_olahraga')
            ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
            ->where('members.kode_member', $kode)
            ->first();

        if (! $member) {
            return redirect()->to('/member/cek-status')->with('error', 'Member dengan kode tersebut tidak ditemukan.');
        }

        return view('member/status', [
            'title'  => 'Kartu Member — ' . $member['kode_member'],
            'member' => $member,
        ]);
    }

    /**
     * Halaman Cek Status Member (Dialihkan ke Pusat Cek Status terpadu)
     */
    public function cekStatus()
    {
        $keyword = trim((string) $this->request->getVar('keyword'));
        if (! empty($keyword)) {
            return redirect()->to(base_url('book/cek-status?tab=member&keyword=' . urlencode($keyword)));
        }
        return redirect()->to(base_url('book/cek-status?tab=member'));
    }

    // ─────────────────────────────────────────────────────────────
    // PANEL ADMIN: KELOLA MEMBER
    // ─────────────────────────────────────────────────────────────

    /**
     * Daftar Semua Member di Panel Admin
     */
    public function adminIndex()
    {
        $statusFilter = $this->request->getVar('status');

        $builder = $this->memberModel
            ->select('members.*, lapangan.nama_lapangan, lapangan.jenis_olahraga')
            ->join('lapangan', 'lapangan.id_lapangan = members.id_lapangan', 'left')
            ->orderBy('members.created_at', 'DESC');

        if ($statusFilter) {
            $builder->where('members.status', $statusFilter);
        }

        $members = $builder->findAll();

        return view('member/admin_index', [
            'title'         => 'Kelola Member Lapangan',
            'members'       => $members,
            'currentFilter' => $statusFilter,
        ]);
    }

    /**
     * Konfirmasi / Aktifkan Member
     */
    public function confirm($id = null)
    {
        $member = $this->memberModel->find($id);
        if (! $member) {
            return redirect()->to('/admin/member')->with('error', 'Member tidak ditemukan.');
        }

        $this->memberModel->update($id, [
            'status' => 'Aktif',
        ]);

        return redirect()->to('/admin/member')->with('success', 'Member ' . $member['kode_member'] . ' berhasil diaktifkan.');
    }

    /**
     * Tolak Pendaftaran Member
     */
    public function reject($id = null)
    {
        $member = $this->memberModel->find($id);
        if (! $member) {
            return redirect()->to('/admin/member')->with('error', 'Member tidak ditemukan.');
        }

        $alasan = $this->request->getPost('alasan') ?: 'Bukti pembayaran tidak sesuai.';

        $this->memberModel->update($id, [
            'status'  => 'Ditolak',
            'catatan' => $alasan,
        ]);

        return redirect()->to('/admin/member')->with('success', 'Pendaftaran member berhasil ditolak.');
    }

    /**
     * Hapus Member
     */
    public function delete($id = null)
    {
        $member = $this->memberModel->find($id);
        if (! $member) {
            return redirect()->to('/admin/member')->with('error', 'Member tidak ditemukan.');
        }

        $this->memberModel->delete($id);

        return redirect()->to('/admin/member')->with('success', 'Data member berhasil dihapus.');
    }
}
