<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-geo-alt me-2"></i><?= esc($title) ?></span>
            </div>
            <div class="card-body">
                <?php if (isset($validation)): ?>
                    <?php foreach (['nama_lapangan','jenis_olahraga','harga_per_jam','status'] as $field): ?>
                        <?php if ($validation->hasError($field)): ?>
                            <div class="alert alert-danger py-2"><?= $validation->getError($field) ?></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <form action="<?= esc($action) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lapangan</label>
                        <input type="text" class="form-control" name="nama_lapangan"
                               value="<?= old('nama_lapangan', $lapangan['nama_lapangan'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Olahraga</label>
                        <input type="text" class="form-control" name="jenis_olahraga"
                               value="<?= old('jenis_olahraga', $lapangan['jenis_olahraga'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga Reguler per Jam (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="harga_per_jam"
                               value="<?= old('harga_per_jam', $lapangan['harga_per_jam'] ?? '') ?>" placeholder="Contoh: 100000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga Khusus Member per Jam (Rp) <span class="badge bg-success">Lebih Murah</span></label>
                        <input type="number" class="form-control" name="harga_member"
                               value="<?= old('harga_member', $lapangan['harga_member'] ?? '') ?>" placeholder="Kosongkan untuk otomatis 80% dari harga reguler">
                        <div class="form-text small text-muted">Tarif spesial untuk pelanggan member. Otomatis terhitung diskon jika dikosongkan.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <?php $selectedStatus = old('status', $lapangan['status'] ?? 'Tersedia'); ?>
                        <select class="form-select" name="status">
                            <option value="Tersedia" <?= $selectedStatus === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                            <option value="Tidak Tersedia" <?= $selectedStatus === 'Tidak Tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('lapangan') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
