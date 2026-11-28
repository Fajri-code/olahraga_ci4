<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Cek Status — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #0f172a;
            min-height: 100vh;
            color: #1e293b;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .main-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
            overflow: hidden;
        }
        .header-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
            color: #ffffff;
            padding: 32px 24px;
            text-align: center;
        }
        /* Tab Nav Modern */
        .nav-pills-custom {
            background: #f1f5f9;
            padding: 6px;
            border-radius: 16px;
            display: flex;
            gap: 6px;
        }
        .nav-pills-custom .nav-link {
            flex: 1;
            border-radius: 12px;
            font-weight: 600;
            color: #64748b;
            padding: 10px 16px;
            transition: all .2s;
            text-align: center;
            border: none;
        }
        .nav-pills-custom .nav-link.active {
            background: #ffffff;
            color: #4338ca;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .nav-pills-custom .nav-link.active.member-tab {
            color: #059669;
        }
        /* Progress timeline */
        .step-item {
            border-left: 3px solid #e2e8f0;
            padding-left: 16px;
            position: relative;
            margin-bottom: 14px;
        }
        .step-item::before {
            content:'';
            width:12px;
            height:12px;
            background:#cbd5e1;
            border-radius:50%;
            position:absolute;
            left:-8px;
            top:4px;
        }
        .step-item.done::before { background:#10b981; }
        .step-item.active::before { background:#4338ca; box-shadow:0 0 0 4px rgba(67,56,202,.2); }
        .step-item.cancelled::before { background:#ef4444; }

        .member-mini-card {
            background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
            border-radius: 16px;
            color: #fff;
            padding: 20px;
        }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 620px;">

    <!-- Brand Header -->
    <div class="text-center text-white mb-4">
        <a href="<?= base_url('/') ?>" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 mb-2">
            <i class="bi bi-dribbble text-warning fs-3"></i>
            <span class="fs-4 fw-bold">Sport Center</span>
        </a>
        <h4 class="fw-bold mb-1">Pusat Cek Status</h4>
        <p class="text-white text-opacity-75 small mb-0">Cek status reservasi harian atau kartu digital membership Anda di sini</p>
    </div>

    <!-- Flash message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Notifikasi Deteksi Pintar -->
    <?php if (! empty($smartRedirectMsg)): ?>
        <div class="alert alert-info alert-dismissible fade show rounded-4 shadow-sm mb-4 border-0">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
                <div class="small fw-semibold"><?= esc($smartRedirectMsg) ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        
        <div class="p-4 p-md-5">
            <!-- Pilihan Tab: Booking Reguler vs Member -->
            <ul class="nav nav-pills-custom mb-4" id="statusTabs" role="tablist">
                <li class="nav-item flex-grow-1" role="presentation">
                    <button class="nav-link w-100 <?= $tab !== 'member' ? 'active' : '' ?>"
                            id="pills-booking-tab" data-bs-toggle="pill" data-bs-target="#pills-booking" type="button" role="tab">
                        <i class="bi bi-ticket-perforated-fill me-2"></i>Sewa Lapangan (Reguler)
                    </button>
                </li>
                <li class="nav-item flex-grow-1" role="presentation">
                    <button class="nav-link member-tab w-100 <?= $tab === 'member' ? 'active' : '' ?>"
                            id="pills-member-tab" data-bs-toggle="pill" data-bs-target="#pills-member" type="button" role="tab">
                        <i class="bi bi-award-fill me-2"></i>Member Lapangan
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="statusTabsContent">

                <!-- ═══════════════════════════════════════════════════════ -->
                <!-- TAB 1: CEK BOOKING REGULER                             -->
                <!-- ═══════════════════════════════════════════════════════ -->
                <div class="tab-pane fade <?= $tab !== 'member' ? 'show active' : '' ?>" id="pills-booking" role="tabpanel">
                    
                    <form action="<?= base_url('book/cek-status') ?>" method="get" class="mb-4">
                        <input type="hidden" name="tab" value="booking">
                        <label class="form-label small fw-semibold text-dark">Masukkan Kode Booking Anda</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="kode" class="form-control font-monospace"
                                   placeholder="Contoh: BK-A1B2C3D4"
                                   value="<?= esc($tab !== 'member' ? ($kode ?? '') : '') ?>" required>
                            <button class="btn btn-primary px-4 fw-semibold" type="submit">
                                Cari
                            </button>
                        </div>
                        <div class="form-text small text-muted mt-1">
                            Kode booking didapatkan saat pertama kali memesan lapangan di form booking.
                        </div>
                    </form>

                    <?php if ($searched && $tab !== 'member'): ?>
                        <hr class="my-4">
                        <?php if (! $booking): ?>
                            <div class="alert alert-warning rounded-4 text-center p-4">
                                <i class="bi bi-exclamation-triangle fs-3 text-warning d-block mb-2"></i>
                                <h6 class="fw-bold">Booking Tidak Ditemukan</h6>
                                <p class="small text-muted mb-0">Kode booking <strong><?= esc($kode) ?></strong> tidak terdaftar dalam database. Pastikan kode yang dimasukkan sudah benar.</p>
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

                                $jadwalTime  = strtotime($booking['tanggal'] . ' ' . $booking['jam_mulai']);
                                $selisihJam  = ($jadwalTime - time()) / 3600;
                                $bisaRefund  = $selisihJam >= 24 && $booking['status'] !== 'Menunggu Pembayaran';
                                $bisBatal    = ! $isCancelled && $booking['status'] !== 'Ditolak';
                            ?>

                            <div class="border rounded-4 p-4 mb-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-secondary font-monospace fs-6 px-3 py-2"><?= esc($booking['kode_booking']) ?></span>
                                    <span class="badge bg-<?= $badgeColor ?> px-3 py-2 rounded-pill"><?= esc($booking['status']) ?></span>
                                </div>

                                <table class="table table-sm table-borderless small mb-0">
                                    <tr><td class="text-muted" style="width: 35%;">Nama Pemesan</td><td class="fw-semibold">: <?= esc($booking['nama_pemesan']) ?></td></tr>
                                    <tr><td class="text-muted">Lapangan</td><td class="fw-semibold">: <?= esc($booking['lapangan']) ?></td></tr>
                                    <tr><td class="text-muted">Tanggal Main</td><td class="fw-semibold">: <?= date('d M Y', strtotime($booking['tanggal'])) ?></td></tr>
                                    <tr><td class="text-muted">Waktu Main</td><td class="fw-semibold">: <?= substr($booking['jam_mulai'],0,5) ?> – <?= substr($booking['jam_selesai'],0,5) ?></td></tr>
                                    <?php if (! empty($booking['is_member'])): ?>
                                        <tr><td class="text-muted">Diskon Member</td><td>: <span class="badge bg-success bg-opacity-25 text-success border border-success">Member Aktif (<?= esc($booking['kode_member']) ?>)</span></td></tr>
                                    <?php endif; ?>
                                </table>

                                <?php if ($booking['status'] === 'Ditolak' && ! empty($booking['alasan_tolak'])): ?>
                                    <div class="alert alert-danger small mt-3 mb-0">
                                        <i class="bi bi-x-circle me-2"></i><strong>Alasan penolakan:</strong> <?= esc($booking['alasan_tolak']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($booking['status'] === 'Dibatalkan - Refund'): ?>
                                    <div class="alert alert-primary small mt-3 mb-0">
                                        <i class="bi bi-arrow-repeat me-2"></i><strong>Refund sedang diproses.</strong> Status: <span class="badge bg-<?= $booking['refund_status'] === 'Selesai' ? 'success' : 'warning text-dark' ?>"><?= esc($booking['refund_status'] ?? 'Pending') ?></span>
                                    </div>
                                <?php endif; ?>

                                <!-- Timeline Progress -->
                                <?php if (! $isCancelled): ?>
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="fw-bold small mb-2 text-dark">Status Tahapan:</div>
                                        <div class="step-item <?= $cur >= 0 ? 'done' : '' ?>"><div class="small fw-semibold">1. Booking Dibuat</div></div>
                                        <div class="step-item <?= $cur > 0 ? 'done' : ($cur === 0 ? 'active' : '') ?>"><div class="small fw-semibold">2. Upload Bukti Pembayaran</div></div>
                                        <div class="step-item <?= $cur > 1 ? 'done' : ($cur === 1 ? 'active' : '') ?>"><div class="small fw-semibold">3. Verifikasi Pembayaran oleh Admin</div></div>
                                        <div class="step-item <?= $cur === 2 ? 'done' : '' ?>" style="margin-bottom:0;"><div class="small fw-semibold">4. Booking Selesai & Dikonfirmasi</div></div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-grid gap-2">
                                <?php if (in_array($booking['status'], ['Menunggu Pembayaran', 'Ditolak'], true)): ?>
                                    <a href="<?= base_url('book/bayar/' . $booking['id_booking']) ?>" class="btn btn-primary fw-bold py-2 rounded-3">
                                        <i class="bi bi-wallet2 me-2"></i>Lanjut ke Pembayaran
                                    </a>
                                <?php endif; ?>

                                <?php if ($bisBatal): ?>
                                    <button type="button" class="btn btn-outline-danger btn-sm py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalBatal">
                                        <i class="bi bi-x-circle me-1"></i>Batalkan Booking
                                    </button>
                                <?php endif; ?>
                            </div>

                        <?php endif; ?>
                    <?php endif; ?>

                </div>

                <!-- ═══════════════════════════════════════════════════════ -->
                <!-- TAB 2: CEK STATUS MEMBER & KARTU DIGITAL               -->
                <!-- ═══════════════════════════════════════════════════════ -->
                <div class="tab-pane fade <?= $tab === 'member' ? 'show active' : '' ?>" id="pills-member" role="tabpanel">
                    
                    <form action="<?= base_url('book/cek-status') ?>" method="get" class="mb-4">
                        <input type="hidden" name="tab" value="member">
                        <label class="form-label small fw-semibold text-dark">Masukkan Kode Member, No. HP, atau Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person-badge text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control"
                                   placeholder="Contoh: MBR-2611-8879 atau 08123456789"
                                   value="<?= esc($tab === 'member' ? ($keyword ?? '') : '') ?>" required>
                            <button class="btn btn-success px-4 fw-semibold" type="submit">
                                Cari
                            </button>
                        </div>
                        <div class="form-text small text-muted mt-1">
                            Bisa dicari menggunakan Kode Member resmi, nomor WhatsApp, atau email terdaftar.
                        </div>
                    </form>

                    <?php if ($searched && $tab === 'member'): ?>
                        <hr class="my-4">
                        <?php if (! $member): ?>
                            <div class="alert alert-warning rounded-4 text-center p-4">
                                <i class="bi bi-exclamation-triangle fs-3 text-warning d-block mb-2"></i>
                                <h6 class="fw-bold">Data Member Tidak Ditemukan</h6>
                                <p class="small text-muted mb-0">Pencarian untuk <strong><?= esc($keyword) ?></strong> tidak ditemukan. Silakan periksa kembali kode member, nomor HP, atau email Anda.</p>
                            </div>
                        <?php else: ?>
                            <?php
                                $badgeM = match($member['status']) {
                                    'Aktif'               => 'bg-success',
                                    'Menunggu Verifikasi' => 'bg-info text-dark',
                                    'Ditolak'             => 'bg-danger',
                                    default               => 'bg-warning text-dark',
                                };
                            ?>

                            <div class="member-mini-card mb-3 shadow-sm">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="badge bg-light text-dark font-monospace"><?= esc($member['kode_member']) ?></span>
                                        <h5 class="fw-bold text-white mt-1 mb-0"><?= esc($member['nama_lengkap']) ?></h5>
                                        <?php if (! empty($member['nama_tim']) && $member['nama_tim'] !== '-'): ?>
                                            <div class="text-warning small"><i class="bi bi-shield-fill-check me-1"></i><?= esc($member['nama_tim']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge <?= $badgeM ?> px-3 py-1 rounded-pill fw-bold">
                                        <?= esc($member['status']) ?>
                                    </span>
                                </div>

                                <div class="row g-2 small border-top border-white border-opacity-25 pt-2">
                                    <div class="col-6">
                                        <span class="text-white text-opacity-75 d-block" style="font-size:.7rem;">LAPANGAN</span>
                                        <strong><?= esc($member['lapangan']) ?></strong>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="text-white text-opacity-75 d-block" style="font-size:.7rem;">JADWAL RUTIN</span>
                                        <strong>Setiap <?= esc($member['hari_rutin']) ?>, <?= substr($member['jam_mulai'],0,5) ?></strong>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <span class="text-white text-opacity-75 d-block" style="font-size:.7rem;">MASA BERLAKU</span>
                                        <span><?= date('d M Y', strtotime($member['tanggal_mulai'])) ?> s/d <?= date('d M Y', strtotime($member['tanggal_berakhir'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="<?= base_url('member/status/' . $member['kode_member']) ?>" class="btn btn-success fw-bold py-2 rounded-3 shadow-sm">
                                    <i class="bi bi-person-vcard me-2"></i>Buka Kartu Member & Download
                                </a>
                                <?php if ($member['status'] === 'Menunggu Pembayaran'): ?>
                                    <a href="<?= base_url('member/bayar/' . $member['id_member']) ?>" class="btn btn-outline-warning text-dark fw-semibold py-2 rounded-3">
                                        <i class="bi bi-wallet2 me-2"></i>Selesaikan Pembayaran Member
                                    </a>
                                <?php endif; ?>
                            </div>

                        <?php endif; ?>
                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- Navigasi Bawah -->
    <div class="d-flex justify-content-center gap-3 small">
        <a href="<?= base_url('book') ?>" class="text-white text-opacity-75 text-decoration-none">
            <i class="bi bi-calendar-plus me-1"></i>Sewa Lapangan
        </a>
        <span class="text-white text-opacity-50">•</span>
        <a href="<?= base_url('member') ?>" class="text-white text-opacity-75 text-decoration-none">
            <i class="bi bi-award me-1"></i>Daftar Member
        </a>
        <span class="text-white text-opacity-50">•</span>
        <a href="<?= base_url('/') ?>" class="text-white text-opacity-75 text-decoration-none">
            <i class="bi bi-house me-1"></i>Beranda
        </a>
    </div>

</div>

<!-- Modal Konfirmasi Batal Booking -->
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
