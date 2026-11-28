<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Booking — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            --dark-bg: #0f172a;
        }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #111827 100%);
            min-height: 100vh;
            color: #334155;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .main-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
            background: #ffffff;
            overflow: hidden;
        }
        .card-header-gradient {
            background: var(--primary-gradient);
            padding: 36px 28px 28px;
            text-align: center;
            color: #ffffff;
        }
        .kode-box {
            background: #f8faff;
            border: 2px dashed #6366f1;
            border-radius: 16px;
            padding: 16px;
        }
        .bank-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            background: #ffffff;
            transition: all .2s ease;
        }
        .bank-card:hover {
            border-color: #6366f1;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.12);
        }
        .bank-badge {
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: .8rem;
        }
        .badge-bca { background: #e0f2fe; color: #0369a1; }
        .badge-mandiri { background: #fef3c7; color: #92400e; }
        .badge-bri { background: #dbeafe; color: #1e40af; }
        .badge-bni { background: #ffedd5; color: #c2410c; }
        .badge-ewallet { background: #ecfdf5; color: #047857; }

        .nav-pills .nav-link {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            margin-right: 8px;
            margin-bottom: 8px;
            font-size: .9rem;
            transition: all .2s;
        }
        .nav-pills .nav-link.active {
            background: var(--primary-gradient);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(78, 84, 200, 0.3);
        }
        .upload-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            background: #f8fafc;
            cursor: pointer;
            transition: all .2s;
        }
        .upload-zone:hover {
            border-color: #6366f1;
            background: #f5f7ff;
        }
        .step-item {
            border-left: 3px solid #e2e8f0;
            padding-left: 18px;
            position: relative;
            margin-bottom: 16px;
        }
        .step-item::before {
            content: '';
            width: 14px;
            height: 14px;
            background: #cbd5e1;
            border-radius: 50%;
            position: absolute;
            left: -8.5px;
            top: 3px;
        }
        .step-item.done::before {
            background: #10b981;
        }
        .step-item.active::before {
            background: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25);
        }
        #previewBukti {
            max-height: 220px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .no-print { display: none !important; }
            .main-card { box-shadow: none !important; }
        }
    </style>
</head>
<body class="py-4 py-md-5">
<div class="container" style="max-width: 720px;">

    <!-- Flash message -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card">
        <!-- Header -->
        <div class="card-header-gradient">
            <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle p-3 mb-2">
                <i class="bi bi-credit-card-2-front text-white fs-2"></i>
            </div>
            <h4 class="fw-bold mb-1">Selesaikan Pembayaran</h4>
            <p class="text-white text-opacity-75 small mb-0">Reservasi lapangan akan dikonfirmasi otomatis setelah pembayaran diverifikasi admin</p>
        </div>

        <div class="card-body p-4 p-md-5">

            <!-- Kode Booking & Status -->
            <div class="kode-box text-center mb-4">
                <div class="text-muted small fw-semibold text-uppercase">Kode Booking Reservasi</div>
                <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                    <span class="fw-bold fs-3 text-primary letter-spacing-1"><?= esc($booking['kode_booking']) ?></span>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0" onclick="copyText('<?= esc($booking['kode_booking']) ?>', this)" title="Salin Kode Booking">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>

                <?php
                    $badgeStyle = match($booking['status']) {
                        'Menunggu Pembayaran' => 'bg-warning text-dark',
                        'Menunggu Verifikasi' => 'bg-info text-dark',
                        'Dikonfirmasi'        => 'bg-success text-white',
                        'Ditolak'             => 'bg-danger text-white',
                        default               => 'bg-secondary text-white',
                    };
                ?>
                <div class="mt-2">
                    <span class="badge <?= $badgeStyle ?> px-3 py-2 rounded-pill fs-7">
                        <i class="bi bi-record-circle me-1"></i><?= esc($booking['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Pesan jika ditolak -->
            <?php if ($booking['status'] === 'Ditolak' && ! empty($booking['alasan_tolak'])): ?>
                <div class="alert alert-danger rounded-4 p-3 mb-4">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-x-octagon-fill fs-5 mt-1 text-danger"></i>
                        <div>
                            <strong>Pembayaran Sebelumnya Ditolak:</strong>
                            <div class="small mt-1"><?= esc($booking['alasan_tolak']) ?></div>
                            <div class="small text-muted mt-1">Silakan transfer sesuai instruksi di bawah dan unggah ulang bukti yang sah.</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Countdown Timer -->
            <?php if ($booking['status'] === 'Menunggu Pembayaran' && ! empty($booking['deadline_bayar'])): ?>
                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 rounded-4 d-flex justify-content-between align-items-center mb-4 p-3">
                    <span class="text-dark small">
                        <i class="bi bi-stopwatch text-warning me-2 fs-5"></i>Batas Waktu Pembayaran:
                    </span>
                    <span class="fw-bold fs-6 text-dark bg-white px-3 py-1 rounded-pill shadow-sm" id="countdown" data-deadline="<?= esc($booking['deadline_bayar']) ?>">
                        Memuat...
                    </span>
                </div>
            <?php endif; ?>

            <!-- Ringkasan Booking -->
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt me-2 text-primary"></i>Ringkasan Reservasi</h6>
                <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0 no-print" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Cetak
                </button>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-borderless table-sm mb-0">
                    <tbody class="border-top">
                        <tr><td class="text-muted py-2">Nama Pemesan</td><td class="fw-semibold text-end py-2"><?= esc($booking['nama_pemesan']) ?></td></tr>
                        <tr><td class="text-muted py-2">Email Pemesan</td><td class="fw-semibold text-end py-2"><?= esc($booking['email']) ?></td></tr>
                        <tr><td class="text-muted py-2">Lapangan</td><td class="fw-semibold text-end py-2 text-primary"><?= esc($booking['lapangan']) ?></td></tr>
                        <tr><td class="text-muted py-2">Tanggal Main</td><td class="fw-semibold text-end py-2"><?= esc(date('d F Y', strtotime($booking['tanggal']))) ?></td></tr>
                        <tr><td class="text-muted py-2">Waktu / Durasi</td><td class="fw-semibold text-end py-2"><?= substr($booking['jam_mulai'],0,5) ?> – <?= substr($booking['jam_selesai'],0,5) ?> (<?= (int)$durasi ?> Jam)</td></tr>
                        <tr>
                            <td class="text-muted py-2">Tarif Sewa</td>
                            <td class="fw-semibold text-end py-2">
                                <?php if (! empty($booking['is_member'])): ?>
                                    <span class="badge bg-success me-1">⭐️ Tarif Member</span>
                                    <span class="text-success">Rp <?= number_format($hargaPerJam ?? $booking['harga_dipakai'] ?? $booking['harga_per_jam'], 0, ',', '.') ?> / jam</span>
                                    <del class="text-muted small ms-1">Rp <?= number_format($booking['harga_per_jam'], 0, ',', '.') ?></del>
                                <?php else: ?>
                                    Rp <?= number_format($booking['harga_per_jam'], 0, ',', '.') ?> / jam
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr class="table-primary border-top">
                            <td class="fw-bold py-3 fs-6">Total Pembayaran</td>
                            <td class="fw-bold text-end py-3 text-primary fs-5">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                                <button type="button" class="btn btn-sm btn-outline-primary ms-1 py-0 px-2 rounded-pill" onclick="copyText('<?= (int)$total ?>', this)" title="Salin Nominal">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if (in_array($booking['status'], ['Menunggu Pembayaran', 'Ditolak'], true)): ?>

                <hr class="my-4">

                <!-- Pilihan Metode Pembayaran -->
                <h6 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-wallet2 me-2 text-primary"></i>Pilih Metode Pembayaran
                </h6>

                <ul class="nav nav-pills mb-3" id="paymentTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="bank-tab" data-bs-toggle="pill" data-bs-target="#tab-bank" type="button" role="tab">
                            <i class="bi bi-bank me-1"></i>Transfer Bank
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="qris-tab" data-bs-toggle="pill" data-bs-target="#tab-qris" type="button" role="tab">
                            <i class="bi bi-qr-code-scan me-1"></i>QRIS (Semua E-Wallet)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ewallet-tab" data-bs-toggle="pill" data-bs-target="#tab-ewallet" type="button" role="tab">
                            <i class="bi bi-phone me-1"></i>E-Wallet Direct
                        </button>
                    </li>
                </ul>

                <div class="tab-content mb-4" id="paymentTabContent">
                    <!-- Tab Transfer Bank -->
                    <div class="tab-pane fade show active" id="tab-bank" role="tabpanel">
                        <div class="row g-3">
                            <!-- BCA -->
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-bca">Bank BCA</span>
                                        <small class="text-muted">Online 24 Jam</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Rekening:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">1234 5678 90</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('1234567890', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Official</strong></div>
                                </div>
                            </div>

                            <!-- Mandiri -->
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-mandiri">Bank Mandiri</span>
                                        <small class="text-muted">Online 24 Jam</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Rekening:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">137 00 987654 3</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('137009876543', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Official</strong></div>
                                </div>
                            </div>

                            <!-- BRI -->
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-bri">Bank BRI</span>
                                        <small class="text-muted">Online 24 Jam</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Rekening:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">0341 0100 2345 531</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('034101002345531', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Official</strong></div>
                                </div>
                            </div>

                            <!-- BNI -->
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-bni">Bank BNI</span>
                                        <small class="text-muted">Online 24 Jam</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Rekening:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">0845 678 910</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('0845678910', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Official</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab QRIS -->
                    <div class="tab-pane fade" id="tab-qris" role="tabpanel">
                        <div class="border rounded-4 p-4 text-center bg-white shadow-sm">
                            <div class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill mb-3 fw-bold">
                                QRIS Standar Pembayaran Nasional
                            </div>
                            
                            <div class="d-flex justify-content-center mb-3">
                                <div style="background: #ffffff; padding: 12px; border: 2px solid #e2e8f0; border-radius: 16px; display: inline-block;">
                                    <!-- QR Code SVG Dinamis Interaktif -->
                                    <svg width="220" height="220" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect width="200" height="200" fill="white"/>
                                        <!-- Corner Box Top-Left -->
                                        <rect x="20" y="20" width="45" height="45" stroke="#111827" stroke-width="8" rx="6"/>
                                        <rect x="33" y="33" width="19" height="19" fill="#111827" rx="3"/>
                                        <!-- Corner Box Top-Right -->
                                        <rect x="135" y="20" width="45" height="45" stroke="#111827" stroke-width="8" rx="6"/>
                                        <rect x="148" y="33" width="19" height="19" fill="#111827" rx="3"/>
                                        <!-- Corner Box Bottom-Left -->
                                        <rect x="20" y="135" width="45" height="45" stroke="#111827" stroke-width="8" rx="6"/>
                                        <rect x="33" y="148" width="19" height="19" fill="#111827" rx="3"/>
                                        <!-- QR Data Patterns -->
                                        <rect x="75" y="22" width="12" height="12" fill="#111827"/>
                                        <rect x="95" y="22" width="12" height="24" fill="#111827"/>
                                        <rect x="115" y="34" width="10" height="12" fill="#111827"/>
                                        <rect x="75" y="44" width="12" height="20" fill="#111827"/>
                                        <rect x="22" y="75" width="20" height="10" fill="#111827"/>
                                        <rect x="52" y="75" width="12" height="25" fill="#111827"/>
                                        <rect x="75" y="75" width="15" height="15" fill="#4e54c8"/>
                                        <rect x="100" y="75" width="25" height="12" fill="#111827"/>
                                        <rect x="135" y="75" width="18" height="20" fill="#111827"/>
                                        <rect x="165" y="75" width="15" height="15" fill="#111827"/>
                                        <rect x="22" y="95" width="22" height="12" fill="#111827"/>
                                        <rect x="75" y="100" width="20" height="25" fill="#111827"/>
                                        <rect x="105" y="95" width="15" height="20" fill="#4e54c8"/>
                                        <rect x="130" y="105" width="25" height="15" fill="#111827"/>
                                        <rect x="165" y="100" width="15" height="20" fill="#111827"/>
                                        <rect x="75" y="135" width="25" height="12" fill="#111827"/>
                                        <rect x="110" y="135" width="15" height="22" fill="#111827"/>
                                        <rect x="135" y="130" width="15" height="15" fill="#111827"/>
                                        <rect x="160" y="135" width="20" height="12" fill="#111827"/>
                                        <rect x="75" y="157" width="15" height="22" fill="#111827"/>
                                        <rect x="100" y="165" width="20" height="15" fill="#111827"/>
                                        <rect x="130" y="155" width="25" height="22" fill="#111827"/>
                                        <rect x="165" y="157" width="15" height="22" fill="#111827"/>
                                    </svg>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-1">SPORT CENTER INDONESIA</h6>
                            <p class="text-muted small mb-3">NMID: ID1020268899120 · ARL: A01</p>
                            
                            <div class="d-flex flex-wrap justify-content-center gap-2 small text-muted">
                                <span class="badge bg-light text-dark border">BCA Mobile</span>
                                <span class="badge bg-light text-dark border">Livin' Mandiri</span>
                                <span class="badge bg-light text-dark border">BRImo</span>
                                <span class="badge bg-light text-dark border">GoPay</span>
                                <span class="badge bg-light text-dark border">OVO</span>
                                <span class="badge bg-light text-dark border">DANA</span>
                                <span class="badge bg-light text-dark border">ShopeePay</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tab E-Wallet Direct -->
                    <div class="tab-pane fade" id="tab-ewallet" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-ewallet">DANA / GoPay</span>
                                        <small class="text-muted">Instant</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Akun:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">0812 3456 7890</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('081234567890', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Admin</strong></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="bank-badge badge-ewallet">OVO / ShopeePay</span>
                                        <small class="text-muted">Instant</small>
                                    </div>
                                    <div class="small text-muted mb-1">Nomor Akun:</div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold fs-5 text-dark font-monospace">0812 3456 7890</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill" onclick="copyText('081234567890', this)">
                                            <i class="bi bi-clipboard"></i> Salin
                                        </button>
                                    </div>
                                    <div class="small text-muted">a.n <strong>Sport Center Admin</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panduan Pembayaran Accordion -->
                <div class="accordion mb-4" id="accordionPanduan">
                    <div class="accordion-item border-0 bg-light rounded-4 mb-2 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-light shadow-none fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#panduan1">
                                <i class="bi bi-info-circle text-primary me-2"></i>Cara Transfer via m-Banking (BCA / Mandiri / BRI)
                            </button>
                        </h2>
                        <div id="panduan1" class="accordion-collapse collapse" data-bs-parent="#accordionPanduan">
                            <div class="accordion-body small text-muted pt-0">
                                <ol class="mb-0 ps-3">
                                    <li>Buka aplikasi mobile banking Anda (BCA Mobile, Livin by Mandiri, atau BRImo).</li>
                                    <li>Pilih menu <strong>Transfer Antar Bank</strong> atau <strong>Sesama Bank</strong>.</li>
                                    <li>Masukkan nomor rekening yang tertera di atas.</li>
                                    <li>Masukkan nominal transfer persis: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>.</li>
                                    <li>Tuliskan Kode Booking <strong><?= esc($booking['kode_booking']) ?></strong> di catatan/berita transfer.</li>
                                    <li>Simpan bukti transfer berupa tangkapan layar (screenshot) atau struk pembayaran.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-light rounded-4 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-light shadow-none fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#panduan2">
                                <i class="bi bi-qr-code text-primary me-2"></i>Cara Bayar via Scan QRIS
                            </button>
                        </h2>
                        <div id="panduan2" class="accordion-collapse collapse" data-bs-parent="#accordionPanduan">
                            <div class="accordion-body small text-muted pt-0">
                                <ol class="mb-0 ps-3">
                                    <li>Buka aplikasi m-Banking atau E-Wallet pilihan Anda (GoPay, OVO, DANA, BCA, Livin).</li>
                                    <li>Pilih fitur <strong>Scan / Bayar via QRIS</strong>.</li>
                                    <li>Arahkan kamera ke kode QR di tab QRIS di atas.</li>
                                    <li>Masukkan nominal: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>.</li>
                                    <li>Selesaikan pembayaran dan simpan tangkapan layar bukti berhasil.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Form Upload Bukti Transfer -->
                <h6 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Konfirmasi & Unggah Bukti Transfer
                </h6>

                <form action="<?= base_url('book/bayar/' . $booking['id_booking'] . '/upload') ?>" method="post" enctype="multipart/form-data" id="formUploadBayar">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Metode yang Anda Gunakan <span class="text-danger">*</span></label>
                            <select name="metode_pembayaran" id="metodePembayaranInput" class="form-select" required>
                                <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                                <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                                <option value="QRIS">QRIS (GoPay/OVO/DANA/ShopeePay)</option>
                                <option value="E-Wallet Direct">E-Wallet Direct (DANA/OVO)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Pemilik Rekening / Pengirim <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pengirim" class="form-control" placeholder="Contoh: Budi Santoso" value="<?= esc($booking['nama_pemesan']) ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-semibold">Bank / E-Wallet Asal Pengirim</label>
                            <input type="text" name="bank_pengirim" class="form-control" placeholder="Contoh: BCA Mobile / DANA">
                        </div>
                    </div>

                    <!-- Upload Box -->
                    <label class="upload-zone d-block text-center p-4 mb-3" for="buktiInput">
                        <img id="previewBukti" src="" alt="Preview Bukti" class="d-none mb-3 mx-auto">
                        <div id="uploadPlaceholder">
                            <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-cloud-arrow-up-fill fs-2"></i>
                            </div>
                            <div class="fw-bold text-dark">Pilih atau Drag & Drop Foto Bukti Transfer</div>
                            <div class="text-muted small mt-1">Format JPG, JPEG, atau PNG (Maksimal 2 MB)</div>
                        </div>
                    </label>
                    <input type="file" id="buktiInput" name="bukti_bayar" accept="image/*" class="d-none" required onchange="previewFile(this)">

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-6 shadow-sm" id="btnSubmitBukti">
                        <i class="bi bi-check2-circle me-2"></i>Kirim Bukti Pembayaran Sekarang
                    </button>
                </form>

            <?php elseif ($booking['status'] === 'Menunggu Verifikasi'): ?>

                <div class="alert alert-info rounded-4 p-4 text-center mb-4">
                    <div class="fs-1 text-info mb-2"><i class="bi bi-hourglass-split"></i></div>
                    <h5 class="fw-bold text-info">Bukti Pembayaran Sedang Diverifikasi!</h5>
                    <p class="mb-0 small text-muted">Admin sedang memeriksa transaksi Anda. Biasanya verifikasi selesai dalam 5-15 menit. Anda juga akan menerima notifikasi email setelah status diperbarui.</p>
                </div>

                <?php if (! empty($booking['bukti_bayar'])): ?>
                    <div class="text-center mb-4 p-3 border rounded-4 bg-light">
                        <div class="small text-muted mb-2 fw-semibold">Bukti yang Diunggah:</div>
                        <img src="<?= base_url('uploads/bukti_bayar/' . $booking['bukti_bayar']) ?>"
                             class="img-fluid rounded-3 shadow-sm" style="max-height: 250px;" alt="Bukti Transfer">
                    </div>
                <?php endif; ?>

            <?php elseif ($booking['status'] === 'Dikonfirmasi'): ?>

                <div class="alert alert-success rounded-4 p-4 text-center mb-4 shadow-sm">
                    <div class="fs-1 text-success mb-2"><i class="bi bi-patch-check-fill"></i></div>
                    <h5 class="fw-bold text-success">Pembayaran Terverifikasi & Lapangan Dikonfirmasi!</h5>
                    <p class="mb-0 small text-muted">Selamat, slot lapangan Anda telah resmi dikonfirmasi. Tunjukkan kode booking <strong><?= esc($booking['kode_booking']) ?></strong> saat tiba di lokasi Sport Center.</p>
                </div>

            <?php elseif ($booking['status'] === 'Dibatalkan'): ?>

                <div class="alert alert-secondary rounded-4 p-4 text-center mb-4">
                    <div class="fs-1 text-muted mb-2"><i class="bi bi-x-circle-fill"></i></div>
                    <h5 class="fw-bold">Booking Ini Telah Dibatalkan</h5>
                    <p class="mb-0 small text-muted">Reservasi ini telah dibatalkan (melewati batas waktu atau pembatalan user). Anda dapat membuat reservasi jadwal baru.</p>
                </div>

            <?php endif; ?>

            <!-- Progress Pelacakan -->
            <div class="mt-4 pt-3 border-top">
                <div class="fw-bold mb-3 text-dark small text-uppercase"><i class="bi bi-bezier2 me-2 text-primary"></i>Tahapan Booking Anda</div>
                <?php
                    $steps = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'];
                    $cur   = array_search($booking['status'], $steps, true);
                    if ($cur === false) $cur = -1;
                ?>
                <div class="step-item <?= $cur >= 0 ? 'done' : '' ?>">
                    <div class="fw-semibold small">1. Reservasi Jadwal Berhasil Dibuat</div>
                    <div class="text-muted fs-8">Slot lapangan terkunci sementara selama 24 jam</div>
                </div>
                <div class="step-item <?= $cur > 0 ? 'done' : ($cur === 0 ? 'active' : '') ?>">
                    <div class="fw-semibold small">2. Transfer & Unggah Bukti Pembayaran</div>
                    <div class="text-muted fs-8"><?= $cur > 0 ? 'Bukti berhasil dikirim' : 'Menunggu Anda mengirim bukti transfer' ?></div>
                </div>
                <div class="step-item <?= $cur > 1 ? 'done' : ($cur === 1 ? 'active' : '') ?>">
                    <div class="fw-semibold small">3. Verifikasi oleh Admin</div>
                    <div class="text-muted fs-8"><?= $cur > 1 ? 'Verifikasi selesai' : ($cur === 1 ? 'Admin sedang mencocokkan mutasi bank' : 'Antrian verifikasi') ?></div>
                </div>
                <div class="step-item <?= $cur === 2 ? 'done' : '' ?>" style="margin-bottom:0;">
                    <div class="fw-semibold small">4. Konfirmasi Tiket Lapangan ✓</div>
                    <div class="text-muted fs-8"><?= $cur === 2 ? 'Tiket aktif! Siap digunakan main' : 'Tiket akan aktif setelah verifikasi sukses' ?></div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4 no-print">
                <a href="<?= base_url('book/status/' . $booking['kode_booking']) ?>" class="btn btn-outline-primary py-2 rounded-3">
                    <i class="bi bi-search me-2"></i>Pantau Status Booking Ini
                </a>
                <a href="<?= base_url('member') ?>" class="btn btn-outline-success py-2 rounded-3">
                    <i class="bi bi-award me-2"></i>Mau Main Rutin Tiap Minggu? Gabung Member Lapangan
                </a>
                <a href="<?= base_url('book') ?>" class="btn btn-light text-muted py-2 rounded-3">
                    <i class="bi bi-plus-circle me-2"></i>Booking Jadwal Lain
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewFile(input) {
    const file = input.files[0];
    if (!file) return;
    const preview = document.getElementById('previewBukti');
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
    document.getElementById('uploadPlaceholder').classList.add('d-none');
}

function copyText(text, btnElement) {
    navigator.clipboard.writeText(text).then(() => {
        const originalHtml = btnElement.innerHTML;
        btnElement.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
        btnElement.classList.add('btn-success');
        btnElement.classList.remove('btn-outline-secondary', 'btn-outline-primary');
        setTimeout(() => {
            btnElement.innerHTML = originalHtml;
            btnElement.classList.remove('btn-success');
            if (btnElement.getAttribute('onclick').includes('Salin')) {
                btnElement.classList.add('btn-outline-secondary');
            } else {
                btnElement.classList.add('btn-outline-primary');
            }
        }, 1500);
    });
}

// Countdown timer
const cdEl = document.getElementById('countdown');
if (cdEl && cdEl.dataset.deadline) {
    const deadline = new Date(cdEl.dataset.deadline.replace(' ', 'T')).getTime();
    const tick = () => {
        const diff = deadline - Date.now();
        if (diff <= 0) {
            cdEl.textContent = 'Batas Waktu Habis';
            cdEl.classList.add('text-danger');
            return;
        }
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        cdEl.textContent = `${h} Jam ${m} Menit ${s} Detik`;
        setTimeout(tick, 1000);
    };
    tick();
}

// Sinkronisasi tab dengan select input metode
document.getElementById('bank-tab')?.addEventListener('click', () => {
    document.getElementById('metodePembayaranInput').value = 'Transfer Bank BCA';
});
document.getElementById('qris-tab')?.addEventListener('click', () => {
    document.getElementById('metodePembayaranInput').value = 'QRIS';
});
document.getElementById('ewallet-tab')?.addEventListener('click', () => {
    document.getElementById('metodePembayaranInput').value = 'E-Wallet Direct';
});
</script>
</body>
</html>
