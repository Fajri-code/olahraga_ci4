<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; min-height: 100vh; }
        .main-card { border: none; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.08); }
        .step-item { border-left: 3px solid #e9ecef; padding-left: 16px; position: relative; margin-bottom: 14px; }
        .step-item::before { content:''; width:12px; height:12px; background:#e9ecef; border-radius:50%; position:absolute; left:-8px; top:4px; }
        .step-item.done::before   { background:#198754; }
        .step-item.active::before { background:#4e54c8; box-shadow:0 0 0 4px rgba(78,84,200,.2); }
        .step-item.cancelled::before { background:#dc2626; }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width:560px;">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card overflow-hidden">
        <div class="text-center py-4" style="background:linear-gradient(135deg,#4e54c8,#8f94fb);">
            <i class="bi bi-ticket-perforated-fill text-white" style="font-size:2.5rem;"></i>
            <h5 class="text-white fw-bold mt-2 mb-0">Cek Status Booking</h5>
        </div>

        <div class="card-body p-4">
            <form action="<?= base_url('book/cek-status') ?>" method="post" class="mb-4">
                <?= csrf_field() ?>
                <label class="form-label fw-semibold">Kode Booking</label>
                <div class="input-group">
                    <input type="text" name="kode_booking" class="form-control"
                           placeholder="Contoh: BK-A1B2C3D4"
                           value="<?= esc($kode ?? '') ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-1"></i>Cek
                    </button>
                </div>
            </form>

            <?php if ($searched): ?>
                <?php if (! $booking): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>Kode booking tidak ditemukan.
                    </div>
                <?php else: ?>
                    <?php
                        $isCancelled = in_array($booking['status'], ['Dibatalkan', 'Dibatalkan - Refund', 'Dibatalkan - No Refund'], true);

                        $badgeColor = match($booking['status']) {
                            'Menunggu Pembayaran'    => 'warning text-dark',
                            'Menunggu Verifikasi'    => 'info text-dark',
                            'Dikonfirmasi'           => 'success',
                            'Ditolak'                => 'danger',
                            'Dibatalkan - Refund'    => 'primary',
                            'Dibatalkan - No Refund' => 'secondary',
                            default                  => 'secondary',
                        };

                        $steps = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'];
                        $cur   = array_search($booking['status'], $steps, true);
                        if ($cur === false) $cur = -1;

                        // Cek refund policy
                        $jadwalTime  = strtotime($booking['tanggal'] . ' ' . $booking['jam_mulai']);
                        $selisihJam  = ($jadwalTime - time()) / 3600;
                        $bisaRefund  = $selisihJam >= 24 && $booking['status'] !== 'Menunggu Pembayaran';

                        // Status yang boleh batal oleh user
                        $bisBatal = ! $isCancelled && $booking['status'] !== 'Ditolak';
                    ?>

                    <div class="text-center mb-3">
                        <div class="fw-bold fs-5 text-primary"><?= esc($booking['kode_booking']) ?></div>
                        <span class="badge bg-<?= $badgeColor ?> px-3 mt-1"><?= esc($booking['status']) ?></span>
                    </div>

                    <table class="table table-sm mb-3">
                        <tr><td class="text-muted">Nama</td><td class="fw-semibold"><?= esc($booking['nama_pemesan']) ?></td></tr>
                        <tr><td class="text-muted">Lapangan</td><td class="fw-semibold"><?= esc($booking['lapangan']) ?></td></tr>
                        <tr><td class="text-muted">Tanggal</td><td class="fw-semibold"><?= esc($booking['tanggal']) ?></td></tr>
                        <tr><td class="text-muted">Jam</td><td class="fw-semibold"><?= substr($booking['jam_mulai'],0,5) ?> – <?= substr($booking['jam_selesai'],0,5) ?></td></tr>
                    </table>

                    <?php if ($booking['status'] === 'Ditolak' && ! empty($booking['alasan_tolak'])): ?>
                        <div class="alert alert-danger small">
                            <i class="bi bi-x-circle me-2"></i><strong>Alasan penolakan:</strong> <?= esc($booking['alasan_tolak']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($booking['status'] === 'Dibatalkan - Refund'): ?>
                        <div class="alert alert-primary small">
                            <i class="bi bi-arrow-repeat me-2"></i><strong>Refund sedang diproses.</strong>
                            Status: <span class="badge bg-<?= $booking['refund_status'] === 'Selesai' ? 'success' : 'warning text-dark' ?>"><?= esc($booking['refund_status'] ?? 'Pending') ?></span>
                            <div class="mt-1 text-muted">Tim admin akan menghubungi Anda untuk proses pengembalian dana.</div>
                        </div>
                    <?php endif; ?>

                    <?php if ($booking['status'] === 'Dibatalkan - No Refund'): ?>
                        <div class="alert alert-secondary small">
                            <i class="bi bi-x-circle me-2"></i>Booking dibatalkan. Tidak ada refund (pembatalan kurang dari H-1).
                        </div>
                    <?php endif; ?>

                    <!-- Progress -->
                    <?php if (! $isCancelled): ?>
                    <div class="mt-3 mb-3">
                        <div class="fw-semibold small mb-2">Progress:</div>
                        <div class="step-item <?= $cur >= 0 ? 'done' : '' ?>"><div class="small fw-semibold">Booking Dibuat</div></div>
                        <div class="step-item <?= $cur > 0 ? 'done' : ($cur === 0 ? 'active' : '') ?>"><div class="small fw-semibold">Upload Bukti Pembayaran</div></div>
                        <div class="step-item <?= $cur > 1 ? 'done' : ($cur === 1 ? 'active' : '') ?>"><div class="small fw-semibold">Verifikasi Admin</div></div>
                        <div class="step-item <?= $cur === 2 ? 'done' : '' ?>" style="margin-bottom:0;"><div class="small fw-semibold">Booking Dikonfirmasi</div></div>
                    </div>
                    <?php endif; ?>

                    <!-- Aksi -->
                    <div class="d-grid gap-2 mt-3">
                        <?php if (in_array($booking['status'], ['Menunggu Pembayaran', 'Ditolak'], true)): ?>
                            <a href="<?= base_url('book/bayar/' . $booking['id_booking']) ?>" class="btn btn-primary">
                                <i class="bi bi-credit-card me-2"></i>Lanjut ke Pembayaran
                            </a>
                        <?php endif; ?>

                        <?php if ($bisBatal): ?>
                            <!-- Info refund policy -->
                            <?php if ($booking['status'] !== 'Menunggu Pembayaran'): ?>
                                <div class="alert py-2 mb-0 <?= $bisaRefund ? 'alert-success' : 'alert-warning' ?> small">
                                    <?php if ($bisaRefund): ?>
                                        <i class="bi bi-check-circle me-2"></i>Pembatalan ini <strong>mendapat refund 100%</strong> (lebih dari H-1).
                                    <?php else: ?>
                                        <i class="bi bi-exclamation-triangle me-2"></i>Pembatalan ini <strong>tidak mendapat refund</strong> (kurang dari H-1).
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBatal">
                                <i class="bi bi-x-circle me-2"></i>Batalkan Booking
                            </button>
                        <?php endif; ?>
                    </div>

                <?php endif; ?>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="<?= base_url('book') ?>" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Booking
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Batal -->
<?php if (! empty($booking) && isset($bisBatal) && $bisBatal): ?>
<div class="modal fade" id="modalBatal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-x-circle me-2"></i>Batalkan Booking</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Anda yakin ingin membatalkan booking ini?</p>
                <table class="table table-sm small">
                    <tr><td class="text-muted">Lapangan</td><td><?= esc($booking['lapangan']) ?></td></tr>
                    <tr><td class="text-muted">Tanggal</td><td><?= esc($booking['tanggal']) ?></td></tr>
                    <tr><td class="text-muted">Jam</td><td><?= substr($booking['jam_mulai'],0,5) ?> – <?= substr($booking['jam_selesai'],0,5) ?></td></tr>
                </table>

                <?php if ($booking['status'] !== 'Menunggu Pembayaran'): ?>
                    <div class="alert <?= $bisaRefund ? 'alert-success' : 'alert-warning' ?> small py-2 mb-0">
                        <?php if ($bisaRefund): ?>
                            <i class="bi bi-check-circle me-1"></i><strong>Refund 100%</strong> akan diproses oleh admin.
                        <?php else: ?>
                            <i class="bi bi-exclamation-triangle me-1"></i><strong>Tidak ada refund</strong> — pembatalan kurang dari 24 jam sebelum jadwal.
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary small py-2 mb-0">
                        <i class="bi bi-info-circle me-1"></i>Belum ada pembayaran, tidak ada refund.
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak, Kembali</button>
                <form action="<?= base_url('book/batal/' . ($booking['kode_booking'] ?? '')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>Ya, Batalkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
