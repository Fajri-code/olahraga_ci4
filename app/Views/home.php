<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportZone — Sewa Lapangan Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar { background: rgba(26,26,46,.95); backdrop-filter: blur(10px); }
        .navbar-brand { font-weight: 800; font-size: 1.4rem; color: #fff !important; }
        .navbar-brand span { color: #8f94fb; }
        .nav-link { color: #ccc !important; font-weight: 500; }
        .nav-link:hover { color: #fff !important; }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(78,84,200,.3) 0%, transparent 70%);
            top: -100px; right: -100px;
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(143,148,251,.2) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            border-radius: 50%;
        }
        .hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.1; }
        .hero-title span { background: linear-gradient(135deg,#8f94fb,#4e54c8); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .hero-badge { background: rgba(78,84,200,.2); border: 1px solid rgba(143,148,251,.3); color: #8f94fb; border-radius: 50px; padding: 6px 16px; font-size: .85rem; display: inline-block; margin-bottom: 1.5rem; }
        .btn-hero-primary { background: linear-gradient(135deg,#4e54c8,#8f94fb); border: none; padding: 14px 36px; border-radius: 50px; font-weight: 700; font-size: 1.05rem; color: #fff; transition: transform .2s, box-shadow .2s; }
        .btn-hero-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(78,84,200,.5); color: #fff; }
        .btn-hero-outline { background: transparent; border: 2px solid rgba(255,255,255,.3); padding: 14px 36px; border-radius: 50px; font-weight: 600; color: #fff; transition: all .2s; }
        .btn-hero-outline:hover { background: rgba(255,255,255,.1); color: #fff; }
        .hero-stats { border-top: 1px solid rgba(255,255,255,.1); }
        .hero-stat-num { font-size: 2rem; font-weight: 800; color: #8f94fb; }
        .hero-stat-label { font-size: .85rem; color: #999; }

        /* Sport Cards */
        .sport-card { border-radius: 20px; overflow: hidden; position: relative; cursor: pointer; transition: transform .3s; }
        .sport-card:hover { transform: translateY(-8px); }
        .sport-card-img { height: 200px; object-fit: cover; width: 100%; }
        .sport-card-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,.8), transparent); padding: 20px; }
        .sport-futsal { background: linear-gradient(135deg,#4e54c8,#8f94fb); height: 200px; display:flex; align-items:center; justify-content:center; }
        .sport-badminton { background: linear-gradient(135deg,#0f9b58,#00bf8f); height: 200px; display:flex; align-items:center; justify-content:center; }
        .sport-soccer { background: linear-gradient(135deg,#f7971e,#ffd200); height: 200px; display:flex; align-items:center; justify-content:center; }

        /* Features */
        .feature-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 1rem; }
        .feature-card { border: none; border-radius: 16px; padding: 2rem; transition: all .3s; background: #fff; box-shadow: 0 2px 20px rgba(0,0,0,.06); }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,.12); }

        /* How it works */
        .step-number { width: 48px; height: 48px; background: linear-gradient(135deg,#4e54c8,#8f94fb); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; flex-shrink: 0; }
        .step-line { width: 2px; background: #e9ecef; height: 40px; margin: 8px auto; }

        /* CTA */
        .cta-section { background: linear-gradient(135deg,#4e54c8,#8f94fb); }

        /* Footer */
        footer { background: #1a1a2e; }

        /* Section titles */
        .section-badge { background: #f0f1ff; color: #4e54c8; border-radius: 50px; padding: 6px 16px; font-size: .85rem; font-weight: 600; display: inline-block; margin-bottom: 1rem; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-dribbble me-2"></i>Sport<span>Zone</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link" href="#olahraga">Lapangan</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara">Cara Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="#fasilitas">Fasilitas</a></li>
                <li class="nav-item">
                    <a href="<?= base_url('book/cek-status') ?>" class="nav-link">
                        <i class="bi bi-ticket-perforated me-1"></i>Cek Booking
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('book') ?>" class="btn btn-hero-primary btn-sm px-4">
                        Booking Sekarang
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero-section d-flex align-items-center" style="padding-top:80px;">
    <div class="container py-5 position-relative" style="z-index:1;">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Booking Online 24/7
                </div>
                <h1 class="hero-title text-white mb-4">
                    Sewa Lapangan<br><span>Olahraga</span><br>Mudah & Cepat
                </h1>
                <p class="text-secondary fs-5 mb-4">
                    Booking lapangan Futsal, Badminton, dan Mini Soccer favorit kamu dalam hitungan menit. Tidak perlu antri, tidak perlu telepon.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="<?= base_url('book') ?>" class="btn btn-hero-primary">
                        <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                    </a>
                    <a href="<?= base_url('book/cek-status') ?>" class="btn btn-hero-outline">
                        <i class="bi bi-search me-2"></i>Cek Status Booking
                    </a>
                </div>
                <div class="hero-stats pt-4">
                    <div class="row g-4">
                        <div class="col-4">
                            <div class="hero-stat-num">11+</div>
                            <div class="hero-stat-label">Lapangan Tersedia</div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat-num">3</div>
                            <div class="hero-stat-label">Jenis Olahraga</div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat-num">24/7</div>
                            <div class="hero-stat-label">Booking Online</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center">
                <div style="position:relative;">
                    <!-- Floating cards -->
                    <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:20px;padding:24px 32px;backdrop-filter:blur(10px);">
                        <div class="text-center mb-3">
                            <i class="bi bi-dribbble text-white" style="font-size:5rem;opacity:.3;"></i>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div style="background:rgba(78,84,200,.4);border-radius:12px;padding:16px;text-align:center;">
                                    <i class="bi bi-people-fill text-white fs-4 mb-1 d-block"></i>
                                    <div class="text-white fw-bold">Futsal</div>
                                    <div class="text-white opacity-75 small">3 Lapangan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(15,155,88,.4);border-radius:12px;padding:16px;text-align:center;">
                                    <i class="bi bi-rocket-fill text-white fs-4 mb-1 d-block"></i>
                                    <div class="text-white fw-bold">Badminton</div>
                                    <div class="text-white opacity-75 small">5 Lapangan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(247,151,30,.4);border-radius:12px;padding:16px;text-align:center;">
                                    <i class="bi bi-trophy-fill text-white fs-4 mb-1 d-block"></i>
                                    <div class="text-white fw-bold">Mini Soccer</div>
                                    <div class="text-white opacity-75 small">3 Lapangan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,.1);border-radius:12px;padding:16px;text-align:center;">
                                    <i class="bi bi-clock-fill text-white fs-4 mb-1 d-block"></i>
                                    <div class="text-white fw-bold">07:00</div>
                                    <div class="text-white opacity-75 small">s/d 23:00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jenis Olahraga -->
<section class="py-5 bg-light" id="olahraga">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-trophy me-1"></i>Jenis Lapangan</div>
            <h2 class="fw-bold">Pilih Olahraga Favoritmu</h2>
            <p class="text-muted">Tersedia berbagai pilihan lapangan dengan fasilitas terbaik</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <a href="<?= base_url('book') ?>?jenis_olahraga=Futsal" class="text-decoration-none">
                    <div class="sport-card shadow">
                        <div class="sport-futsal">
                            <i class="bi bi-people-fill text-white" style="font-size:5rem;opacity:.8;"></i>
                        </div>
                        <div class="p-4 bg-white">
                            <h5 class="fw-bold mb-1">Futsal</h5>
                            <p class="text-muted small mb-2">3 lapangan tersedia · Kapasitas 10 pemain</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-primary fw-bold">Mulai Rp 120.000/jam</span>
                                <i class="bi bi-arrow-right-circle-fill text-primary fs-5"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('book') ?>?jenis_olahraga=Badminton" class="text-decoration-none">
                    <div class="sport-card shadow">
                        <div class="sport-badminton">
                            <i class="bi bi-rocket-fill text-white" style="font-size:5rem;opacity:.8;"></i>
                        </div>
                        <div class="p-4 bg-white">
                            <h5 class="fw-bold mb-1">Badminton</h5>
                            <p class="text-muted small mb-2">5 lapangan tersedia · Kapasitas 4 pemain</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-success fw-bold">Mulai Rp 50.000/jam</span>
                                <i class="bi bi-arrow-right-circle-fill text-success fs-5"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('book') ?>?jenis_olahraga=Mini Soccer" class="text-decoration-none">
                    <div class="sport-card shadow">
                        <div class="sport-soccer">
                            <i class="bi bi-trophy-fill text-white" style="font-size:5rem;opacity:.8;"></i>
                        </div>
                        <div class="p-4 bg-white">
                            <h5 class="fw-bold mb-1">Mini Soccer</h5>
                            <p class="text-muted small mb-2">3 lapangan tersedia · Kapasitas 14 pemain</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-warning fw-bold">Mulai Rp 250.000/jam</span>
                                <i class="bi bi-arrow-right-circle-fill text-warning fs-5"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cara Booking -->
<section class="py-5" id="cara">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-list-ol me-1"></i>Cara Booking</div>
            <h2 class="fw-bold">Booking dalam 4 Langkah</h2>
            <p class="text-muted">Proses mudah dan cepat, tidak perlu daftar akun</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-3 text-center">
                <div class="step-number mx-auto mb-3">1</div>
                <div class="feature-icon mx-auto" style="background:#f0f1ff;">
                    <i class="bi bi-calendar3 text-primary"></i>
                </div>
                <h6 class="fw-bold">Pilih Tanggal</h6>
                <p class="text-muted small">Pilih tanggal dan jenis olahraga yang kamu inginkan</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mx-auto mb-3">2</div>
                <div class="feature-icon mx-auto" style="background:#f0fff4;">
                    <i class="bi bi-geo-alt-fill text-success"></i>
                </div>
                <h6 class="fw-bold">Pilih Lapangan</h6>
                <p class="text-muted small">Pilih lapangan dan klik slot jam yang tersedia</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mx-auto mb-3">3</div>
                <div class="feature-icon mx-auto" style="background:#fff8f0;">
                    <i class="bi bi-credit-card text-warning"></i>
                </div>
                <h6 class="fw-bold">Bayar</h6>
                <p class="text-muted small">Transfer ke rekening kami atau scan QRIS, lalu upload bukti</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mx-auto mb-3">4</div>
                <div class="feature-icon mx-auto" style="background:#f0fff4;">
                    <i class="bi bi-check-circle-fill text-success"></i>
                </div>
                <h6 class="fw-bold">Mainkan!</h6>
                <p class="text-muted small">Setelah admin konfirmasi, lapangan siap kamu gunakan</p>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="<?= base_url('book') ?>" class="btn btn-hero-primary">
                <i class="bi bi-calendar-check me-2"></i>Mulai Booking Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Fasilitas -->
<section class="py-5 bg-light" id="fasilitas">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-star me-1"></i>Fasilitas</div>
            <h2 class="fw-bold">Kenapa Pilih SportZone?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f0f1ff;"><i class="bi bi-lightning-charge-fill text-primary fs-4"></i></div>
                    <h6 class="fw-bold">Booking Instan</h6>
                    <p class="text-muted small mb-0">Pesan lapangan kapan saja, sistem online 24 jam penuh tanpa perlu telepon</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f0fff4;"><i class="bi bi-shield-check-fill text-success fs-4"></i></div>
                    <h6 class="fw-bold">Pembayaran Aman</h6>
                    <p class="text-muted small mb-0">Transfer bank atau QRIS, bukti pembayaran diverifikasi langsung oleh admin</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fff8f0;"><i class="bi bi-calendar-check-fill text-warning fs-4"></i></div>
                    <h6 class="fw-bold">Jadwal Real-time</h6>
                    <p class="text-muted small mb-0">Lihat ketersediaan slot secara real-time, tidak ada double booking</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fff0f0;"><i class="bi bi-clock-fill text-danger fs-4"></i></div>
                    <h6 class="fw-bold">Buka 07.00–23.00</h6>
                    <p class="text-muted small mb-0">Jam operasional panjang, bisa main pagi, siang, sore, sampai malam</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f0f8ff;"><i class="bi bi-phone-fill text-info fs-4"></i></div>
                    <h6 class="fw-bold">Mobile Friendly</h6>
                    <p class="text-muted small mb-0">Tampilan responsif, nyaman diakses dari HP maupun laptop</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f5f0ff;"><i class="bi bi-ticket-perforated-fill text-purple fs-4" style="color:#7c3aed;"></i></div>
                    <h6 class="fw-bold">Kode Booking</h6>
                    <p class="text-muted small mb-0">Setiap booking dapat kode unik untuk tracking status pembayaran</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section py-5">
    <div class="container text-center py-3">
        <h2 class="fw-bold text-white mb-3">Siap Bermain Hari Ini?</h2>
        <p class="text-white opacity-75 mb-4 fs-5">Pilih lapangan, tentukan jadwal, dan mainkan favoritmu bersama teman-teman</p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="<?= base_url('book') ?>" class="btn btn-light fw-bold px-5 py-3 rounded-pill">
                <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
            </a>
            <a href="<?= base_url('book/cek-status') ?>" class="btn btn-outline-light fw-bold px-5 py-3 rounded-pill">
                <i class="bi bi-search me-2"></i>Cek Status Booking
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="fw-bold text-white fs-5 mb-1">
                    <i class="bi bi-dribbble me-2 text-primary"></i>SportZone
                </div>
                <div class="text-secondary small">Sistem Reservasi Lapangan Olahraga Online</div>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="text-secondary small">
                    <i class="bi bi-clock me-1"></i>Operasional: Senin – Minggu, 07.00 – 23.00
                </div>
                <div class="text-secondary small mt-1">
                    © <?= date('Y') ?> SportZone. All rights reserved.
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
