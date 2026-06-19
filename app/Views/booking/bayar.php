<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg,#1a1a2e,#16213e); min-height: 100vh; }
        .main-card { border: none; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .kode-box { background: #f0f1ff; border: 2px dashed #4e54c8; border-radius: 12px; }
        .rekening-box { background: #fff8e6; border: 1px solid #ffe2a8; border-radius: 14px; }
        .upload-zone { border: 2px dashed #c7c9f7; border-radius: 14px; background: #f7f7ff; cursor: pointer; transition: background .2s; }
        .upload-zone:hover { background: #eef0ff; }
        .step-item { border-left: 3px solid #e9ecef; padding-left: 16px; position: relative; margin-bottom: 16px; }
        .step-item::before { content:''; width:12px; height:12px; background:#e9ecef; border-radius:50%; position:absolute; left:-8px; top:4px; }
        .step-item.done::before  { background:#198754; }
        .step-item.active::before { background:#4e54c8; box-shadow:0 0 0 4px rgba(78,84,200,.25); }
        #previewBukti { max-height:200px; border-radius:10px; }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width:660px;">

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <div class="card main-card overflow-hidden">
        <!-- Header -->
        <div class="text-center py-4" style="background:linear-gradient(135deg,#4e54c8,#8f94fb);">
            <i class="bi bi-credit-card-2-front-fill text-white" style="font-size:2.8rem;"></i>
            <h4 class="text-white fw-bold mt-2 mb-0">Selesaikan Pembayaran</h4>
            <p class="text-white opacity-75 mb-0">Lapangan dikonfirmasi setelah pembayaran terverifikasi</p>
        </div>

        <div class="card-body p-4">

            <!-- Kode & Status -->
            <div class="kode-box text-center p-3 mb-4">
                <div class="text-muted small mb-1">Kode Booking</div>
                <div class="fw-bold fs-4 text-primary"><?= esc($booking['kode_booking']) ?></div>
                <?php
                    $badgeColor = match($booking['status']) {
                        'Menunggu Pembayaran' => 'warning text-dark',
                        'Menunggu Verifikasi' => 'info text-dark',
                        'Dikonfirmasi'        => 'success',
                        'Ditolak'             => 'danger',
                        default               => 'secondary',
                    };
                ?>
                <span class="badge bg-<?= $badgeColor ?> mt-2 px-3"><?= esc($booking['status']) ?></span>
            </div>

            <?php if ($booking['status'] === 'Ditolak' && ! empty($booking['alasan_tolak'])): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle me-2"></i><strong>Ditolak:</strong> <?= esc($booking['alasan_tolak']) ?>
                    <div class="small mt-1">Silakan upload ulang bukti yang valid di bawah.</div>
                </div>
            <?php endif; ?>

            <?php if ($booking['status'] === 'Dibatalkan'): ?>
                <div class="alert alert-secondary">
                    <i class="bi bi-clock-history me-2"></i>Booking dibatalkan karena melewati batas waktu pembayaran.
                </div>
            <?php endif; ?>

            <!-- Ringkasan -->
            <h6 class="fw-semibold mb-2"><i class="bi bi-receipt me-2"></i>Ringkasan Booking</h6>
            <table class="table table-sm mb-4">
                <tr><td class="text-muted">Nama Pemesan</td><td class="fw-semibold"><?= esc($booking['nama_pemesan']) ?></td></tr>
                <tr><td class="text-muted">Lapangan</td><td class="fw-semibold"><?= esc($booking['lapangan']) ?></td></tr>
                <tr><td class="text-muted">Tanggal</td><td class="fw-semibold"><?= esc($booking['tanggal']) ?></td></tr>
                <tr><td class="text-muted">Jam</td><td class="fw-semibold"><?= substr($booking['jam_mulai'],0,5) ?> – <?= substr($booking['jam_selesai'],0,5) ?></td></tr>
                <tr><td class="text-muted">Durasi</td><td class="fw-semibold"><?= (int)$durasi ?> Jam</td></tr>
                <tr><td class="text-muted">Harga/Jam</td><td class="fw-semibold">Rp <?= number_format($booking['harga_per_jam'],0,',','.') ?></td></tr>
                <tr class="table-primary">
                    <td class="fw-bold">Total Bayar</td>
                    <td class="fw-bold text-primary fs-5">Rp <?= number_format($total,0,',','.') ?></td>
                </tr>
            </table>

            <!-- Countdown -->
            <?php if ($booking['status'] === 'Menunggu Pembayaran' && ! empty($booking['deadline_bayar'])): ?>
                <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
                    <span><i class="bi bi-hourglass-split me-2"></i>Bayar sebelum:</span>
                    <strong id="countdown" data-deadline="<?= esc($booking['deadline_bayar']) ?>">--:--:--</strong>
                </div>
            <?php endif; ?>

            <!-- Form Pembayaran -->
            <?php if (in_array($booking['status'], ['Menunggu Pembayaran', 'Ditolak'], true)): ?>

                <!-- Rekening Bank -->
                <h6 class="fw-semibold mb-2"><i class="bi bi-bank me-2"></i>Transfer Bank</h6>
                <div class="rekening-box p-3 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Bank</span>
                        <span class="fw-semibold">BCA</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">No. Rekening</span>
                        <span class="fw-bold fs-5" id="noRek">1234567890</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Atas Nama</span>
                        <span class="fw-semibold">TravelFlow Sport Center</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="copyRek()">
                        <i class="bi bi-clipboard me-1"></i><span id="copyLabel">Salin No. Rekening</span>
                    </button>
                </div>

                <!-- QRIS -->
                <h6 class="fw-semibold mb-2"><i class="bi bi-qr-code me-2"></i>Atau Scan QRIS</h6>
                <div class="text-center border rounded-3 p-3 mb-4 bg-white">
                    <img src="<?= base_url('images/qris.png') ?>" alt="QRIS" class="img-fluid" style="max-width:200px;"
                         onerror="this.outerHTML='<div class=\'p-4 bg-light rounded text-muted small\'>Gambar QRIS tidak ditemukan.<br>Letakkan file di <code>public/images/qris.png</code></div>'">
                    <div class="text-muted small mt-2">Scan dengan e-wallet / m-banking apa saja</div>
                </div>

                <!-- Upload Bukti -->
                <h6 class="fw-semibold mb-2"><i class="bi bi-upload me-2"></i>Upload Bukti Transfer</h6>
                <form action="<?= base_url('book/bayar/' . $booking['id_booking'] . '/upload') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label class="upload-zone d-block text-center p-4 mb-2" for="buktiInput">
                        <img id="previewBukti" src="" alt="" class="d-none mb-2 mx-auto d-block">
                        <div id="uploadPlaceholder">
                            <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                            <div class="fw-semibold mt-1">Klik untuk pilih foto bukti transfer</div>
                            <div class="text-muted small">JPG/PNG, maks 2MB</div>
                        </div>
                    </label>
                    <input type="file" id="buktiInput" name="bukti_bayar" accept="image/*" class="d-none" onchange="previewFile(this)">
                    <button type="submit" class="btn btn-primary w-100 mt-1">
                        <i class="bi bi-check2-circle me-2"></i>Kirim Bukti Pembayaran
                    </button>
                </form>

            <?php elseif ($booking['status'] === 'Menunggu Verifikasi'): ?>
                <div class="alert alert-info">
                    <i class="bi bi-hourglass-top me-2"></i>Bukti pembayaran sedang diverifikasi admin. Mohon tunggu.
                </div>
                <?php if (! empty($booking['bukti_bayar'])): ?>
                    <div class="text-center mb-3">
                        <img src="<?= base_url('uploads/bukti_bayar/' . $booking['bukti_bayar']) ?>"
                             class="img-fluid rounded shadow-sm" style="max-height:200px;">
                    </div>
                <?php endif; ?>

            <?php elseif ($booking['status'] === 'Dikonfirmasi'): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><strong>Pembayaran terverifikasi!</strong> Lapangan Anda sudah dikonfirmasi.
                </div>
            <?php endif; ?>

            <!-- Progress -->
            <div class="mt-4 pt-2 border-top">
                <div class="fw-semibold mb-3"><i class="bi bi-list-check me-2"></i>Progress Booking</div>
                <?php
                    $steps = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi'];
                    $cur   = array_search($booking['status'], $steps, true);
                    if ($cur === false) $cur = -1;
                ?>
                <div class="step-item <?= $cur >= 0 ? 'done' : '' ?>">
                    <div class="fw-semibold small">Booking Dibuat</div>
                </div>
                <div class="step-item <?= $cur > 0 ? 'done' : ($cur === 0 ? 'active' : '') ?>">
                    <div class="fw-semibold small">Upload Bukti Pembayaran</div>
                </div>
                <div class="step-item <?= $cur > 1 ? 'done' : ($cur === 1 ? 'active' : '') ?>">
                    <div class="fw-semibold small">Verifikasi Admin</div>
                </div>
                <div class="step-item <?= $cur === 2 ? 'done' : '' ?>" style="margin-bottom:0;">
                    <div class="fw-semibold small">Booking Dikonfirmasi ✓</div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="<?= base_url('book/status/' . $booking['kode_booking']) ?>" class="btn btn-outline-primary">
                    <i class="bi bi-search me-2"></i>Cek Status Booking
                </a>
                <a href="<?= base_url('book') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-plus me-2"></i>Booking Lapangan Lain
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

function copyRek() {
    navigator.clipboard.writeText('1234567890').then(() => {
        const lbl = document.getElementById('copyLabel');
        lbl.textContent = 'Tersalin!';
        setTimeout(() => lbl.textContent = 'Salin No. Rekening', 1500);
    });
}

const cdEl = document.getElementById('countdown');
if (cdEl) {
    const deadline = new Date(cdEl.dataset.deadline.replace(' ', 'T')).getTime();
    const tick = () => {
        const diff = deadline - Date.now();
        if (diff <= 0) { cdEl.textContent = 'Waktu habis'; return; }
        const h = Math.floor(diff/3600000);
        const m = Math.floor((diff%3600000)/60000);
        const s = Math.floor((diff%60000)/1000);
        cdEl.textContent = `${h}j ${m}m ${s}d`;
        setTimeout(tick, 1000);
    };
    tick();
}
</script>
</body>
</html>
