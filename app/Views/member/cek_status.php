<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Membership — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #0f172a; min-height: 100vh; color: #1e293b; font-family: system-ui, -apple-system, sans-serif; }
        .search-card { border: none; border-radius: 24px; background: #fff; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 580px;">

    <div class="text-center text-white mb-4">
        <a href="<?= base_url('/') ?>" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 mb-2">
            <i class="bi bi-dribbble text-warning fs-3"></i>
            <span class="fs-4 fw-bold">Sport Center</span>
        </a>
        <h4 class="fw-bold">Cek Status Membership Lapangan</h4>
        <p class="text-white text-opacity-75 small">Masukkan Kode Member, Nomor HP WhatsApp, atau Email yang terdaftar</p>
    </div>

    <div class="card search-card p-4 p-md-5 mb-4">
        <form action="<?= base_url('member/cek-status') ?>" method="get">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Kode Member / No. HP / Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="keyword" class="form-control border-start-0" placeholder="Contoh: MBR-2611-ABCD atau 08123456789" value="<?= esc($keyword ?? '') ?>" required autofocus>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                <i class="bi bi-search me-1"></i> Cari Data Membership
            </button>
        </form>

        <?php if ($searched): ?>
            <hr class="my-4">
            <?php if ($member): ?>
                <div class="p-3 rounded-4 bg-light border">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="badge bg-secondary font-monospace"><?= esc($member['kode_member']) ?></span>
                            <h6 class="fw-bold text-dark mt-1 mb-0"><?= esc($member['nama_lengkap']) ?></h6>
                            <small class="text-muted"><?= esc($member['lapangan']) ?></small>
                        </div>
                        <?php
                            $badge = match($member['status']) {
                                'Aktif'               => 'bg-success',
                                'Menunggu Verifikasi' => 'bg-info text-dark',
                                'Ditolak'             => 'bg-danger',
                                default               => 'bg-warning text-dark',
                            };
                        ?>
                        <span class="badge <?= $badge ?> px-2 py-1 rounded-pill"><?= esc($member['status']) ?></span>
                    </div>

                    <div class="small text-muted mb-3">
                        Jadwal: <strong><?= esc($member['hari_rutin']) ?> (<?= substr($member['jam_mulai'],0,5) ?> - <?= substr($member['jam_selesai'],0,5) ?>)</strong>
                    </div>

                    <a href="<?= base_url('member/status/' . $member['kode_member']) ?>" class="btn btn-sm btn-outline-success w-100 fw-semibold">
                        <i class="bi bi-person-badge me-1"></i> Buka Kartu Member Lengkap
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-warning rounded-3 small mb-0 text-center">
                    <i class="bi bi-exclamation-triangle me-1"></i>Data member tidak ditemukan untuk pencarian: <strong><?= esc($keyword) ?></strong>.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="text-center">
        <a href="<?= base_url('member') ?>" class="text-white text-opacity-75 small text-decoration-none me-3">
            <i class="bi bi-plus-circle me-1"></i>Daftar Member Baru
        </a>
        <a href="<?= base_url('/') ?>" class="text-white text-opacity-75 small text-decoration-none">
            <i class="bi bi-house me-1"></i>Kembali ke Beranda
        </a>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
