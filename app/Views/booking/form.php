<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; min-height: 100vh; }
        .hero { background: linear-gradient(135deg,#4e54c8,#8f94fb); border-radius: 16px; }
        .booking-card { background: #fff; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.08); }
        .lapangan-card { border: 2px solid #e9ecef; border-radius: 12px; cursor: pointer; transition: all .2s; }
        .lapangan-card:hover { border-color: #4e54c8; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(78,84,200,.15); }
        .lapangan-card.selected { border-color: #4e54c8; background: #f0f1ff; }
        .lapangan-card input[type=radio] { display: none; }
        .price-badge { background: linear-gradient(135deg,#4e54c8,#8f94fb); color:#fff; border-radius:8px; padding:3px 10px; font-size:.85rem; font-weight:600; }
        /* Slot */
        .slot-btn { border-radius: 8px; font-size: .82rem; font-weight: 600; padding: 8px 14px; border: 2px solid transparent; cursor: pointer; transition: all .15s; min-width: 110px; text-align: center; }
        .slot-available { background:#d1fae5; color:#065f46; border-color:#6ee7b7; }
        .slot-available:hover { background:#a7f3d0; }
        .slot-available.selected-slot { background:#4e54c8; color:#fff; border-color:#4e54c8; }
        .slot-pending   { background:#fef3c7; color:#92400e; border-color:#fcd34d; cursor:not-allowed; }
        .slot-verifying { background:#dbeafe; color:#1e40af; border-color:#93c5fd; cursor:not-allowed; }
        .slot-booked    { background:#fee2e2; color:#991b1b; border-color:#fca5a5; cursor:not-allowed; }
        .summary-box { background:#f8f9ff; border:1px solid #c7d2fe; border-radius:12px; }
        .slot-hint { font-size:.78rem; color:#6b7280; }
    </style>
</head>
<body>
<div class="container-fluid px-4 py-4">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Hero -->
    <div class="hero text-white p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-dribbble me-2"></i>Sport Center</h4>
            <p class="mb-0 opacity-75">Futsal · Badminton · Mini Soccer</p>
        </div>
        <a href="<?= base_url('book/cek-status') ?>" class="btn btn-light btn-sm">
            <i class="bi bi-ticket-perforated me-1"></i> Cek Status Booking
        </a>
    </div>

    <div class="booking-card p-4">
        <form action="<?= base_url('/book/konfirmasi') ?>" method="post" id="bookingForm">
            <?= csrf_field() ?>

            <!-- Input tersembunyi — diisi otomatis oleh JS -->
            <input type="hidden" name="jam_mulai"    id="jam_mulai"    value="<?= old('jam_mulai',    $jam_mulai ?? '') ?>">
            <input type="hidden" name="jam_selesai"  id="jam_selesai"  value="<?= old('jam_selesai',  $jam_selesai ?? '') ?>">
            <input type="hidden" name="_nama_pemesan" id="_nama_pemesan" value="">
            <input type="hidden" name="_email"        id="_email"        value="">

            <!-- Step 1: Data Pemesan -->
            <h6 class="fw-bold mb-3"><span class="badge bg-primary me-2">1</span>Data Pemesan</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pemesan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pemesan" id="namaPemesan"
                           class="form-control <?= $validation->hasError('nama_pemesan') ? 'is-invalid' : '' ?>"
                           value="<?= old('nama_pemesan', $namaPemesan ?? '') ?>" placeholder="Nama lengkap">
                    <div class="invalid-feedback"><?= $validation->getError('nama_pemesan') ?></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="emailPemesan"
                           class="form-control <?= $validation->hasError('email') ? 'is-invalid' : '' ?>"
                           value="<?= old('email', $emailPemesan ?? '') ?>" placeholder="contoh@email.com">
                    <div class="invalid-feedback"><?= $validation->getError('email') ?></div>
                </div>
            </div>

            <hr class="mb-4">

            <!-- Step 2: Pilih Jadwal -->
            <h6 class="fw-bold mb-3"><span class="badge bg-primary me-2">2</span>Pilih Tanggal & Jenis Olahraga</h6>
            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" id="tanggal"
                           class="form-control <?= $validation->hasError('tanggal') ? 'is-invalid' : '' ?>"
                           value="<?= old('tanggal', $tanggal ?? '') ?>" min="<?= date('Y-m-d') ?>">
                    <div class="invalid-feedback"><?= $validation->getError('tanggal') ?></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Olahraga</label>
                    <select name="jenis_olahraga" id="jenis_olahraga" class="form-select">
                        <option value="">Semua Jenis</option>
                        <?php foreach ($sports as $sport): ?>
                            <option value="<?= esc($sport) ?>" <?= old('jenis_olahraga', $jenisOlahraga ?? '') === $sport ? 'selected' : '' ?>>
                                <?= esc($sport) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search me-1"></i> Cek Lapangan
                    </button>
                </div>
            </div>

            <?php if ($validation->hasError('jam_mulai') || $validation->hasError('jam_selesai')): ?>
                <div class="alert alert-danger py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-2"></i>Pilih slot waktu terlebih dahulu.
                </div>
            <?php endif; ?>

            <!-- Jadwal Terpakai -->
            <?php if (! empty($jadwalTerpakai)): ?>
                <div class="alert alert-warning py-2 mb-3">
                    <div class="fw-semibold small mb-1"><i class="bi bi-clock-history me-1"></i>Sudah terpakai pada <?= esc($tanggal) ?>:</div>
                    <?php
                        $grouped = [];
                        foreach ($jadwalTerpakai as $j) { $grouped[$j['nama_lapangan']][] = $j; }
                    ?>
                    <?php foreach ($grouped as $namaLap => $slots): ?>
                        <div class="small"><strong><?= esc($namaLap) ?>:</strong>
                            <?php foreach ($slots as $s): ?>
                                <span class="badge bg-secondary ms-1"><?= substr($s['jam_mulai'],0,5) ?>–<?= substr($s['jam_selesai'],0,5) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Step 3: Pilih Lapangan -->
            <?php if (! empty($availableLapangan) || ! empty($tanggal)): ?>
            <hr class="mb-4">
            <h6 class="fw-bold mb-3"><span class="badge bg-primary me-2">3</span>Pilih Lapangan</h6>

            <?php if (empty($availableLapangan)): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>Tidak ada lapangan tersedia. Coba tanggal lain.
                </div>
            <?php else: ?>
                <?php if ($validation->hasError('id_lapangan')): ?>
                    <div class="alert alert-danger py-2 mb-3"><?= $validation->getError('id_lapangan') ?></div>
                <?php endif; ?>

                <div class="row g-3 mb-4" id="lapanganList">
                    <?php foreach ($availableLapangan as $lp): ?>
                        <div class="col-md-4">
                            <label class="lapangan-card p-3 d-block h-100 <?= old('id_lapangan') == $lp['id_lapangan'] ? 'selected' : '' ?>"
                                   for="lap-<?= $lp['id_lapangan'] ?>">
                                <input type="radio" name="id_lapangan" id="lap-<?= $lp['id_lapangan'] ?>"
                                       value="<?= $lp['id_lapangan'] ?>"
                                       data-harga="<?= $lp['harga_per_jam'] ?>"
                                       data-nama="<?= esc($lp['nama_lapangan']) ?>"
                                       <?= old('id_lapangan') == $lp['id_lapangan'] ? 'checked' : '' ?>>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="fw-bold"><?= esc($lp['nama_lapangan']) ?></div>
                                    <i class="bi bi-check-circle-fill text-primary check-icon"
                                       style="display:<?= old('id_lapangan') == $lp['id_lapangan'] ? 'block' : 'none' ?>"></i>
                                </div>
                                <div class="text-muted small mb-2"><i class="bi bi-trophy me-1"></i><?= esc($lp['jenis_olahraga']) ?></div>
                                <span class="price-badge">Rp <?= number_format($lp['harga_per_jam'], 0, ',', '.') ?>/jam</span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Step 4: Slot Waktu -->
                <div id="slotSection" style="display:none;">
                    <hr class="mb-4">
                    <h6 class="fw-bold mb-1"><span class="badge bg-primary me-2">4</span>Pilih Slot Waktu — <span id="slotNama" class="text-primary"></span></h6>
                    <p class="slot-hint mb-3">Klik slot hijau untuk memilih. Klik beberapa slot berurutan untuk booking lebih dari 1 jam.</p>

                    <div class="d-flex flex-wrap gap-2 mb-2" id="slotGrid">
                        <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Memuat slot...</span>
                    </div>

                    <!-- Legend -->
                    <div class="d-flex flex-wrap gap-3 mt-2 mb-4">
                        <span class="slot-hint"><span style="display:inline-block;width:12px;height:12px;background:#d1fae5;border:1.5px solid #6ee7b7;border-radius:3px;"></span> Tersedia</span>
                        <span class="slot-hint"><span style="display:inline-block;width:12px;height:12px;background:#4e54c8;border-radius:3px;"></span> Dipilih</span>
                        <span class="slot-hint"><span style="display:inline-block;width:12px;height:12px;background:#fef3c7;border:1.5px solid #fcd34d;border-radius:3px;"></span> Menunggu Bayar</span>
                        <span class="slot-hint"><span style="display:inline-block;width:12px;height:12px;background:#dbeafe;border:1.5px solid #93c5fd;border-radius:3px;"></span> Menunggu Verifikasi</span>
                        <span class="slot-hint"><span style="display:inline-block;width:12px;height:12px;background:#fee2e2;border:1.5px solid #fca5a5;border-radius:3px;"></span> Sudah Dibooking</span>
                    </div>

                    <!-- Ringkasan -->
                    <div class="summary-box p-3 mb-4" id="summaryBox" style="display:none;">
                        <div class="fw-bold mb-2"><i class="bi bi-receipt me-2"></i>Ringkasan Booking</div>
                        <div class="row g-1 small">
                            <div class="col-5 text-muted">Lapangan</div><div class="col-7 fw-semibold" id="sumLapangan">-</div>
                            <div class="col-5 text-muted">Tanggal</div><div class="col-7 fw-semibold" id="sumTanggal">-</div>
                            <div class="col-5 text-muted">Jam</div><div class="col-7 fw-semibold" id="sumJam">-</div>
                            <div class="col-5 text-muted">Durasi</div><div class="col-7 fw-semibold" id="sumDurasi">-</div>
                            <div class="col-12"><hr class="my-1"></div>
                            <div class="col-5 fw-bold">Total</div><div class="col-7 fw-bold text-primary fs-6" id="sumTotal">-</div>
                        </div>
                    </div>

                    <div id="btnWrap" style="display:none;">
                        <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#modalKonfirmasi">
                            <i class="bi bi-calendar-check me-2"></i>Lanjut ke Konfirmasi
                        </button>
                    </div>
                </div>

            <?php endif; ?>
            <?php endif; ?>

        </form>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:linear-gradient(135deg,#4e54c8,#8f94fb);">
                <h5 class="modal-title text-white"><i class="bi bi-calendar-check me-2"></i>Konfirmasi Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Pastikan data berikut sudah benar:</p>
                <table class="table table-sm">
                    <tr><td class="text-muted">Nama</td><td class="fw-semibold" id="mNama">-</td></tr>
                    <tr><td class="text-muted">Email</td><td class="fw-semibold" id="mEmail">-</td></tr>
                    <tr><td class="text-muted">Lapangan</td><td class="fw-semibold" id="mLapangan">-</td></tr>
                    <tr><td class="text-muted">Tanggal</td><td class="fw-semibold" id="mTanggal">-</td></tr>
                    <tr><td class="text-muted">Jam</td><td class="fw-semibold" id="mJam">-</td></tr>
                    <tr><td class="text-muted">Durasi</td><td class="fw-semibold" id="mDurasi">-</td></tr>
                    <tr class="table-primary"><td class="fw-bold">Total</td><td class="fw-bold text-primary" id="mTotal">-</td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ubah Data</button>
                <button type="button" class="btn btn-primary" id="btnFinalSubmit">
                    <i class="bi bi-check-lg me-1"></i>Ya, Booking Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let selectedId = null, selectedNama = null, selectedHarga = 0;
    let selectedSlots = []; // array of {jam, mulai, selesai}

    function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

    function updateSummary() {
        const tanggal = document.getElementById('tanggal').value;
        const box     = document.getElementById('summaryBox');
        const btn     = document.getElementById('btnWrap');

        if (!selectedId || selectedSlots.length === 0) {
            box.style.display = 'none';
            btn.style.display = 'none';
            document.getElementById('jam_mulai').value  = '';
            document.getElementById('jam_selesai').value = '';
            return;
        }

        // Urutkan slot
        selectedSlots.sort((a, b) => a.mulai.localeCompare(b.mulai));
        const mulai   = selectedSlots[0].mulai;
        const selesai = selectedSlots[selectedSlots.length - 1].selesai;
        const durasi  = selectedSlots.length;
        const total   = durasi * selectedHarga;

        document.getElementById('jam_mulai').value   = mulai;
        document.getElementById('jam_selesai').value = selesai;

        document.getElementById('sumLapangan').textContent = selectedNama;
        document.getElementById('sumTanggal').textContent  = tanggal;
        document.getElementById('sumJam').textContent      = mulai + ' – ' + selesai;
        document.getElementById('sumDurasi').textContent   = durasi + ' jam';
        document.getElementById('sumTotal').textContent    = formatRp(total);

        box.style.display = 'block';
        btn.style.display = 'flex';
    }

    // Klik kartu lapangan
    document.querySelectorAll('.lapangan-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.lapangan-card').forEach(c => {
                c.classList.remove('selected');
                c.querySelector('.check-icon').style.display = 'none';
            });
            this.classList.add('selected');
            this.querySelector('.check-icon').style.display = 'block';

            const radio = this.querySelector('input[type=radio]');
            radio.checked  = true;
            selectedId     = radio.value;
            selectedNama   = radio.dataset.nama;
            selectedHarga  = parseFloat(radio.dataset.harga);
            selectedSlots  = [];
            updateSummary();
            loadSlot();
        });
    });

    function loadSlot() {
        const tanggal = document.getElementById('tanggal').value;
        if (!tanggal || !selectedId) return;

        const section = document.getElementById('slotSection');
        const grid    = document.getElementById('slotGrid');

        document.getElementById('slotNama').textContent = selectedNama;
        section.style.display = 'block';
        grid.innerHTML = '<span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Memuat slot...</span>';

        fetch(`<?= base_url('/booking/slots') ?>?tanggal=${tanggal}&lapangan_id=${selectedId}`)
            .then(r => r.json())
            .then(data => {
                grid.innerHTML = '';
                selectedSlots  = [];
                updateSummary();

                data.slots.forEach(slot => {
                    const [mulai, selesai] = slot.jam.split(' - ');
                    const btn = document.createElement('button');
                    btn.type        = 'button';
                    btn.textContent = slot.jam;
                    btn.className   = 'slot-btn slot-' + slot.status;
                    btn.title       = slot.label;
                    btn.dataset.mulai   = mulai;
                    btn.dataset.selesai = selesai;

                    if (slot.status === 'available') {
                        btn.addEventListener('click', function () {
                            const idx = selectedSlots.findIndex(s => s.mulai === mulai);
                            if (idx > -1) {
                                // Deselect
                                selectedSlots.splice(idx, 1);
                                this.classList.remove('selected-slot');
                            } else {
                                // Cek harus berurutan
                                if (selectedSlots.length > 0) {
                                    selectedSlots.sort((a, b) => a.mulai.localeCompare(b.mulai));
                                    const lastSelesai  = selectedSlots[selectedSlots.length - 1].selesai;
                                    const firstMulai   = selectedSlots[0].mulai;
                                    if (mulai !== lastSelesai && selesai !== firstMulai) {
                                        // Reset semua, mulai dari slot baru
                                        selectedSlots = [];
                                        document.querySelectorAll('.slot-btn.selected-slot').forEach(b => b.classList.remove('selected-slot'));
                                    }
                                }
                                selectedSlots.push({ jam: slot.jam, mulai, selesai });
                                this.classList.add('selected-slot');
                            }
                            updateSummary();
                        });
                    }
                    grid.appendChild(btn);
                });
            })
            .catch(() => {
                grid.innerHTML = '<span class="text-danger small"><i class="bi bi-exclamation-circle me-1"></i>Gagal memuat slot.</span>';
            });
    }

    document.getElementById('tanggal').addEventListener('change', () => {
        selectedSlots = [];
        if (selectedId) loadSlot();
    });

    // Modal
    document.getElementById('modalKonfirmasi').addEventListener('show.bs.modal', function () {
        const radio   = document.querySelector('input[name=id_lapangan]:checked');
        const tanggal = document.getElementById('tanggal').value;
        if (!radio || selectedSlots.length === 0) return;
        selectedSlots.sort((a, b) => a.mulai.localeCompare(b.mulai));
        const mulai   = selectedSlots[0].mulai;
        const selesai = selectedSlots[selectedSlots.length - 1].selesai;
        const durasi  = selectedSlots.length;
        const total   = durasi * selectedHarga;
        document.getElementById('mNama').textContent     = document.querySelector('input[name=nama_pemesan]').value || '-';
        document.getElementById('mEmail').textContent    = document.querySelector('input[name=email]').value || '-';
        document.getElementById('mLapangan').textContent = selectedNama;
        document.getElementById('mTanggal').textContent  = tanggal;
        document.getElementById('mJam').textContent      = mulai + ' – ' + selesai;
        document.getElementById('mDurasi').textContent   = durasi + ' jam';
        document.getElementById('mTotal').textContent    = formatRp(total);
    });

    document.getElementById('btnFinalSubmit').addEventListener('click', function () {
        document.getElementById('bookingForm').action = '<?= base_url('/book') ?>';
        document.getElementById('bookingForm').submit();
    });
</script>
</body>
</html>
