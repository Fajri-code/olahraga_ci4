<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Dashboard Sistem Booking Olahraga</h1>
            <p>Selamat datang, <?= esc(session()->get('adminName') ?? 'Admin') ?>.</p>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger">Logout</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Lapangan</h5>
                    <p class="card-text">Kelola daftar lapangan, tambah, edit, dan hapus data lapangan.</p>
                    <a href="<?= base_url('lapangan') ?>" class="btn btn-primary">Kelola Lapangan</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Booking</h5>
                    <p class="card-text">Lihat status booking, konfirmasi, atau batalkan reservasi.</p>
                    <a href="<?= base_url('booking') ?>" class="btn btn-success">Kelola Booking</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Booking Aktif</h5>
                    <p class="card-text">Total booking aktif yang sudah dikonfirmasi.</p>
                    <p class="display-6"><?= esc($totalConfirmed) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Booking Terbaru yang Dikonfirmasi</h5>
            <?php if (empty($activeBookings)): ?>
                <p class="text-muted">Belum ada booking aktif yang dikonfirmasi.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemesan</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeBookings as $booking): ?>
                                <tr>
                                    <td><?= esc($booking['id_booking']) ?></td>
                                    <td><?= esc($booking['nama_pemesan']) ?></td>
                                    <td><?= esc($booking['lapangan'] ?? '') ?></td>
                                    <td><?= esc($booking['tanggal']) ?></td>
                                    <td><?= esc($booking['jam_mulai']) ?> - <?= esc($booking['jam_selesai']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>