<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" action="<?= base_url('riwayat') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Cari Nama / Email</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Nama pemesan atau email..."
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Filter Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['Menunggu Pembayaran','Menunggu Verifikasi','Dikonfirmasi','Ditolak','Dibatalkan'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filterStatus ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Tanggal Booking</label>
                <input type="date" name="tanggal" class="form-control" value="<?= esc($filterTanggal ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
        </form>
        <?php if (! empty($search) || ! empty($filterStatus) || ! empty($filterTanggal)): ?>
            <div class="mt-2">
                <a href="<?= base_url('riwayat') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Reset Filter
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabel -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-list-ul me-2 text-primary"></i>Riwayat Booking
            <span class="badge bg-secondary ms-2"><?= count($bookings) ?></span>
        </span>
        <div class="d-flex gap-2">
            <a href="<?= base_url('riwayat/export-pdf') . '?' . http_build_query(['search' => $search ?? '', 'status' => $filterStatus ?? '', 'tanggal' => $filterTanggal ?? '']) ?>" target="_blank" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="<?= base_url('riwayat/export-excel') . '?' . http_build_query(['search' => $search ?? '', 'status' => $filterStatus ?? '', 'tanggal' => $filterTanggal ?? '']) ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Pemesan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Tidak ada data booking.
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $i => $b): ?>
                            <?php
                                $durasi = 0;
                                if (!empty($b['jam_mulai']) && !empty($b['jam_selesai'])) {
                                    $a = explode(':', $b['jam_mulai']);
                                    $c = explode(':', $b['jam_selesai']);
                                    $durasi = (($c[0]*60+$c[1]) - ($a[0]*60+$a[1])) / 60;
                                }
                                $total = $durasi * ($b['harga_per_jam'] ?? 0);
                            ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td><span class="badge bg-light text-dark border small"><?= esc($b['kode_booking'] ?? '-') ?></span></td>
                                <td>
                                    <div class="fw-semibold small"><?= esc($b['nama_pemesan']) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><?= esc($b['email']) ?></div>
                                </td>
                                <td class="small"><?= esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') ?></td>
                                <td class="small"><?= esc($b['tanggal']) ?></td>
                                <td class="small"><?= substr($b['jam_mulai'],0,5) ?> – <?= substr($b['jam_selesai'],0,5) ?></td>
                                <td class="small fw-semibold">
                                    <?= $total > 0 ? 'Rp '.number_format($total,0,',','.') : '-' ?>
                                </td>
                                <td>
                                    <?php
                                        $badge = match($b['status']) {
                                            'Menunggu Pembayaran' => 'warning text-dark',
                                            'Menunggu Verifikasi' => 'info text-dark',
                                            'Dikonfirmasi'        => 'success',
                                            'Ditolak'             => 'danger',
                                            default               => 'secondary',
                                        };
                                    ?>
                                    <span class="badge bg-<?= $badge ?>" style="font-size:.72rem;"><?= esc($b['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
