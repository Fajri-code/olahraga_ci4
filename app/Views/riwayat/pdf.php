<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Booking — Sport Center</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1a1a2e; background: #fff; }
        .header { background: linear-gradient(135deg,#4e54c8,#8f94fb); color: #fff; padding: 20px 24px; margin-bottom: 20px; }
        .header h1 { font-size: 18px; font-weight: bold; margin-bottom: 2px; }
        .header p { font-size: 11px; opacity: .8; }
        .meta { padding: 0 24px 16px; display: flex; justify-content: space-between; }
        .meta-item { font-size: 10px; color: #6b7280; }
        .meta-item strong { color: #1a1a2e; display: block; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin: 0 0 20px; }
        thead tr { background: #4e54c8; color: #fff; }
        thead th { padding: 8px 10px; text-align: left; font-size: 10px; font-weight: bold; }
        tbody tr:nth-child(even) { background: #f8f9ff; }
        tbody tr:hover { background: #f0f1ff; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e9ecef; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-success  { background: #d1fae5; color: #065f46; }
        .badge-warning  { background: #fef3c7; color: #92400e; }
        .badge-info     { background: #dbeafe; color: #1e40af; }
        .badge-danger   { background: #fee2e2; color: #991b1b; }
        .badge-secondary{ background: #f3f4f6; color: #374151; }
        .summary { padding: 12px 24px; background: #f8f9ff; border-top: 2px solid #4e54c8; display: flex; justify-content: space-between; align-items: center; }
        .summary .total-label { font-weight: bold; color: #4e54c8; font-size: 13px; }
        .summary .total-val { font-weight: bold; color: #4e54c8; font-size: 16px; }
        .footer { padding: 12px 24px; text-align: center; color: #9ca3af; font-size: 9px; border-top: 1px solid #e9ecef; margin-top: 8px; }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<!-- Print Button -->
<div class="no-print" style="padding:12px 24px;background:#fff;border-bottom:1px solid #e9ecef;display:flex;gap:8px;">
    <button onclick="window.print()" style="background:#4e54c8;color:#fff;border:none;padding:8px 20px;border-radius:8px;cursor:pointer;font-weight:600;">
        🖨️ Print / Save PDF
    </button>
    <button onclick="window.close()" style="background:#f3f4f6;color:#374151;border:none;padding:8px 16px;border-radius:8px;cursor:pointer;">
        ✕ Tutup
    </button>
</div>

<div class="header">
    <h1>🏟️ Sport Center</h1>
    <p>Laporan Riwayat Booking — Dicetak pada <?= date('d M Y H:i') ?></p>
</div>

<div class="meta">
    <div class="meta-item"><strong><?= count($bookings) ?></strong>Total Data</div>
    <div class="meta-item"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>Total Pendapatan</div>
    <div class="meta-item">
        <strong><?= ! empty($filters['filterStatus']) ? $filters['filterStatus'] : 'Semua Status' ?></strong>Filter Status
    </div>
    <div class="meta-item">
        <strong><?= ! empty($filters['filterTanggal']) ? $filters['filterTanggal'] : 'Semua Tanggal' ?></strong>Filter Tanggal
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Kode</th>
            <th>Nama Pemesan</th>
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Dur.</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($bookings)): ?>
            <tr><td colspan="9" style="text-align:center;padding:20px;color:#9ca3af;">Tidak ada data.</td></tr>
        <?php else: ?>
            <?php foreach ($bookings as $i => $b):
                $a = explode(':', $b['jam_mulai']);
                $c = explode(':', $b['jam_selesai']);
                $durasi = (($c[0]*60+$c[1]) - ($a[0]*60+$a[1])) / 60;
                $tot = $durasi * ($b['harga_per_jam'] ?? 0);
                $badge = match($b['status']) {
                    'Dikonfirmasi'        => 'success',
                    'Menunggu Pembayaran' => 'warning',
                    'Menunggu Verifikasi' => 'info',
                    'Ditolak'             => 'danger',
                    default               => 'secondary',
                };
            ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= esc($b['kode_booking'] ?? '-') ?></strong></td>
                    <td><?= esc($b['nama_pemesan']) ?></td>
                    <td><?= esc($b['nama_lapangan'] ?? $b['lapangan'] ?? '-') ?></td>
                    <td><?= esc($b['tanggal']) ?></td>
                    <td><?= substr($b['jam_mulai'],0,5) ?>–<?= substr($b['jam_selesai'],0,5) ?></td>
                    <td><?= $durasi ?>j</td>
                    <td>Rp <?= number_format($tot, 0, ',', '.') ?></td>
                    <td><span class="badge badge-<?= $badge ?>"><?= esc($b['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="summary">
    <span class="total-label">Total Pendapatan (Dikonfirmasi):</span>
    <span class="total-val">Rp <?= number_format($total, 0, ',', '.') ?></span>
</div>

<div class="footer">
    © <?= date('Y') ?> Sport Center — Laporan ini digenerate otomatis oleh sistem.
</div>

</body>
</html>
