<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Membership — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .main-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            background: #ffffff;
            overflow: hidden;
        }
        .card-header-gradient {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            padding: 36px 28px 28px;
            text-align: center;
            color: #ffffff;
        }
        .kode-box {
            background: #f0fdf4;
            border: 2px dashed #059669;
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
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
        }
        .nav-pills .nav-link {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            margin-right: 8px;
            margin-bottom: 8px;
            font-size: .9rem;
        }
        .nav-pills .nav-link.active {
            background: #059669;
            color: #ffffff;
        }
        .upload-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            background: #f8fafc;
            cursor: pointer;
            transition: all .2s;
        }
        .upload-zone:hover {
            border-color: #059669;
            background: #f0fdf4;
        }
        #previewBukti {
            max-height: 220px;
            border-radius: 12px;
        }
    </style>
</head>
<body class="py-4 py-md-5">
<div class="container" style="max-width: 720px;">

    <!-- Flash message -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success rounded-4 shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="card main-card">
        <div class="card-header-gradient">
            <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle p-3 mb-2">
                <i class="bi bi-award-fill text-white fs-2"></i>
            </div>
            <h4 class="fw-bold mb-1">Aktivasi Membership Lapangan</h4>
            <p class="text-white text-opacity-75 small mb-0">Selesaikan pembayaran untuk mengaktifkan kartu member & jadwal rutin Anda</p>
        </div>

        <div class="card-body p-4 p-md-5">

            <!-- Kode Member Box -->
            <div class="kode-box text-center mb-4">
                <div class="text-muted small fw-semibold text-uppercase">Kode Membership Anda</div>
                <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                    <span class="fw-bold fs-3 text-success"><?= esc($member['kode_member']) ?></span>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" onclick="copyText('<?= esc($member['kode_member']) ?>', this)">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
                <div class="mt-2">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                        <i class="bi bi-hourglass-split me-1"></i><?= esc($member['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Detail Paket -->
            <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-receipt me-2 text-success"></i>Rincian Paket Membership</h6>
            <div class="table-responsive mb-4">
                <table class="table table-borderless table-sm mb-0">
                    <tbody class="border-top">
                        <tr><td class="text-muted py-2">Nama Member / Tim</td><td class="fw-semibold text-end py-2"><?= esc($member['nama_lengkap']) ?> <?= !empty($member['nama_tim']) && $member['nama_tim'] !== '-' ? '('.esc($member['nama_tim']).')' : '' ?></td></tr>
                        <tr><td class="text-muted py-2">Lapangan Langganan</td><td class="fw-semibold text-end py-2 text-success"><?= esc($member['lapangan']) ?></td></tr>
                        <tr><td class="text-muted py-2">Paket Dipilih</td><td class="fw-semibold text-end py-2"><?= esc($member['paket_member']) ?> (<?= $member['total_sesi'] ?> Pertemuan)</td></tr>
                        <tr><td class="text-muted py-2">Jadwal Rutin Mingguan</td><td class="fw-semibold text-end py-2">Setiap <?= esc($member['hari_rutin']) ?>, <?= substr($member['jam_mulai'],0,5) ?> – <?= substr($member['jam_selesai'],0,5) ?></td></tr>
                        <tr><td class="text-muted py-2">Masa Berlaku</td><td class="fw-semibold text-end py-2"><?= date('d M Y', strtotime($member['tanggal_mulai'])) ?> s/d <?= date('d M Y', strtotime($member['tanggal_berakhir'])) ?></td></tr>
                        <tr class="table-success border-top">
                            <td class="fw-bold py-3 fs-6">Total Biaya Membership</td>
                            <td class="fw-bold text-end py-3 text-success fs-5">
                                Rp <?= number_format($member['total_biaya'], 0, ',', '.') ?>
                                <button type="button" class="btn btn-sm btn-outline-success ms-1 py-0 px-2 rounded-pill" onclick="copyText('<?= (int)$member['total_biaya'] ?>', this)">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if (in_array($member['status'], ['Menunggu Pembayaran', 'Ditolak'], true)): ?>
                <hr class="my-4">

                <!-- Rekening Pembayaran -->
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-bank me-2 text-success"></i>Tujuan Transfer</h6>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="bank-card">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-info bg-opacity-25 text-info-emphasis">Bank BCA</span>
                                <small class="text-muted">Online</small>
                            </div>
                            <div class="fw-bold fs-5 font-monospace">1234 5678 90</div>
                            <div class="small text-muted mb-2">a.n <strong>Sport Center Official</strong></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill" onclick="copyText('1234567890', this)">
                                <i class="bi bi-clipboard me-1"></i>Salin Rekening BCA
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bank-card">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-warning bg-opacity-25 text-warning-emphasis">Bank Mandiri</span>
                                <small class="text-muted">Online</small>
                            </div>
                            <div class="fw-bold fs-5 font-monospace">137 00 987654 3</div>
                            <div class="small text-muted mb-2">a.n <strong>Sport Center Official</strong></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill" onclick="copyText('137009876543', this)">
                                <i class="bi bi-clipboard me-1"></i>Salin Rekening Mandiri
                            </button>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Form Upload Bukti -->
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-cloud-arrow-up me-2 text-success"></i>Unggah Bukti Pembayaran Membership</h6>

                <form action="<?= base_url('member/bayar/' . $member['id_member'] . '/upload') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran yang Digunakan</label>
                        <select name="metode_pembayaran" class="form-select">
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                        </select>
                    </div>

                    <label class="upload-zone d-block text-center p-4 mb-3" for="buktiInput">
                        <img id="previewBukti" src="" alt="Preview Bukti" class="d-none mb-3 mx-auto">
                        <div id="uploadPlaceholder">
                            <div class="bg-success bg-opacity-10 text-success d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-cloud-arrow-up-fill fs-2"></i>
                            </div>
                            <div class="fw-bold text-dark">Pilih Foto Bukti Transfer Membership</div>
                            <div class="text-muted small mt-1">Format JPG, JPEG, atau PNG (Maks 2MB)</div>
                        </div>
                    </label>
                    <input type="file" id="buktiInput" name="bukti_bayar" accept="image/*" class="d-none" required onchange="previewFile(this)">

                    <button type="submit" class="btn btn-success w-100 py-3 rounded-3 fw-bold fs-6 shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i>Kirim Bukti Pembayaran Member
                    </button>
                </form>

            <?php else: ?>
                <div class="alert alert-info rounded-4 text-center p-4">
                    <i class="bi bi-hourglass-split fs-2 d-block mb-2"></i>
                    <h5 class="fw-bold">Status: <?= esc($member['status']) ?></h5>
                    <p class="mb-0 small">Silakan pantau status aktivasi kartu member Anda melalui tautan di bawah.</p>
                </div>
            <?php endif; ?>

            <div class="d-grid gap-2 mt-4">
                <a href="<?= base_url('member/status/' . $member['kode_member']) ?>" class="btn btn-outline-success">
                    <i class="bi bi-person-badge me-2"></i>Lihat Kartu Member Digital
                </a>
                <a href="<?= base_url('/') ?>" class="btn btn-light text-muted">
                    <i class="bi bi-house me-1"></i>Kembali ke Beranda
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
        setTimeout(() => {
            btnElement.innerHTML = originalHtml;
        }, 1500);
    });
}
</script>
</body>
</html>
