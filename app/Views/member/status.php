<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Membership — <?= esc($member['kode_member']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #0f172a;
            min-height: 100vh;
            color: #334155;
            font-family: system-ui, -apple-system, sans-serif;
        }
        /* Kartu Member Digital Resmi */
        .member-card-wrapper {
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #0f172a 100%);
            border-radius: 24px;
            padding: 32px;
            color: #ffffff;
            box-shadow: 0 20px 50px rgba(4, 120, 87, 0.45);
            position: relative;
            overflow: hidden;
            border: 1.5px solid rgba(16, 185, 129, 0.3);
        }
        .member-card-wrapper::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            top: -60px;
            right: -60px;
            border-radius: 50%;
        }
        .status-chip {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: .8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .chip-aktif { background: #10b981; color: #ffffff; }

        .detail-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .member-card-wrapper { box-shadow: none !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 680px;">

    <!-- Flash message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success rounded-4 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- JIKA STATUS SUDAH AKTIF (KARTU RESMI TERBIT) -->
    <?php if ($member['status'] === 'Aktif'): ?>

        <!-- Kartu Member Digital Resmi -->
        <div class="member-card-wrapper mb-4" id="digitalMemberCard">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-dribbble text-warning fs-3"></i>
                    <div>
                        <h5 class="fw-bold mb-0 text-white letter-spacing-1">SPORT CENTER</h5>
                        <small class="text-white text-opacity-75" style="font-size: .7rem; letter-spacing: 2px;">OFFICIAL MEMBER CARD</small>
                    </div>
                </div>
                <div>
                    <span class="status-chip chip-aktif">
                        <i class="bi bi-patch-check-fill"></i> MEMBER AKTIF
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <small class="text-white text-opacity-75 text-uppercase fw-semibold" style="font-size: .75rem;">Nama Member / Tim</small>
                <h2 class="fw-bold text-white mb-0"><?= esc($member['nama_lengkap']) ?></h2>
                <?php if (! empty($member['nama_tim']) && $member['nama_tim'] !== '-'): ?>
                    <div class="text-warning small fw-semibold mt-1"><i class="bi bi-shield-fill-check me-1"></i><?= esc($member['nama_tim']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row g-2 pt-3 border-top border-white border-opacity-25">
                <div class="col-6">
                    <small class="text-white text-opacity-75 d-block" style="font-size: .7rem;">LAPANGAN LANGGANAN</small>
                    <strong class="text-white fs-6"><?= esc($member['lapangan']) ?></strong>
                </div>
                <div class="col-6 text-end">
                    <small class="text-white text-opacity-75 d-block" style="font-size: .7rem;">JADWAL RUTIN MINGGUAN</small>
                    <strong class="text-white fs-6">Setiap <?= esc($member['hari_rutin']) ?>, <?= substr($member['jam_mulai'],0,5) ?></strong>
                </div>
                <div class="col-7 mt-3">
                    <small class="text-white text-opacity-75 d-block" style="font-size: .7rem;">MASA BERLAKU</small>
                    <span class="text-white fw-semibold small"><?= date('d M Y', strtotime($member['tanggal_mulai'])) ?> – <?= date('d M Y', strtotime($member['tanggal_berakhir'])) ?></span>
                </div>
                <div class="col-5 mt-3 text-end">
                    <small class="text-white text-opacity-75 d-block" style="font-size: .7rem;">KODE MEMBER</small>
                    <span class="font-monospace text-warning fw-bold fs-6"><?= esc($member['kode_member']) ?></span>
                </div>
            </div>
        </div>

        <div class="alert alert-success rounded-4 p-3 text-center mb-4 border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i><strong>Kartu Member Resmi Aktif!</strong> Tunjukkan kartu digital ini kepada petugas saat check-in lapangan.
        </div>

    <!-- JIKA STATUS MENUNGGU VERIFIKASI -->
    <?php elseif ($member['status'] === 'Menunggu Verifikasi'): ?>

        <div class="card detail-card p-4 p-md-5 mb-4 text-center">
            <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                <i class="bi bi-hourglass-split fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Pembayaran Sedang Diverifikasi Admin</h4>
            <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
                Terima kasih! Bukti transfer pendaftaran membership telah kami terima. 
                <br><strong>Kartu Member Digital Resmi</strong> akan diterbitkan dan aktif di halaman ini begitu admin menyelesaikan verifikasi pembayaran Anda.
            </p>

            <div class="p-3 bg-light rounded-4 text-start mb-4 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Kode Pengajuan:</span>
                    <span class="badge bg-secondary font-monospace"><?= esc($member['kode_member']) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Status Saat Ini:</span>
                    <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-clock me-1"></i>Menunggu Verifikasi</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Lapangan & Paket:</span>
                    <span class="fw-semibold small"><?= esc($member['lapangan']) ?> (<?= esc($member['paket_member']) ?>)</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Jadwal Rutin:</span>
                    <span class="fw-semibold small text-success">Setiap <?= esc($member['hari_rutin']) ?>, <?= substr($member['jam_mulai'],0,5) ?> - <?= substr($member['jam_selesai'],0,5) ?></span>
                </div>
            </div>

            <?php if (! empty($member['bukti_bayar'])): ?>
                <div class="mb-3">
                    <div class="small text-muted mb-2">Bukti Pembayaran yang Diunggah:</div>
                    <img src="<?= base_url('uploads/bukti_bayar/' . $member['bukti_bayar']) ?>"
                         class="img-fluid rounded-3 border shadow-sm" style="max-height: 180px;" alt="Bukti Transfer">
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-center gap-2 mt-2">
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh Status
                </button>
            </div>
        </div>

    <!-- JIKA STATUS MENUNGGU PEMBAYARAN -->
    <?php elseif ($member['status'] === 'Menunggu Pembayaran'): ?>

        <div class="card detail-card p-4 p-md-5 mb-4 text-center">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                <i class="bi bi-credit-card fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Menunggu Pembayaran</h4>
            <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
                Pendaftaran membership Anda telah dicatat dengan kode <strong><?= esc($member['kode_member']) ?></strong>. 
                Silakan selesaikan pembayaran agar jadwal rutin Anda dapat dikonfirmasi oleh admin.
            </p>

            <a href="<?= base_url('member/bayar/' . $member['id_member']) ?>" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow-sm">
                <i class="bi bi-wallet2 me-2"></i>Buka Halaman Pembayaran
            </a>
        </div>

    <!-- JIKA STATUS DITOLAK -->
    <?php elseif ($member['status'] === 'Ditolak'): ?>

        <div class="card detail-card p-4 p-md-5 mb-4 text-center">
            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                <i class="bi bi-x-circle fs-1"></i>
            </div>
            <h4 class="fw-bold text-danger mb-2">Pendaftaran Membership Ditolak</h4>
            <p class="text-muted small mx-auto mb-3" style="max-width: 480px;">
                Mohon maaf, pengajuan membership Anda belum dapat disetujui oleh admin.
            </p>
            <?php if (! empty($member['catatan'])): ?>
                <div class="alert alert-danger text-start small mx-auto mb-4" style="max-width: 450px;">
                    <strong>Alasan:</strong> <?= esc($member['catatan']) ?>
                </div>
            <?php endif; ?>
            <a href="<?= base_url('member') ?>" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-arrow-repeat me-1"></i>Daftar Ulang Member
            </a>
        </div>

    <?php endif; ?>

    <!-- Rincian Data Member (Selalu Tersedia) -->
    <div class="card detail-card p-4 mb-4">
        <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle me-2 text-success"></i>Rincian Pengajuan Membership</h6>
        
        <div class="row g-2 small">
            <div class="col-5 text-muted">Nama Member / Tim</div>
            <div class="col-7 fw-semibold text-end"><?= esc($member['nama_lengkap']) ?> <?= !empty($member['nama_tim']) && $member['nama_tim'] !== '-' ? '('.esc($member['nama_tim']).')' : '' ?></div>

            <div class="col-5 text-muted">Lapangan</div>
            <div class="col-7 fw-semibold text-end"><?= esc($member['lapangan']) ?></div>

            <div class="col-5 text-muted">Paket Langganan</div>
            <div class="col-7 fw-semibold text-end"><?= esc($member['paket_member']) ?> (<?= $member['total_sesi'] ?> Pertemuan)</div>

            <div class="col-5 text-muted">Jadwal Rutin Mingguan</div>
            <div class="col-7 fw-semibold text-end">Setiap <?= esc($member['hari_rutin']) ?>, <?= substr($member['jam_mulai'],0,5) ?> – <?= substr($member['jam_selesai'],0,5) ?></div>

            <div class="col-5 text-muted">Masa Berlaku</div>
            <div class="col-7 fw-semibold text-end"><?= date('d M Y', strtotime($member['tanggal_mulai'])) ?> – <?= date('d M Y', strtotime($member['tanggal_berakhir'])) ?></div>

            <div class="col-5 text-muted">Nomor WhatsApp</div>
            <div class="col-7 fw-semibold text-end"><?= esc($member['no_telp']) ?></div>

            <div class="col-5 text-muted">Email</div>
            <div class="col-7 fw-semibold text-end"><?= esc($member['email']) ?></div>

            <div class="col-12"><hr class="my-2"></div>

            <div class="col-5 fw-bold fs-6">Total Biaya</div>
            <div class="col-7 fw-bold fs-6 text-success text-end">Rp <?= number_format($member['total_biaya'], 0, ',', '.') ?></div>
        </div>
    </div>

    <!-- Tombol Aksi Bawah -->
    <div class="d-flex flex-wrap gap-2 no-print">
        <?php if ($member['status'] === 'Aktif'): ?>
            <button type="button" id="btnDownloadCard" class="btn btn-success flex-grow-1 fw-bold py-2 rounded-3 shadow-sm" onclick="downloadMemberCard()">
                <i class="bi bi-download me-2"></i>Download Kartu Member (Gambar)
            </button>
        <?php endif; ?>
        <a href="<?= base_url('book/cek-status?tab=member') ?>" class="btn btn-outline-light flex-grow-1 py-2 rounded-3">
            <i class="bi bi-search me-1"></i>Cek Status Lain
        </a>
        <a href="<?= base_url('/') ?>" class="btn btn-light py-2 px-3 rounded-3">
            <i class="bi bi-house me-1"></i>Beranda
        </a>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
function downloadMemberCard() {
    const card = document.getElementById('digitalMemberCard');
    const btn = document.getElementById('btnDownloadCard');
    if (!card || !btn) return;

    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Menyimpan Gambar...';
    btn.disabled = true;

    html2canvas(card, {
        scale: 3, // Kualitas HD / High Resolution
        useCORS: true,
        backgroundColor: null,
        logging: false
    }).then(function(canvas) {
        const link = document.createElement('a');
        link.download = 'Kartu-Member-<?= esc($member['kode_member']) ?>.png';
        link.href = canvas.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        btn.innerHTML = originalHtml;
        btn.disabled = false;
    }).catch(function(err) {
        console.error('Download card error:', err);
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        alert('Gagal mendownload kartu member.');
    });
}
</script>
</body>
</html>
