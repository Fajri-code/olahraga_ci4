<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

class EmailService
{
    protected Email $email;

    public function __construct()
    {
        $this->email = \Config\Services::email();
        $this->email->initialize([
            'protocol'  => 'smtp',
            'SMTPHost'  => env('SMTP_HOST', 'smtp.gmail.com'),
            'SMTPUser'  => env('SMTP_USER', ''),
            'SMTPPass'  => env('SMTP_PASS', ''),
            'SMTPPort'  => (int) env('SMTP_PORT', 587),
            'SMTPCrypto'=> 'tls',
            'mailType'  => 'html',
            'charset'   => 'UTF-8',
            'wordWrap'  => true,
        ]);
    }

    public function kirimKonfirmasiBooking(array $booking, float $total): bool
    {
        $this->email->setFrom(env('SMTP_USER', 'noreply@sportcenter.com'), 'Sport Center');
        $this->email->setTo($booking['email']);
        $this->email->setSubject('Booking Berhasil — ' . $booking['kode_booking']);
        $this->email->setMessage($this->templateBookingDibuat($booking, $total));

        return $this->email->send(false);
    }

    public function kirimStatusDikonfirmasi(array $booking, float $total): bool
    {
        $this->email->setFrom(env('SMTP_USER', 'noreply@sportcenter.com'), 'Sport Center');
        $this->email->setTo($booking['email']);
        $this->email->setSubject('✅ Booking Dikonfirmasi — ' . $booking['kode_booking']);
        $this->email->setMessage($this->templateDikonfirmasi($booking, $total));

        return $this->email->send(false);
    }

    public function kirimStatusDitolak(array $booking, string $alasan): bool
    {
        $this->email->setFrom(env('SMTP_USER', 'noreply@sportcenter.com'), 'Sport Center');
        $this->email->setTo($booking['email']);
        $this->email->setSubject('❌ Pembayaran Ditolak — ' . $booking['kode_booking']);
        $this->email->setMessage($this->templateDitolak($booking, $alasan));

        return $this->email->send(false);
    }

    public function kirimBatalBooking(array $booking, array $refundInfo): bool
    {
        $this->email->setFrom(env('SMTP_USER', 'noreply@sportcenter.com'), 'Sport Center');
        $this->email->setTo($booking['email']);
        $subject = $refundInfo['refund'] ? '🔄 Booking Dibatalkan - Refund Diproses' : '❌ Booking Dibatalkan';
        $this->email->setSubject($subject . ' — ' . $booking['kode_booking']);
        $this->email->setMessage($this->templateBatal($booking, $refundInfo));
        return $this->email->send(false);
    }

    private function templateBatal(array $b, array $refundInfo): string
    {
        $refundBox = $refundInfo['refund']
            ? '<div style="background:#f0fdf4;border:1px solid #6ee7b7;border-radius:12px;padding:16px;margin:16px 0;">'
              . '<strong style="color:#059669;">💰 Refund 100% akan diproses</strong><br>'
              . '<span style="color:#6b7280;font-size:.9rem;">Tim admin akan menghubungi Anda untuk proses pengembalian dana.</span>'
              . '</div>'
            : '<div style="background:#fff1f2;border:1px solid #fca5a5;border-radius:12px;padding:16px;margin:16px 0;">'
              . '<strong style="color:#dc2626;">❌ Tidak Ada Refund</strong><br>'
              . '<span style="color:#6b7280;font-size:.9rem;">' . esc($refundInfo['alasan']) . '</span>'
              . '</div>';

        return $this->wrap('
            <h2 style="color:#1a1a2e;margin:0 0 8px;">Booking Dibatalkan</h2>
            <p style="color:#6b7280;margin:0 0 20px;">Booking Anda telah dibatalkan.</p>
            ' . $this->kodeBox($b['kode_booking']) . '
            ' . $this->tabelRingkasan($b, 0) . '
            ' . $refundBox . '
        ', 'Booking Dibatalkan');
    }

    // ── Templates ──────────────────────────────────────────

    private function templateBookingDibuat(array $b, float $total): string
    {
        $deadline = ! empty($b['deadline_bayar'])
            ? date('d M Y H:i', strtotime($b['deadline_bayar']))
            : '-';

        return $this->wrap('
            <h2 style="color:#4e54c8;margin:0 0 8px;">Booking Berhasil Dibuat!</h2>
            <p style="color:#6b7280;margin:0 0 24px;">Selesaikan pembayaran sebelum batas waktu untuk mengonfirmasi booking Anda.</p>
            ' . $this->kodeBox($b['kode_booking']) . '
            ' . $this->tabelRingkasan($b, $total) . '
            <div style="background:#fff8e6;border:1px solid #ffe2a8;border-radius:12px;padding:16px;margin:20px 0;">
                <strong>⏰ Batas Waktu Pembayaran:</strong><br>
                <span style="font-size:1.1rem;color:#d97706;">' . $deadline . '</span>
            </div>
            <div style="text-align:center;margin-top:24px;">
                <a href="' . base_url('book/bayar/' . $b['id_booking']) . '"
                   style="background:linear-gradient(135deg,#4e54c8,#8f94fb);color:#fff;padding:14px 32px;border-radius:50px;text-decoration:none;font-weight:700;display:inline-block;">
                    Bayar Sekarang
                </a>
            </div>
        ', 'Konfirmasi Booking');
    }

    private function templateDikonfirmasi(array $b, float $total): string
    {
        return $this->wrap('
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:64px;height:64px;background:#d1fae5;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;">✅</div>
            </div>
            <h2 style="color:#059669;margin:0 0 8px;text-align:center;">Booking Dikonfirmasi!</h2>
            <p style="color:#6b7280;margin:0 0 24px;text-align:center;">Pembayaran Anda telah diverifikasi. Sampai jumpa di lapangan!</p>
            ' . $this->kodeBox($b['kode_booking']) . '
            ' . $this->tabelRingkasan($b, $total) . '
            <div style="background:#f0fdf4;border:1px solid #6ee7b7;border-radius:12px;padding:16px;margin:20px 0;text-align:center;">
                <strong style="color:#059669;">Lapangan sudah terkonfirmasi untuk Anda!</strong><br>
                <span style="color:#6b7280;font-size:.9rem;">Harap datang tepat waktu dan bawa kode booking ini.</span>
            </div>
        ', 'Booking Dikonfirmasi');
    }

    private function templateDitolak(array $b, string $alasan): string
    {
        return $this->wrap('
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;">❌</div>
            </div>
            <h2 style="color:#dc2626;margin:0 0 8px;text-align:center;">Pembayaran Ditolak</h2>
            <p style="color:#6b7280;margin:0 0 24px;text-align:center;">Bukti pembayaran Anda tidak dapat diverifikasi.</p>
            ' . $this->kodeBox($b['kode_booking']) . '
            <div style="background:#fff1f2;border:1px solid #fca5a5;border-radius:12px;padding:16px;margin:20px 0;">
                <strong style="color:#dc2626;">Alasan Penolakan:</strong><br>
                <span style="color:#6b7280;">' . esc($alasan) . '</span>
            </div>
            <div style="text-align:center;margin-top:24px;">
                <a href="' . base_url('book/bayar/' . $b['id_booking']) . '"
                   style="background:linear-gradient(135deg,#dc2626,#f87171);color:#fff;padding:14px 32px;border-radius:50px;text-decoration:none;font-weight:700;display:inline-block;">
                    Upload Ulang Bukti
                </a>
            </div>
        ', 'Pembayaran Ditolak');
    }

    private function kodeBox(string $kode): string
    {
        return '
        <div style="background:#f0f1ff;border:2px dashed #4e54c8;border-radius:12px;text-align:center;padding:16px;margin-bottom:20px;">
            <div style="color:#6b7280;font-size:.8rem;margin-bottom:4px;">Kode Booking</div>
            <div style="color:#4e54c8;font-size:1.6rem;font-weight:800;letter-spacing:2px;">' . $kode . '</div>
        </div>';
    }

    private function tabelRingkasan(array $b, float $total): string
    {
        $rows = [
            ['Nama Pemesan', $b['nama_pemesan']],
            ['Lapangan',     $b['lapangan']],
            ['Tanggal',      $b['tanggal']],
            ['Jam',          substr($b['jam_mulai'],0,5) . ' – ' . substr($b['jam_selesai'],0,5)],
            ['Total Bayar',  'Rp ' . number_format($total, 0, ',', '.')],
        ];

        $html = '<table style="width:100%;border-collapse:collapse;margin-bottom:8px;">';
        foreach ($rows as [$label, $value]) {
            $isBold = $label === 'Total Bayar';
            $html .= '<tr style="border-bottom:1px solid #f3f4f6;">
                <td style="padding:10px 8px;color:#6b7280;font-size:.9rem;width:40%;">' . $label . '</td>
                <td style="padding:10px 8px;font-weight:' . ($isBold ? '800' : '600') . ';color:' . ($isBold ? '#4e54c8' : '#1a1a2e') . ';font-size:' . ($isBold ? '1rem' : '.9rem') . ';">' . $value . '</td>
            </tr>';
        }
        $html .= '</table>';
        return $html;
    }

    private function wrap(string $content, string $title): string
    {
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body style="margin:0;padding:0;background:#f0f2f5;font-family:Segoe UI,sans-serif;">
        <div style="max-width:560px;margin:40px auto;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,.1);">
            <div style="background:linear-gradient(135deg,#4e54c8,#8f94fb);padding:28px 32px;text-align:center;">
                <div style="font-size:1.5rem;">🏟️</div>
                <div style="color:#fff;font-weight:800;font-size:1.2rem;margin-top:4px;">Sport Center</div>
                <div style="color:rgba(255,255,255,.7);font-size:.82rem;">Sistem Reservasi Lapangan Olahraga</div>
            </div>
            <div style="padding:32px;">' . $content . '</div>
            <div style="background:#f8f9fa;padding:16px 32px;text-align:center;border-top:1px solid #e9ecef;">
                <div style="color:#9ca3af;font-size:.78rem;">© ' . date('Y') . ' Sport Center. Email ini dikirim otomatis, mohon tidak membalas.</div>
            </div>
        </div>
        </body></html>';
    }
}
