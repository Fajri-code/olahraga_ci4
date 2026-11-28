<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sport Center Admin') ?> — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-w: 240px; --sidebar-bg: #1a1a2e; --sidebar-hover: #16213e; --accent: #4e54c8; }
        body { background: #f0f2f5; margin: 0; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s;
        }
        .sidebar-brand { padding: 20px 16px 16px; border-bottom: 1px solid rgba(255,255,255,.07); }
        .sidebar-brand .logo-icon { width:40px; height:40px; background:var(--accent); border-radius:10px; display:flex; align-items:center; justify-content:center; }
        .sidebar-brand .brand-name { font-weight:700; color:#fff; font-size:.95rem; line-height:1.2; }
        .sidebar-brand .brand-sub  { color:rgba(255,255,255,.45); font-size:.75rem; }

        .sidebar-menu { padding: 12px 10px; flex: 1; overflow-y: auto; }
        .menu-label { color: rgba(255,255,255,.3); font-size:.68rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; padding: 12px 8px 4px; }
        .nav-link {
            color: rgba(255,255,255,.65);
            border-radius: 8px;
            padding: 9px 12px;
            margin-bottom: 2px;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .15s;
        }
        .nav-link i { font-size: 1rem; width: 20px; text-align: center; }
        .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .nav-link.active { background: var(--accent); color: #fff; }
        .nav-link .badge-count { margin-left: auto; background: rgba(255,255,255,.2); font-size:.65rem; padding:2px 6px; border-radius:10px; }

        .sidebar-footer { padding: 12px 10px; border-top: 1px solid rgba(255,255,255,.07); }

        /* Topbar */
        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .topbar .page-title { font-weight:700; font-size:1.1rem; color:#1a1a2e; margin:0; }
        .topbar .admin-badge { background:#f0f1ff; border-radius:20px; padding:6px 14px; display:flex; align-items:center; gap:8px; }
        .topbar .admin-badge .avatar { width:30px; height:30px; background:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; font-weight:700; }

        .main-content { padding: 24px; flex: 1; }

        /* Responsive */
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:99; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display:block; }
            .main-wrap { margin-left: 0; }
            .topbar { padding: 10px 16px; }
        }
    </style>
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <div class="logo-icon"><i class="bi bi-dribbble text-white"></i></div>
        <div>
            <div class="brand-name">Sport Center</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= base_url('lapangan') ?>" class="nav-link <?= str_starts_with(uri_string(), 'lapangan') ? 'active' : '' ?>">
            <i class="bi bi-geo-alt"></i> Lapangan
        </a>

        <div class="menu-label">Booking & Membership</div>
        <a href="<?= base_url('booking') ?>" class="nav-link <?= uri_string() === 'booking' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Kelola Booking
        </a>
        <a href="<?= base_url('admin/member') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/member') ? 'active' : '' ?>">
            <i class="bi bi-award"></i> Kelola Member
        </a>
        <a href="<?= base_url('jadwal') ?>" class="nav-link <?= str_starts_with(uri_string(), 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar3"></i> Jadwal Lapangan
        </a>
        <a href="<?= base_url('riwayat') ?>" class="nav-link <?= str_starts_with(uri_string(), 'riwayat') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat Booking
        </a>

        <div class="menu-label">Lainnya</div>
        <a href="<?= base_url('book') ?>" target="_blank" class="nav-link">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Halaman User
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="<?= base_url('logout') ?>" class="nav-link" style="color:#f87171;">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</aside>

<!-- Main -->
<div class="main-wrap">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h5 class="page-title"><?= esc($title ?? '') ?></h5>
        </div>
        <div class="admin-badge">
            <div class="avatar"><?= strtoupper(substr(session()->get('adminName') ?? 'A', 0, 1)) ?></div>
            <span class="fw-semibold small"><?= esc(session()->get('adminName') ?? 'Admin') ?></span>
        </div>
    </div>

    <!-- Flash -->
    <div class="px-4 pt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Content -->
    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Footer -->
    <div class="text-center py-3 text-muted small border-top bg-white">
        © <?= date('Y') ?> Sport Center — Sistem Reservasi Lapangan Olahraga
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
</script>
</body>
</html>
