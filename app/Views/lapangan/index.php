<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-geo-alt me-2"></i>Data Lapangan</span>
        <a href="<?= base_url('lapangan/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Lapangan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis Olahraga</th>
                        <th>Harga Reguler</th>
                        <th>Harga Member</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($lapangan)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data lapangan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($lapangan as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong class="text-dark"><?= esc($row['nama_lapangan']) ?></strong></td>
                                <td><?= esc($row['jenis_olahraga']) ?></td>
                                <td>Rp <?= number_format($row['harga_per_jam'], 0, ',', '.') ?> <small class="text-muted">/jam</small></td>
                                <td>
                                    <?php $hMember = $row['harga_member'] ?: round($row['harga_per_jam'] * 0.8); ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success fw-bold px-2 py-1">
                                        Rp <?= number_format($hMember, 0, ',', '.') ?> /jam
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $row['status'] === 'Tersedia' ? 'success' : 'secondary' ?>">
                                        <?= esc($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('lapangan/edit/' . $row['id_lapangan']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?= base_url('lapangan/hapus/' . $row['id_lapangan']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus data lapangan ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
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
