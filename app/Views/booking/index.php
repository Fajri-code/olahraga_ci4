<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-calendar-check me-2"></i>Kelola Booking</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Pemesan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada booking.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $i => $b): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($b['kode_booking'] ?? '-') ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($b['nama_pemesan']) ?></div>
                                    <div class="text-muted small"><?= esc($b['email']) ?></div>
                                </td>
                                <td><?= esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') ?></td>
                                <td><?= esc($b['tanggal']) ?></td>
                                <td><?= substr($b['jam_mulai'],0,5) ?> – <?= substr($b['jam_selesai'],0,5) ?></td>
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
                                    <span class="badge bg-<?= $badge ?>"><?= esc($b['status']) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if (! empty($b['bukti_bayar'])): ?>
                                            <button class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal" data-bs-target="#modalBukti"
                                                    data-src="<?= base_url('uploads/bukti_bayar/' . $b['bukti_bayar']) ?>"
                                                    data-nama="<?= esc($b['nama_pemesan']) ?>">
                                                <i class="bi bi-image"></i> Bukti
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($b['status'] === 'Menunggu Verifikasi'): ?>
                                            <a href="<?= base_url('booking/confirm/' . $b['id_booking']) ?>"
                                               class="btn btn-sm btn-success"
                                               onclick="return confirm('Konfirmasi pembayaran ini?')">
                                                <i class="bi bi-check-lg"></i> Konfirmasi
                                            </a>
                                            <button class="btn btn-sm btn-danger"
                                                    data-bs-toggle="modal" data-bs-target="#modalTolak"
                                                    data-id="<?= $b['id_booking'] ?>">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </button>
                                        <?php endif; ?>

                                        <?php if (! in_array($b['status'], ['Dibatalkan', 'Dibatalkan - Refund', 'Dibatalkan - No Refund', 'Dikonfirmasi'], true)): ?>
                                            <a href="<?= base_url('booking/cancel/' . $b['id_booking']) ?>"
                                               class="btn btn-sm btn-outline-secondary"
                                               onclick="return confirm('Batalkan booking ini?')">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($b['status'] === 'Dibatalkan - Refund' && ($b['refund_status'] ?? '') === 'Pending'): ?>
                                            <a href="<?= base_url('booking/refund-selesai/' . $b['id_booking']) ?>"
                                               class="btn btn-sm btn-primary"
                                               onclick="return confirm('Tandai refund sudah selesai?')">
                                                <i class="bi bi-check2-circle"></i> Refund Selesai
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Lihat Bukti -->
<div class="modal fade" id="modalBukti" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-image me-2"></i>Bukti Transfer — <span id="buktiNama"></span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="buktiImg" src="" alt="Bukti Transfer" class="img-fluid rounded" style="max-height:400px;">
            </div>
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-x-circle me-2"></i>Tolak Pembayaran</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTolak" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <label class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="alasan_tolak" class="form-control" rows="3"
                              placeholder="Contoh: Bukti transfer tidak jelas / nominal tidak sesuai" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('modalBukti').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('buktiImg').src  = btn.dataset.src;
    document.getElementById('buktiNama').textContent = btn.dataset.nama;
});

document.getElementById('modalTolak').addEventListener('show.bs.modal', function(e) {
    const id = e.relatedTarget.dataset.id;
    document.getElementById('formTolak').action = `<?= base_url('booking/reject/') ?>${id}`;
});
</script>

<?= $this->endSection() ?>
