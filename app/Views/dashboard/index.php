<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="background:linear-gradient(135deg,#4e54c8,#8f94fb);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="p-3 rounded-3" style="background:rgba(255,255,255,.15);">
                    <i class="bi bi-geo-alt-fill fs-3"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= esc($totalLapangan) ?></div>
                    <div class="opacity-75 small">Total Lapangan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="background:linear-gradient(135deg,#0f9b58,#00bf8f);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="p-3 rounded-3" style="background:rgba(255,255,255,.15);">
                    <i class="bi bi-calendar2-check-fill fs-3"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= esc($totalBooking) ?></div>
                    <div class="opacity-75 small">Total Booking</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="background:linear-gradient(135deg,#f7971e,#ffd200);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="p-3 rounded-3" style="background:rgba(255,255,255,.15);">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= esc($totalPending) ?></div>
                    <div class="opacity-75 small">Menunggu Proses</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="background:linear-gradient(135deg,#c94b4b,#4b134f);">
            <div class="card-body text-white d-flex align-items-center gap-3">
                <div class="p-3 rounded-3" style="background:rgba(255,255,255,.15);">
                    <i class="bi bi-cash-coin fs-3"></i>
                </div>
                <div>
                    <div class="fs-5 fw-bold">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
                    <div class="opacity-75 small">Total Pendapatan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Grafik Status -->
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-semibold border-0 pb-0">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Status Booking
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartStatus" style="max-height:240px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Booking Butuh Aksi -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center border-0 pb-0">
                <span class="fw-semibold"><i class="bi bi-bell me-2 text-warning"></i>Perlu Tindakan</span>
                <a href="<?= base_url('booking') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pemesan</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $needAction = array_filter($activeBookings, fn($b) => in_array($b['status'], ['Menunggu Pembayaran', 'Menunggu Verifikasi']));
                            ?>
                            <?php if (empty($needAction)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-check-circle text-success me-2"></i>Tidak ada yang perlu ditindaklanjuti
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($needAction as $b): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= esc($b['nama_pemesan']) ?></div>
                                            <div class="text-muted" style="font-size:.75rem;"><?= esc($b['email']) ?></div>
                                        </td>
                                        <td class="small"><?= esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') ?></td>
                                        <td class="small"><?= esc($b['tanggal']) ?></td>
                                        <td>
                                            <?php $badge = $b['status'] === 'Menunggu Verifikasi' ? 'info text-dark' : 'warning text-dark'; ?>
                                            <span class="badge bg-<?= $badge ?>" style="font-size:.7rem;"><?= esc($b['status']) ?></span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('booking') ?>" class="btn btn-sm btn-outline-primary py-0">Proses</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Terbaru -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center border-0 pb-0">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Booking Terbaru</span>
        <a href="<?= base_url('booking') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pemesan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activeBookings)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada booking.</td></tr>
                    <?php else: ?>
                        <?php foreach ($activeBookings as $b): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border small"><?= esc($b['kode_booking'] ?? '-') ?></span></td>
                                <td>
                                    <div class="fw-semibold small"><?= esc($b['nama_pemesan']) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><?= esc($b['email']) ?></div>
                                </td>
                                <td class="small"><?= esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') ?></td>
                                <td class="small"><?= esc($b['tanggal']) ?></td>
                                <td class="small"><?= substr($b['jam_mulai'],0,5) ?> – <?= substr($b['jam_selesai'],0,5) ?></td>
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
                                    <span class="badge bg-<?= $badge ?>" style="font-size:.75rem;"><?= esc($b['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Dikonfirmasi', 'Ditolak', 'Dibatalkan'],
        datasets: [{
            data: [
                <?= $bookingPerStatus['Menunggu Pembayaran'] ?>,
                <?= $bookingPerStatus['Menunggu Verifikasi'] ?>,
                <?= $bookingPerStatus['Dikonfirmasi'] ?>,
                <?= $bookingPerStatus['Ditolak'] ?>,
                <?= $bookingPerStatus['Dibatalkan'] ?>,
            ],
            backgroundColor: ['#fcd34d','#93c5fd','#6ee7b7','#fca5a5','#d1d5db'],
            borderWidth: 2,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
        cutout: '65%',
    }
});
</script>

<?= $this->endSection() ?>
