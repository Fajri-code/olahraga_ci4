<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Member Lapangan — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --header-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        body {
            background: #f8fafc;
            color: #1e293b;
            font-family: system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }
        .hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #064e3b 50%, #022c22 100%);
            color: #fff;
            padding: 50px 0 40px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .benefit-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform .2s ease;
            height: 100%;
        }
        .benefit-card:hover {
            transform: translateY(-4px);
        }
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: #ecfdf5;
            color: #059669;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 14px;
        }
        .paket-card {
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            cursor: pointer;
            transition: all .2s;
            background: #fff;
            position: relative;
        }
        .paket-card:hover {
            border-color: #10b981;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.15);
        }
        .paket-card.selected {
            border-color: #059669;
            background: #f0fdf4;
        }
        .paket-card input[type=radio] {
            display: none;
        }
        .discount-badge {
            position: absolute;
            top: -12px;
            right: 16px;
            background: #ef4444;
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .form-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.07);
            padding: 32px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100" style="z-index: 10;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                <i class="bi bi-dribbble text-warning me-2"></i>Sport Center
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="<?= base_url('book/cek-status?tab=member') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="bi bi-search me-1"></i>Cek Status Member
                </a>
                <a href="<?= base_url('book') ?>" class="btn btn-light btn-sm rounded-pill px-3 text-dark fw-semibold">
                    Booking Reguler
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <div class="hero-banner pt-5">
        <div class="container pt-4 text-center">
            <div class="d-inline-flex align-items-center gap-2 bg-success bg-opacity-25 text-success-emphasis border border-success border-opacity-50 px-3 py-1 rounded-pill small fw-semibold mb-3">
                <i class="bi bi-award-fill text-warning"></i> PROGRAM MEMBERSHIP RESMI
            </div>
            <h1 class="fw-bold mb-2">Member Rutin Lapangan Olahraga</h1>
            <p class="text-white text-opacity-75 lead mx-auto mb-4" style="max-width: 650px;">
                Main rutin tiap minggu tanpa rebutan jadwal! Dapatkan potongan harga spesial hingga 25% dan prioritas booking slot lapangan favorit Anda.
            </p>
        </div>
    </div>

    <div class="container py-5">

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-circle-fill text-danger fs-5"></i>
                    <strong>Mohon Lengkapi Formulir:</strong>
                </div>
                <div class="small ms-4"><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success rounded-4 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <!-- Keuntungan Member -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="benefit-card text-center">
                    <div class="icon-circle mx-auto"><i class="bi bi-calendar2-check-fill"></i></div>
                    <h5 class="fw-bold">Jadwal Rutin Terkunci</h5>
                    <p class="text-muted small mb-0">Slot waktu Anda (misal tiap Rabu malam) di-lock khusus tim Anda selama masa aktif. Tak perlu booking ulang tiap minggu!</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card text-center">
                    <div class="icon-circle mx-auto"><i class="bi bi-tags-fill"></i></div>
                    <h5 class="fw-bold">Hemat Hingga 25%</h5>
                    <p class="text-muted small mb-0">Biaya sewa jauh lebih terjangkau daripada booking harian biasa. Dapatkan benefit gratis rompi & bola pinjaman.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card text-center">
                    <div class="icon-circle mx-auto"><i class="bi bi-person-badge-fill"></i></div>
                    <h5 class="fw-bold">Kartu Member Digital</h5>
                    <p class="text-muted small mb-0">Akses ID Card digital eksklusif untuk check-in instan, rekap sesi tersisa, dan prioritas layanan kasir.</p>
                </div>
            </div>
        </div>

        <!-- Form Pendaftaran Member -->
        <div class="form-card mx-auto" style="max-width: 860px;">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Formulir Pendaftaran Member</h3>
                <p class="text-muted small">Lengkapi data berikut untuk bergabung menjadi member lapangan resmi</p>
            </div>

            <form action="<?= base_url('member/daftar') ?>" method="post" id="formDaftarMember">
                <?= csrf_field() ?>

                <!-- Step 1: Pilih Lapangan -->
                <h5 class="fw-bold mb-3 text-dark">
                    <span class="badge bg-success rounded-circle me-2">1</span>Pilih Lapangan Olahraga
                </h5>

                <div class="row g-3 mb-4">
                    <?php foreach ($lapangans as $idx => $lap): ?>
                        <?php 
                            $hReguler = (int) $lap['harga_per_jam'];
                            $hMember  = !empty($lap['harga_member']) ? (int)$lap['harga_member'] : (int)round($hReguler * 0.8);
                        ?>
                        <div class="col-md-4">
                            <label class="paket-card d-block h-100 <?= $idx === 0 ? 'selected' : '' ?>" for="lap-<?= $lap['id_lapangan'] ?>">
                                <input type="radio" name="id_lapangan" id="lap-<?= $lap['id_lapangan'] ?>" value="<?= $lap['id_lapangan'] ?>"
                                       data-nama="<?= esc($lap['nama_lapangan']) ?>"
                                       data-harga="<?= $hMember ?>"
                                       data-harga-reguler="<?= $hReguler ?>"
                                       <?= $idx === 0 ? 'checked' : '' ?> onchange="pilihLapangan(this)">
                                <div class="fw-bold fs-6 text-dark"><?= esc($lap['nama_lapangan']) ?></div>
                                <div class="text-muted small mb-1"><i class="bi bi-trophy me-1"></i><?= esc($lap['jenis_olahraga']) ?></div>
                                <div class="small text-muted"><del>Reguler: Rp <?= number_format($hReguler, 0, ',', '.') ?></del></div>
                                <div class="text-success fw-bold">Member: Rp <?= number_format($hMember, 0, ',', '.') ?> <span class="text-muted fw-normal small">/ jam</span></div>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr class="my-4">

                <!-- Step 2: Pilih Paket Membership -->
                <h5 class="fw-bold mb-3 text-dark">
                    <span class="badge bg-success rounded-circle me-2">2</span>Pilih Paket Membership
                </h5>

                <div class="row g-3 mb-4">
                    <!-- Paket 1 Bulan -->
                    <div class="col-md-4">
                        <label class="paket-card d-block h-100 selected" for="paket1">
                            <span class="discount-badge">HEMAT 10%</span>
                            <input type="radio" name="paket_member" id="paket1" value="Paket 1 Bulan (4 Sesi)" checked data-sesi="4" data-diskon="0.10" onchange="pilihPaket(this)">
                            <div class="fw-bold fs-6 text-dark">Paket Bulanan</div>
                            <div class="text-muted small mb-2">4 Sesi Pertemuan (1 Bulan)</div>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li><i class="bi bi-check text-success me-1"></i>Main 1x seminggu</li>
                                <li><i class="bi bi-check text-success me-1"></i>Diskon tarif 10%</li>
                                <li><i class="bi bi-check text-success me-1"></i>Kartu Member Digital</li>
                            </ul>
                        </label>
                    </div>

                    <!-- Paket 3 Bulan -->
                    <div class="col-md-4">
                        <label class="paket-card d-block h-100" for="paket2">
                            <span class="discount-badge">HEMAT 20%</span>
                            <input type="radio" name="paket_member" id="paket2" value="Paket 3 Bulan (12 Sesi)" data-sesi="12" data-diskon="0.20" onchange="pilihPaket(this)">
                            <div class="fw-bold fs-6 text-dark">Paket Kuartal</div>
                            <div class="text-muted small mb-2">12 Sesi Pertemuan (3 Bulan)</div>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li><i class="bi bi-check text-success me-1"></i>Main rutin 3 bulan</li>
                                <li><i class="bi bi-check text-success me-1"></i>Diskon tarif 20%</li>
                                <li><i class="bi bi-check text-success me-1"></i>Free Rompi Tim</li>
                            </ul>
                        </label>
                    </div>

                    <!-- Paket 6 Bulan -->
                    <div class="col-md-4">
                        <label class="paket-card d-block h-100" for="paket3">
                            <span class="discount-badge">HEMAT 25%</span>
                            <input type="radio" name="paket_member" id="paket3" value="Paket 6 Bulan (24 Sesi)" data-sesi="24" data-diskon="0.25" onchange="pilihPaket(this)">
                            <div class="fw-bold fs-6 text-dark">Paket VIP Semester</div>
                            <div class="text-muted small mb-2">24 Sesi Pertemuan (6 Bulan)</div>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li><i class="bi bi-check text-success me-1"></i>Main rutin 6 bulan</li>
                                <li><i class="bi bi-check text-success me-1"></i>Diskon tarif 25%</li>
                                <li><i class="bi bi-check text-success me-1"></i>Free Rompi & Bola Pinjaman</li>
                            </ul>
                        </label>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Step 3: Pilih Jadwal Rutin -->
                <h5 class="fw-bold mb-3 text-dark">
                    <span class="badge bg-success rounded-circle me-2">3</span>Atur Jadwal Rutin
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pilih Hari Rutin Setiap Minggu <span class="text-danger">*</span></label>
                        <select name="hari_rutin" class="form-select" required>
                            <option value="Senin">Setiap Hari Senin</option>
                            <option value="Selasa">Setiap Hari Selasa</option>
                            <option value="Rabu">Setiap Hari Rabu</option>
                            <option value="Kamis">Setiap Hari Kamis</option>
                            <option value="Jumat">Setiap Hari Jumat</option>
                            <option value="Sabtu">Setiap Hari Sabtu</option>
                            <option value="Minggu">Setiap Hari Minggu</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Mulai Berlaku <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                        <select name="jam_mulai" id="jamMulaiSelect" class="form-select" required onchange="hitungKalkulasi()">
                            <?php for ($i=7; $i<=22; $i++): $t = sprintf('%02d:00', $i); ?>
                                <option value="<?= $t ?>" <?= $i === 19 ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                        <select name="jam_selesai" id="jamSelesaiSelect" class="form-select" required onchange="hitungKalkulasi()">
                            <?php for ($i=8; $i<=23; $i++): $t = sprintf('%02d:00', $i); ?>
                                <option value="<?= $t ?>" <?= $i === 21 ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Step 4: Data Pemesan / Tim -->
                <h5 class="fw-bold mb-3 text-dark">
                    <span class="badge bg-success rounded-circle me-2">4</span>Data Pemesan / Tim
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap Ketua / Pemesan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Anda" value="<?= old('nama_lengkap') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Tim / Klub Olahraga (Opsional)</label>
                        <input type="text" name="nama_tim" class="form-control" placeholder="Contoh: Garuda FC / PB Jaya" value="<?= old('nama_tim') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="tel" name="no_telp" class="form-control" placeholder="Contoh: 081234567890" value="<?= old('no_telp') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?= old('email') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan / Permintaan Khusus (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Tuliskan catatan bila ada..."><?= old('catatan') ?></textarea>
                    </div>
                </div>

                <!-- Estimasi Biaya Box -->
                <div class="p-4 rounded-4 mb-4" style="background: #f0fdf4; border: 1.5px solid #86efac;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold text-dark fs-6"><i class="bi bi-calculator me-2 text-success"></i>Estimasi Biaya Paket Member</div>
                        <span class="badge bg-success" id="badgeDiskon">Diskon 10%</span>
                    </div>
                    <div class="row g-2 small text-muted">
                        <div class="col-6">Lapangan: <strong class="text-dark" id="calcLapangan">-</strong></div>
                        <div class="col-6 text-end">Durasi per Sesi: <strong class="text-dark" id="calcDurasi">2 Jam</strong></div>
                        <div class="col-6">Total Pertemuan: <strong class="text-dark" id="calcSesi">4 Sesi</strong></div>
                        <div class="col-6 text-end">Harga Normal: <del class="text-muted" id="calcHargaNormal">Rp 0</del></div>
                    </div>
                    <hr class="my-2 border-success border-opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-5">Total Pembayaran Member:</span>
                        <span class="fw-bold text-success fs-3" id="calcTotalBayar">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 py-3 rounded-4 fw-bold shadow-sm">
                    <i class="bi bi-arrow-right-circle me-2"></i>Daftar & Lanjut ke Pembayaran Member
                </button>
            </form>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let hargaPerJam = 0;
    let namaLapangan = '';
    let totalSesi = 4;
    let diskonPersen = 0.10;

    function pilihLapangan(el) {
        document.querySelectorAll('input[name=id_lapangan]').forEach(i => {
            i.closest('.paket-card').classList.remove('selected');
        });
        el.closest('.paket-card').classList.add('selected');
        hargaPerJam = parseFloat(el.dataset.harga) || 0;
        namaLapangan = el.dataset.nama || '';
        hitungKalkulasi();
    }

    function pilihPaket(el) {
        document.querySelectorAll('input[name=paket_member]').forEach(i => {
            i.closest('.paket-card').classList.remove('selected');
        });
        el.closest('.paket-card').classList.add('selected');
        totalSesi = parseInt(el.dataset.sesi) || 4;
        diskonPersen = parseFloat(el.dataset.diskon) || 0.10;
        hitungKalkulasi();
    }

    function hitungKalkulasi() {
        const jm = document.getElementById('jamMulaiSelect').value;
        const js = document.getElementById('jamSelesaiSelect').value;
        const jamMulaiInt = parseInt(jm.split(':')[0]);
        const jamSelesaiInt = parseInt(js.split(':')[0]);
        let durasi = jamSelesaiInt - jamMulaiInt;
        if (durasi < 1) durasi = 1;

        const normal = hargaPerJam * durasi * totalSesi;
        const total = Math.round(normal * (1 - diskonPersen));

        document.getElementById('calcLapangan').textContent = namaLapangan;
        document.getElementById('calcDurasi').textContent = durasi + ' Jam / sesi';
        document.getElementById('calcSesi').textContent = totalSesi + ' Sesi';
        document.getElementById('calcHargaNormal').textContent = 'Rp ' + Number(normal).toLocaleString('id-ID');
        document.getElementById('calcTotalBayar').textContent = 'Rp ' + Number(total).toLocaleString('id-ID');
        document.getElementById('badgeDiskon').textContent = 'Diskon ' + (diskonPersen * 100) + '%';
    }

    // Inisialisasi awal
    const defaultLap = document.querySelector('input[name=id_lapangan]:checked');
    if (defaultLap) {
        hargaPerJam = parseFloat(defaultLap.dataset.harga) || 0;
        namaLapangan = defaultLap.dataset.nama || '';
    }
    const defaultPaket = document.querySelector('input[name=paket_member]:checked');
    if (defaultPaket) {
        totalSesi = parseInt(defaultPaket.dataset.sesi) || 4;
        diskonPersen = parseFloat(defaultPaket.dataset.diskon) || 0.10;
    }
    hitungKalkulasi();
</script>
</body>
</html>
