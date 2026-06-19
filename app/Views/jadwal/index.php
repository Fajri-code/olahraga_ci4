<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Filter & Toggle -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" action="<?= base_url('jadwal') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="view" id="viewInput" value="<?= esc($view) ?>">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Filter Lapangan</label>
                <select name="id_lapangan" class="form-select">
                    <option value="">Semua Lapangan</option>
                    <?php foreach ($lapangan as $lp): ?>
                        <option value="<?= $lp['id_lapangan'] ?>" <?= ($idLapangan ?? '') == $lp['id_lapangan'] ? 'selected' : '' ?>>
                            <?= esc($lp['nama_lapangan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Filter Tanggal (Tabel)</label>
                <input type="date" name="tanggal" class="form-control" value="<?= esc($tanggal ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-4 d-flex justify-content-end align-items-end gap-2">
                <div class="btn-group">
                    <button type="button" class="btn <?= $view === 'kalender' ? 'btn-primary' : 'btn-outline-primary' ?>"
                            onclick="switchView('kalender')">
                        <i class="bi bi-calendar3 me-1"></i>Kalender
                    </button>
                    <button type="button" class="btn <?= $view === 'tabel' ? 'btn-primary' : 'btn-outline-primary' ?>"
                            onclick="switchView('tabel')">
                        <i class="bi bi-table me-1"></i>Tabel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Legend -->
<div class="d-flex flex-wrap gap-3 mb-3 small text-muted">
    <span><span style="display:inline-block;width:12px;height:12px;background:#d97706;border-radius:3px;margin-right:4px;"></span>Menunggu Pembayaran</span>
    <span><span style="display:inline-block;width:12px;height:12px;background:#0891b2;border-radius:3px;margin-right:4px;"></span>Menunggu Verifikasi</span>
    <span><span style="display:inline-block;width:12px;height:12px;background:#059669;border-radius:3px;margin-right:4px;"></span>Dikonfirmasi</span>
</div>

<!-- Kalender View -->
<div id="kalenderView" style="display:<?= $view === 'kalender' ? 'block' : 'none' ?>;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-3">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Tabel View -->
<div id="tabelView" style="display:<?= $view === 'tabel' ? 'block' : 'none' ?>;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0">
            <span class="fw-semibold">
                <i class="bi bi-calendar3 me-2 text-primary"></i>
                Jadwal <?= ! empty($tanggal) ? '— ' . esc($tanggal) : 'Semua Tanggal' ?>
                <span class="badge bg-secondary ms-2"><?= count($jadwal) ?></span>
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Lapangan</th>
                            <th>Pemesan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jadwal)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>Tidak ada jadwal.
                            </td></tr>
                        <?php else: ?>
                            <?php foreach ($jadwal as $i => $j):
                                $a = explode(':', $j['jam_mulai']);
                                $b = explode(':', $j['jam_selesai']);
                                $durasi = (($b[0]*60+$b[1]) - ($a[0]*60+$a[1])) / 60;
                                $badge = match($j['status']) {
                                    'Dikonfirmasi'        => 'success',
                                    'Menunggu Verifikasi' => 'info text-dark',
                                    'Menunggu Pembayaran' => 'warning text-dark',
                                    'Ditolak'             => 'danger',
                                    default               => 'secondary',
                                };
                            ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td class="fw-semibold small"><?= esc($j['nama_lapangan'] ?? $j['lapangan'] ?? '-') ?></td>
                                <td>
                                    <div class="small fw-semibold"><?= esc($j['nama_pemesan']) ?></div>
                                    <div class="text-muted" style="font-size:.72rem;"><?= esc($j['kode_booking'] ?? '') ?></div>
                                </td>
                                <td class="small"><?= esc($j['tanggal']) ?></td>
                                <td><span class="badge bg-light text-dark border small"><?= substr($j['jam_mulai'],0,5) ?> – <?= substr($j['jam_selesai'],0,5) ?></span></td>
                                <td class="small"><?= $durasi ?> jam</td>
                                <td><span class="badge bg-<?= $badge ?>" style="font-size:.72rem;"><?= esc($j['status']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Event -->
<div class="modal fade" id="modalEvent" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2" id="modalEventHeader" style="background:#4e54c8;">
                <h6 class="modal-title fw-bold text-white">Detail Booking</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <table class="table table-sm mb-0">
                    <tr><td class="text-muted">Kode</td><td class="fw-semibold" id="evKode">-</td></tr>
                    <tr><td class="text-muted">Pemesan</td><td class="fw-semibold" id="evPemesan">-</td></tr>
                    <tr><td class="text-muted">Lapangan</td><td class="fw-semibold" id="evLapangan">-</td></tr>
                    <tr><td class="text-muted">Jam</td><td class="fw-semibold" id="evJam">-</td></tr>
                    <tr><td class="text-muted">Status</td><td id="evStatus">-</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const events = <?= $events ?>;
let calInstance = null;

document.addEventListener('DOMContentLoaded', function () {
    calInstance = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week:  'Minggu',
            day:   'Hari',
            list:  'Daftar',
        },
        events: events,
        eventClick: function (info) {
            const p = info.event.extendedProps;
            document.getElementById('modalEventHeader').style.background = info.event.backgroundColor;
            document.getElementById('evKode').textContent    = p.kode;
            document.getElementById('evPemesan').textContent = p.pemesan;
            document.getElementById('evLapangan').textContent= p.lapangan;
            document.getElementById('evJam').textContent     = p.jam;
            document.getElementById('evStatus').innerHTML    =
                '<span class="badge" style="background:' + info.event.backgroundColor + ';color:#fff;">' + p.status + '</span>';
            new bootstrap.Modal(document.getElementById('modalEvent')).show();
        },
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
        height: 'auto',
    });

    if (document.getElementById('kalenderView').style.display !== 'none') {
        calInstance.render();
    }
});

function switchView(v) {
    document.getElementById('viewInput').value = v;
    document.getElementById('kalenderView').style.display = v === 'kalender' ? 'block' : 'none';
    document.getElementById('tabelView').style.display    = v === 'tabel'    ? 'block' : 'none';
    if (v === 'kalender' && calInstance) {
        calInstance.render();
    }
}
</script>

<?= $this->endSection() ?>
