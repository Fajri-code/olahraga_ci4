<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h5 class="fw-bold mb-1"><i class="bi bi-award me-2 text-success"></i>Kelola Member Lapangan</h5>
        <p class="text-muted small mb-0">Kelola data pendaftaran langganan rutin member lapangan futsal, badminton, & mini soccer</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('member') ?>" target="_blank" class="btn btn-outline-success btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i>Halaman Pendaftaran Member
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 small">
        <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 small">
        <i class="bi bi-exclamation-circle me-1"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filter Status -->
<div class="card shadow-sm border-0 rounded-4 mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small fw-semibold me-2"><i class="bi bi-funnel me-1"></i>Filter Status:</span>
            <a href="<?= base_url('admin/member') ?>" class="btn btn-sm <?= empty($currentFilter) ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-pill px-3">
                Semua
            </a>
            <a href="<?= base_url('admin/member?status=Menunggu Verifikasi') ?>" class="btn btn-sm <?= $currentFilter === 'Menunggu Verifikasi' ? 'btn-info text-white' : 'btn-outline-info' ?> rounded-pill px-3">
                Menunggu Verifikasi
            </a>
            <a href="<?= base_url('admin/member?status=Aktif') ?>" class="btn btn-sm <?= $currentFilter === 'Aktif' ? 'btn-success' : 'btn-outline-success' ?> rounded-pill px-3">
                Aktif
            </a>
            <a href="<?= base_url('admin/member?status=Menunggu Pembayaran') ?>" class="btn btn-sm <?= $currentFilter === 'Menunggu Pembayaran' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' ?> rounded-pill px-3">
                Menunggu Pembayaran
            </a>
            <a href="<?= base_url('admin/member?status=Ditolak') ?>" class="btn btn-sm <?= $currentFilter === 'Ditolak' ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-3">
                Ditolak
            </a>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Kode Member</th>
                    <th>Member & Kontak</th>
                    <th>Lapangan</th>
                    <th>Paket & Jadwal Rutin</th>
                    <th>Total Biaya</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data pendaftaran member <?= !empty($currentFilter) ? 'dengan status "'.esc($currentFilter).'"' : '' ?>.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $idx => $m): ?>
                        <tr>
                            <td class="ps-3 text-muted"><?= $idx + 1 ?></td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace"><?= esc($m['kode_member']) ?></span>
                                <div class="text-muted" style="font-size: .75rem;"><?= date('d/m/Y', strtotime($m['created_at'])) ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($m['nama_lengkap']) ?></div>
                                <?php if (! empty($m['nama_tim']) && $m['nama_tim'] !== '-'): ?>
                                    <div class="badge bg-warning bg-opacity-25 text-dark border" style="font-size:.7rem;"><?= esc($m['nama_tim']) ?></div>
                                <?php endif; ?>
                                <div class="text-muted small"><i class="bi bi-whatsapp me-1 text-success"></i><?= esc($m['no_telp']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-primary"><?= esc($m['lapangan']) ?></div>
                                <div class="text-muted small"><?= esc($m['jenis_olahraga'] ?? '') ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= esc($m['paket_member']) ?></div>
                                <div class="badge bg-light text-secondary border">
                                    Setiap <?= esc($m['hari_rutin']) ?>, <?= substr($m['jam_mulai'],0,5) ?> - <?= substr($m['jam_selesai'],0,5) ?>
                                </div>
                                <div class="text-muted mt-1" style="font-size: .75rem;">
                                    <?= date('d M Y', strtotime($m['tanggal_mulai'])) ?> – <?= date('d M Y', strtotime($m['tanggal_berakhir'])) ?>
                                </div>
                            </td>
                            <td>
                                <strong class="text-success">Rp <?= number_format($m['total_biaya'], 0, ',', '.') ?></strong>
                                <?php if (! empty($m['metode_pembayaran'])): ?>
                                    <div class="text-muted" style="font-size:.75rem;"><?= esc($m['metode_pembayaran']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (! empty($m['bukti_bayar'])): ?>
                                    <a href="<?= base_url('uploads/bukti_bayar/' . $m['bukti_bayar']) ?>" target="_blank">
                                        <img src="<?= base_url('uploads/bukti_bayar/' . $m['bukti_bayar']) ?>"
                                             class="rounded border shadow-sm" style="width: 45px; height: 45px; object-fit: cover;" alt="Bukti">
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small italic">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $badge = match($m['status']) {
                                        'Aktif'               => 'bg-success',
                                        'Menunggu Verifikasi' => 'bg-info text-dark',
                                        'Ditolak'             => 'bg-danger',
                                        default               => 'bg-warning text-dark',
                                    };
                                ?>
                                <span class="badge <?= $badge ?> px-2 py-1 rounded-pill small"><?= esc($m['status']) ?></span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('member/status/' . $m['kode_member']) ?>" target="_blank" class="btn btn-outline-secondary" title="Lihat Kartu Member">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($m['status'] !== 'Aktif'): ?>
                                        <a href="<?= base_url('admin/member/confirm/' . $m['id_member']) ?>"
                                           class="btn btn-success" title="Konfirmasi / Aktifkan"
                                           onclick="return confirm('Aktifkan membership <?= esc($m['kode_member']) ?>?')">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($m['status'] !== 'Ditolak'): ?>
                                        <button type="button" class="btn btn-outline-danger" title="Tolak Pendaftaran"
                                                data-bs-toggle="modal" data-bs-target="#modalReject<?= $m['id_member'] ?>">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    <?php endif; ?>
                                    <a href="<?= base_url('admin/member/delete/' . $m['id_member']) ?>"
                                       class="btn btn-outline-secondary text-danger" title="Hapus Data"
                                       onclick="return confirm('Hapus data member <?= esc($m['kode_member']) ?> selamanya?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>

                                <!-- Modal Tolak -->
                                <div class="modal fade text-start" id="modalReject<?= $m['id_member'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="<?= base_url('admin/member/reject/' . $m['id_member']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h6 class="modal-title fw-bold">Tolak Pendaftaran Member</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted mb-2">Member: <strong><?= esc($m['nama_lengkap']) ?> (<?= esc($m['kode_member']) ?>)</strong></p>
                                                    <label class="form-label small fw-semibold">Alasan Penolakan</label>
                                                    <textarea name="alasan" class="form-control" rows="3" placeholder="Contoh: Bukti transfer tidak valid / nominal tidak sesuai" required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger btn-sm">Tolak Member</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
