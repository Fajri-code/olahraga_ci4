<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Pembatalan — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .hero { background: linear-gradient(135deg,#1a1a2e,#16213e); }
        .policy-card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .icon-wrap { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
        .timeline-item { border-left: 3px solid #e9ecef; padding-left: 20px; position: relative; padding-bottom: 24px; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-item::before { content:''; width:14px; height:14px; border-radius:50%; position:absolute; left:-8px; top:4px; }
        .timeline-item.green::before  { background:#059669; }
        .timeline-item.yellow::before { background:#d97706; }
        .timeline-item.red::before    { background:#dc2626; }
        .timeline-item.blue::before   { background:#4e54c8; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg" style="background:rgba(26,26,46,.97);">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="<?= base_url('/') ?>">
            <i class="bi bi-dribbble me-2 text-warning"></i>Sport Center
        </a>
        <div class="d-flex gap-2">
            <a href="<?= base_url('book') ?>" class="btn btn-primary btn-sm">Booking Sekarang</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="hero text-white py-5">
    <div class="container py-3 text-center">
        <div style="width:64px;height:64px;background:rgba(255,255,255,.1);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:16px;">
            📋
        </div>
        <h2 class="fw-bold mb-2">Kebijakan Pembatalan & Refund</h2>
        <p class="opacity-75 mb-0">Pahami hak dan kewajiban Anda sebelum melakukan pembatalan booking</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">

            <!-- Ringkasan Cepat -->
            <div class="card policy-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Ringkasan Kebijakan</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center h-100" style="background:#f0fdf4;border:1.5px solid #6ee7b7;">
                                <div class="fs-2 mb-2">✅</div>
                                <div class="fw-bold text-success">Refund 100%</div>
                                <div class="small text-muted mt-1">Batalkan <strong>≥ 24 jam</strong> sebelum jadwal main</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center h-100" style="background:#fff7ed;border:1.5px solid #fcd34d;">
                                <div class="fs-2 mb-2">⚠️</div>
                                <div class="fw-bold text-warning">Tidak Ada Refund</div>
                                <div class="small text-muted mt-1">Batalkan <strong>< 24 jam</strong> sebelum jadwal main</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center h-100" style="background:#f8f9fa;border:1.5px solid #dee2e6;">
                                <div class="fs-2 mb-2">🚫</div>
                                <div class="fw-bold text-secondary">Tidak Ada Refund</div>
                                <div class="small text-muted mt-1">Batalkan sebelum melakukan pembayaran</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Kebijakan -->
            <div class="card policy-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-list-check text-primary me-2"></i>Detail Kebijakan Pembatalan</h5>

                    <div class="timeline-item green">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="icon-wrap" style="background:#f0fdf4;">✅</div>
                            <div>
                                <div class="fw-bold">Pembatalan H-1 (≥ 24 Jam Sebelum Jadwal)</div>
                                <div class="text-muted small mt-1">Jika Anda membatalkan booking minimal 24 jam sebelum waktu main, Anda berhak mendapatkan <strong>refund 100%</strong> dari total pembayaran.</div>
                                <div class="mt-2 p-2 rounded-2 small" style="background:#f0fdf4;">
                                    <i class="bi bi-example me-1"></i>
                                    <strong>Contoh:</strong> Booking Sabtu 10:00 → batalkan paling lambat Jumat 10:00 → dapat refund penuh.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item red">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="icon-wrap" style="background:#fff1f2;">❌</div>
                            <div>
                                <div class="fw-bold">Pembatalan < 24 Jam Sebelum Jadwal</div>
                                <div class="text-muted small mt-1">Jika Anda membatalkan kurang dari 24 jam sebelum waktu main, pembayaran <strong>tidak dapat dikembalikan</strong> (No Refund).</div>
                                <div class="mt-2 p-2 rounded-2 small" style="background:#fff1f2;">
                                    <strong>Contoh:</strong> Booking Sabtu 10:00 → batalkan Sabtu 09:00 → tidak ada refund.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item yellow">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="icon-wrap" style="background:#fff7ed;">🚫</div>
                            <div>
                                <div class="fw-bold">Pembatalan Sebelum Bayar</div>
                                <div class="text-muted small mt-1">Jika Anda membatalkan booking yang belum dibayar (status <strong>Menunggu Pembayaran</strong>), booking langsung dibatalkan tanpa refund karena memang belum ada pembayaran.</div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item blue" style="border-left-color:#4e54c8;">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="icon-wrap" style="background:#f0f1ff;">🔄</div>
                            <div>
                                <div class="fw-bold">Proses Refund</div>
                                <div class="text-muted small mt-1">Setelah pembatalan dengan refund disetujui, admin akan memproses pengembalian dana. Refund dilakukan melalui transfer bank ke rekening yang Anda daftarkan.</div>
                                <div class="mt-2 p-2 rounded-2 small" style="background:#f0f1ff;">
                                    <strong>Estimasi:</strong> Proses refund 1-3 hari kerja setelah pembatalan dikonfirmasi admin.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Cara Membatalkan -->
            <div class="card policy-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-question-circle text-primary me-2"></i>Cara Membatalkan Booking</h5>
                    <div class="row g-3">
                        <?php
                            $steps = [
                                ['num' => '1', 'icon' => 'bi-search', 'title' => 'Cek Status Booking', 'desc' => 'Buka halaman "Cek Status Booking" dan masukkan kode booking Anda.'],
                                ['num' => '2', 'icon' => 'bi-eye', 'title' => 'Lihat Info Refund', 'desc' => 'Sistem akan menampilkan apakah pembatalan Anda mendapat refund atau tidak.'],
                                ['num' => '3', 'icon' => 'bi-x-circle', 'title' => 'Klik Batalkan', 'desc' => 'Klik tombol "Batalkan Booking" dan konfirmasi pembatalan Anda.'],
                                ['num' => '4', 'icon' => 'bi-envelope', 'title' => 'Terima Notifikasi', 'desc' => 'Anda akan menerima email konfirmasi pembatalan beserta info refund.'],
                            ];
                        ?>
                        <?php foreach ($steps as $s): ?>
                            <div class="col-md-6">
                                <div class="d-flex gap-3 p-3 rounded-3" style="background:#f8f9ff;">
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#4e54c8,#8f94fb);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;flex-shrink:0;">
                                        <?= $s['num'] ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small"><?= $s['title'] ?></div>
                                        <div class="text-muted" style="font-size:.8rem;"><?= $s['desc'] ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- FAQ -->
            <div class="card policy-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-chat-dots text-primary me-2"></i>Pertanyaan Umum (FAQ)</h5>

                    <div class="accordion" id="faqAccordion">
                        <?php
                            $faqs = [
                                ['q' => 'Apakah saya bisa membatalkan booking yang sudah dikonfirmasi?',
                                 'a' => 'Ya, Anda tetap bisa membatalkan booking yang sudah dikonfirmasi. Namun refund policy tetap berlaku — jika pembatalan dilakukan ≥ 24 jam sebelum jadwal, Anda mendapat refund 100%. Jika kurang dari 24 jam, tidak ada refund.'],
                                ['q' => 'Berapa lama proses refund?',
                                 'a' => 'Proses refund membutuhkan 1-3 hari kerja setelah admin mengkonfirmasi pembatalan. Admin akan menghubungi Anda untuk informasi rekening tujuan transfer.'],
                                ['q' => 'Bagaimana jika bukti transfer saya ditolak admin?',
                                 'a' => 'Jika bukti transfer ditolak, Anda akan mendapat notifikasi email beserta alasan penolakan. Anda bisa upload ulang bukti transfer yang valid melalui halaman pembayaran.'],
                                ['q' => 'Apakah booking otomatis dibatalkan jika tidak bayar?',
                                 'a' => 'Ya, sistem akan otomatis membatalkan booking jika Anda tidak melakukan pembayaran dalam 24 jam setelah booking dibuat.'],
                                ['q' => 'Bisakah admin membatalkan booking saya?',
                                 'a' => 'Ya, admin berhak membatalkan booking dalam kondisi tertentu (misalnya lapangan tidak tersedia karena maintenance). Refund policy tetap berlaku sama seperti pembatalan oleh user.'],
                            ];
                        ?>
                        <?php foreach ($faqs as $i => $faq): ?>
                            <div class="accordion-item border-0 mb-2" style="background:#f8f9ff;border-radius:10px!important;overflow:hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold small" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"
                                            style="background:#f8f9ff;border-radius:10px;">
                                        <?= $faq['q'] ?>
                                    </button>
                                </h2>
                                <div id="faq<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body small text-muted pt-0">
                                        <?= $faq['a'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center">
                <a href="<?= base_url('book') ?>" class="btn btn-primary px-5 py-3 me-2">
                    <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
                </a>
                <a href="<?= base_url('book/cek-status') ?>" class="btn btn-outline-primary px-5 py-3">
                    <i class="bi bi-search me-2"></i>Cek Status Booking
                </a>
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
<footer class="py-4 mt-4" style="background:#0f0f1a;">
    <div class="container text-center" style="color:rgba(255,255,255,.3);font-size:.85rem;">
        © <?= date('Y') ?> Sport Center — Kebijakan dapat berubah sewaktu-waktu.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
