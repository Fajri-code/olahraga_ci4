<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Center — Booking Lapangan Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --accent: #4e54c8; --accent2: #8f94fb; }
        * { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar { background: rgba(26,26,46,.95); backdrop-filter: blur(10px); }
        .navbar-brand { font-weight: 800; color: #fff !important; font-size: 1.2rem; }
        .navbar .nav-link { color: rgba(255,255,255,.75) !important; font-weight: 500; }
        .navbar .nav-link:hover { color: #fff !important; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(78,84,200,.3) 0%, transparent 70%);
            top: -100px; right: -100px;
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(143,148,251,.2) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            border-radius: 50%;
        }
        .hero-badge { background: rgba(78,84,200,.3); border: 1px solid rgba(78,84,200,.5); color: #a5b4fc; border-radius: 20px; padding: 6px 16px; font-size: .85rem; display: inline-block; margin-bottom: 20px; }
        .hero h1 { font-size: clamp(2.2rem, 5vw, 3.8rem); font-weight: 800; color: #fff; line-height: 1.15; }
        .hero h1 span { background: linear-gradient(135deg, var(--accent2), #c4b5fd); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { color: rgba(255,255,255,.7); font-size: 1.1rem; }
        .btn-hero { background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #fff; border: none; padding: 14px 32px; border-radius: 50px; font-weight: 700; font-size: 1rem; transition: all .3s; box-shadow: 0 8px 25px rgba(78,84,200,.4); }
        .btn-hero:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(78,84,200,.6); color: #fff; }
        .btn-hero-outline { border: 2px solid rgba(255,255,255,.3); color: #fff; padding: 13px 28px; border-radius: 50px; font-weight: 600; background: transparent; transition: all .3s; }
        .btn-hero-outline:hover { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.6); }

        /* Stats */
        .stat-item { text-align: center; }
        .stat-item .num { font-size: 2.5rem; font-weight: 800; color: #fff; }
        .stat-item .lbl { color: rgba(255,255,255,.5); font-size: .85rem; }

        /* Sports Section */
        .section-title { font-size: 2rem; font-weight: 800; color: #1a1a2e; }
        .section-sub { color: #6b7280; font-size: 1.05rem; }
        .sport-card { border: none; border-radius: 20px; overflow: hidden; transition: all .3s; cursor: pointer; }
        .sport-card:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(0,0,0,.15) !important; }
        .sport-icon-wrap { width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .price-from { font-size: .8rem; color: #9ca3af; }

        /* Cara Booking */
        .step-num { width: 48px; height: 48px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 1.1rem; flex-shrink: 0; }
        .step-line { width: 2px; background: linear-gradient(to bottom, var(--accent), var(--accent2)); flex: 1; min-height: 40px; margin-left: 23px; }

        /* CTA */
        .cta-section { background: linear-gradient(135deg, #1a1a2e, #16213e); }

        /* Footer */
        footer { background: #0f0f1a; color: rgba(255,255,255,.5); }
        footer .footer-brand { font-weight: 800; color: #fff; font-size: 1.2rem; }

        /* Floating card hero */
        .hero-card { background: rgba(255,255,255,.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.12); border-radius: 16px; padding: 20px; color: #fff; }
        .hero-card .sport-pill { background: rgba(255,255,255,.12); border-radius: 20px; padding: 6px 14px; font-size: .82rem; display: inline-block; margin: 3px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <i class="bi bi-dribbble me-2 text-warning"></i>Sport Center
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#olahraga">Lapangan</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara-booking">Cara Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="#fasilitas">Fasilitas</a></li>
                <li class="nav-item">
                    <a href="<?= base_url('member') ?>" class="nav-link text-warning fw-semibold">
                        <i class="bi bi-award me-1"></i>Member Lapangan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('book/cek-status') ?>" class="nav-link">
                        <i class="bi bi-ticket-perforated me-1"></i>Cek Status
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('book') ?>" class="btn btn-hero btn-sm px-4">
                        Booking Sekarang
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge"><i class="bi bi-star-fill me-2"></i>Sistem Booking Online #1</div>
                <h1>Booking Lapangan <span>Olahraga</span> Mudah & Cepat</h1>
                <p class="mt-3 mb-4">Pesan lapangan Futsal, Badminton, dan Mini Soccer kapan saja. Tanpa antri, langsung konfirmasi.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('book') ?>" class="btn btn-hero">
                        <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
                    </a>
                    <a href="<?= base_url('member') ?>" class="btn btn-outline-warning">
                        <i class="bi bi-award me-2"></i>Gabung Member
                    </a>
                    <a href="<?= base_url('book/cek-status') ?>" class="btn btn-hero-outline">
                        <i class="bi bi-search me-2"></i>Cek Status
                    </a>
                </div>

                <!-- Stats -->
                <div class="row g-4 mt-4 pt-2 border-top border-secondary">
                    <div class="col-4 stat-item">
                        <div class="num"><?= $totalLapangan ?>+</div>
                        <div class="lbl">Lapangan Tersedia</div>
                    </div>
                    <div class="col-4 stat-item">
                        <div class="num"><?= $totalBooking ?>+</div>
                        <div class="lbl">Booking Selesai</div>
                    </div>
                    <div class="col-4 stat-item">
                        <div class="num">3</div>
                        <div class="lbl">Jenis Olahraga</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-card mb-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:12px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-calendar-check text-white fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Booking Real-time</div>
                            <div style="color:rgba(255,255,255,.55);font-size:.82rem;">Cek ketersediaan slot langsung</div>
                        </div>
                    </div>
                    <div>
                        <?php foreach ($sports as $s): ?>
                            <span class="sport-pill"><i class="bi bi-trophy me-1"></i><?= esc($s['jenis_olahraga']) ?> — <?= $s['jumlah'] ?> lapangan</span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="fw-bold mb-2"><i class="bi bi-shield-check me-2 text-success"></i>Pembayaran Aman & Terverifikasi</div>
                    <div style="color:rgba(255,255,255,.6);font-size:.85rem;">Transfer bank / QRIS → Upload bukti → Admin verifikasi → Konfirmasi otomatis</div>
                    <div class="mt-2 d-flex gap-2">
                        <span class="sport-pill"><i class="bi bi-bank me-1"></i>BCA</span>
                        <span class="sport-pill"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jenis Olahraga -->
<section id="olahraga" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <div class="text-primary fw-semibold small mb-2"><i class="bi bi-trophy me-1"></i>JENIS LAPANGAN</div>
            <h2 class="section-title">Pilih Jenis Olahraga</h2>
            <p class="section-sub">Tersedia berbagai jenis lapangan dengan kualitas terbaik</p>
        </div>

        <?php
            $icons  = ['Futsal' => 'bi-dribbble', 'Badminton' => 'bi-activity', 'Mini Soccer' => 'bi-geo-alt', 'Basket' => 'bi-circle', 'Voli' => 'bi-arrow-up-circle', 'Tenis' => 'bi-bullseye'];
            $colors = ['Futsal' => '#4e54c8', 'Badminton' => '#0f9b58', 'Mini Soccer' => '#f7971e', 'Basket' => '#c94b4b', 'Voli' => '#0891b2', 'Tenis' => '#7c3aed'];
            $bgs    = ['Futsal' => '#f0f1ff', 'Badminton' => '#f0fdf4', 'Mini Soccer' => '#fff7ed', 'Basket' => '#fff1f2', 'Voli' => '#f0f9ff', 'Tenis' => '#f5f3ff'];
        ?>

        <div class="row g-4 justify-content-center">
            <?php foreach ($sports as $s):
                $jenis  = $s['jenis_olahraga'];
                $icon   = $icons[$jenis]  ?? 'bi-trophy';
                $color  = $colors[$jenis] ?? '#4e54c8';
                $bg     = $bgs[$jenis]    ?? '#f0f1ff';
            ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="sport-card card shadow-sm h-100 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="sport-icon-wrap" style="background:<?= $bg ?>;">
                                <i class="bi <?= $icon ?>" style="color:<?= $color ?>;"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-5"><?= esc($jenis) ?></div>
                                <div class="text-muted small"><?= $s['jumlah'] ?> lapangan tersedia</div>
                            </div>
                        </div>
                        <div class="price-from">Mulai dari</div>
                        <div class="fw-bold fs-5" style="color:<?= $color ?>;">Rp <?= number_format($s['harga_min'],0,',','.') ?>/jam</div>
                        <div class="small text-success fw-semibold mt-1">
                            <i class="bi bi-award-fill me-1"></i>Member: Rp <?= number_format(round($s['harga_min'] * 0.8),0,',','.') ?>/jam (Lebih Murah!)
                        </div>
                        <a href="<?= base_url('book?jenis_olahraga='.urlencode($jenis)) ?>" class="btn btn-sm mt-3 w-100 fw-semibold"
                           style="background:<?= $bg ?>;color:<?= $color ?>;border:1.5px solid <?= $color ?>30;">
                            Lihat Jadwal & Booking
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cara Booking -->
<section id="cara-booking" class="py-5" style="background:#f8f9ff;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <div class="text-primary fw-semibold small mb-2"><i class="bi bi-info-circle me-1"></i>PANDUAN</div>
            <h2 class="section-title">Cara Booking</h2>
            <p class="section-sub">Hanya 4 langkah mudah untuk booking lapangan</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <?php
                    $steps = [
                        ['icon' => 'bi-person-fill', 'title' => 'Isi Data & Pilih Jadwal', 'desc' => 'Masukkan nama, email, pilih tanggal dan jenis olahraga yang diinginkan.', 'color' => '#4e54c8'],
                        ['icon' => 'bi-grid-3x3-gap-fill', 'title' => 'Pilih Lapangan & Slot', 'desc' => 'Pilih lapangan yang tersedia lalu klik slot waktu yang diinginkan.', 'color' => '#0f9b58'],
                        ['icon' => 'bi-credit-card-fill', 'title' => 'Lakukan Pembayaran', 'desc' => 'Transfer ke rekening BCA atau scan QRIS, lalu upload bukti transfer.', 'color' => '#f7971e'],
                        ['icon' => 'bi-check-circle-fill', 'title' => 'Booking Dikonfirmasi', 'desc' => 'Admin verifikasi pembayaran dan booking Anda dikonfirmasi. Selesai!', 'color' => '#059669'],
                    ];
                ?>
                <?php foreach ($steps as $i => $step): ?>
                    <div class="d-flex gap-4 mb-4">
                        <div class="d-flex flex-column align-items-center">
                            <div class="step-num" style="background:linear-gradient(135deg,<?= $step['color'] ?>,<?= $step['color'] ?>99);">
                                <?= $i + 1 ?>
                            </div>
                            <?php if ($i < count($steps) - 1): ?>
                                <div class="step-line" style="background:<?= $step['color'] ?>33;"></div>
                            <?php endif; ?>
                        </div>
                        <div class="pb-3">
                            <div class="fw-bold fs-6 mb-1">
                                <i class="bi <?= $step['icon'] ?> me-2" style="color:<?= $step['color'] ?>;"></i>
                                <?= $step['title'] ?>
                            </div>
                            <div class="text-muted small"><?= $step['desc'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-2">
                    <a href="<?= base_url('book') ?>" class="btn btn-hero px-5">
                        <i class="bi bi-calendar-plus me-2"></i>Mulai Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas -->
<section id="fasilitas" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <div class="text-primary fw-semibold small mb-2"><i class="bi bi-stars me-1"></i>FASILITAS</div>
            <h2 class="section-title">Kenapa Pilih Kami?</h2>
            <p class="section-sub">Fasilitas lengkap untuk kenyamanan olahraga Anda</p>
        </div>
        <div class="row g-4">
            <?php
                $fasilitas = [
                    ['icon' => 'bi-lightning-charge-fill', 'color' => '#4e54c8', 'bg' => '#f0f1ff', 'title' => 'Booking Real-time', 'desc' => 'Cek ketersediaan slot dan booking langsung tanpa perlu telepon.'],
                    ['icon' => 'bi-shield-check-fill',     'color' => '#0f9b58', 'bg' => '#f0fdf4', 'title' => 'Pembayaran Aman',    'desc' => 'Mendukung transfer bank dan QRIS dengan verifikasi admin.'],
                    ['icon' => 'bi-clock-fill',             'color' => '#f7971e', 'bg' => '#fff7ed', 'title' => 'Buka 07.00–23.00',  'desc' => 'Tersedia setiap hari dari pagi hingga malam hari.'],
                    ['icon' => 'bi-phone-fill',             'color' => '#0891b2', 'bg' => '#f0f9ff', 'title' => 'Mobile Friendly',   'desc' => 'Akses dari HP, tablet, maupun laptop dengan tampilan responsif.'],
                    ['icon' => 'bi-ticket-perforated-fill', 'color' => '#7c3aed', 'bg' => '#f5f3ff', 'title' => 'Kode Booking',      'desc' => 'Dapatkan kode unik untuk cek status dan histori booking Anda.'],
                    ['icon' => 'bi-headset',                'color' => '#c94b4b', 'bg' => '#fff1f2', 'title' => 'Admin Responsif',   'desc' => 'Tim admin siap memverifikasi pembayaran dengan cepat.'],
                ];
            ?>
            <?php foreach ($fasilitas as $f): ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="d-flex gap-3 p-4 rounded-3 h-100" style="background:<?= $f['bg'] ?>;">
                        <div style="width:48px;height:48px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,.08);">
                            <i class="bi <?= $f['icon'] ?> fs-5" style="color:<?= $f['color'] ?>;"></i>
                        </div>
                        <div>
                            <div class="fw-bold mb-1"><?= $f['title'] ?></div>
                            <div class="text-muted small"><?= $f['desc'] ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section py-5">
    <div class="container py-4 text-center">
        <h2 class="fw-bold text-white mb-3" style="font-size:2rem;">Siap Olahraga Hari Ini?</h2>
        <p class="text-white opacity-75 mb-4">Booking lapangan sekarang dan nikmati fasilitas terbaik kami.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= base_url('book') ?>" class="btn btn-hero px-5 py-3">
                <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
            </a>
            <a href="<?= base_url('book/cek-status') ?>" class="btn btn-hero-outline px-5 py-3">
                <i class="bi bi-search me-2"></i>Cek Status Booking
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-5">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-2"><i class="bi bi-dribbble me-2 text-warning"></i>Sport Center</div>
                <p class="small" style="color:rgba(255,255,255,.45);">Sistem reservasi lapangan olahraga online. Booking mudah, cepat, dan terpercaya.</p>
            </div>
            <div class="col-lg-2 col-6">
                <div class="fw-semibold text-white mb-3 small">Menu</div>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="#olahraga" style="color:rgba(255,255,255,.5);text-decoration:none;">Lapangan</a></li>
                    <li class="mb-1"><a href="#cara-booking" style="color:rgba(255,255,255,.5);text-decoration:none;">Cara Booking</a></li>
                    <li class="mb-1"><a href="#fasilitas" style="color:rgba(255,255,255,.5);text-decoration:none;">Fasilitas</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <div class="fw-semibold text-white mb-3 small">Booking</div>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="<?= base_url('book') ?>" style="color:rgba(255,255,255,.5);text-decoration:none;">Buat Booking</a></li>
                    <li class="mb-1"><a href="<?= base_url('book/cek-status') ?>" style="color:rgba(255,255,255,.5);text-decoration:none;">Cek Status</a></li>
                    <li class="mb-1"><a href="<?= base_url('book/kebijakan') ?>" style="color:rgba(255,255,255,.5);text-decoration:none;">Kebijakan Pembatalan</a></li>
                    <li class="mb-1"><a href="<?= base_url('login') ?>" style="color:rgba(255,255,255,.5);text-decoration:none;">Admin Login</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <div class="fw-semibold text-white mb-3 small">Kontak</div>
                <ul class="list-unstyled small" style="color:rgba(255,255,255,.5);">
                    <li class="mb-1"><i class="bi bi-geo-alt me-2"></i>Jl. Olahraga No. 1, Jakarta</li>
                    <li class="mb-1"><i class="bi bi-telephone me-2"></i>+62 812-3456-7890</li>
                    <li class="mb-1"><i class="bi bi-clock me-2"></i>Buka 07.00 – 23.00</li>
                </ul>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.1);">
        <div class="text-center small" style="color:rgba(255,255,255,.3);">
            © <?= date('Y') ?> Sport Center. Semua hak dilindungi.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
