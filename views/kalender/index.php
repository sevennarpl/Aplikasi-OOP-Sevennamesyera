
<?php
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

$agenda = $agenda ?? [];

// Ambil bulan dan tahun dari URL
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('n');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

// Validasi bulan dan tahun
if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('n');
}

if ($tahun < 1970 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

$tanggalAwal = new DateTimeImmutable("$tahun-$bulan-01");
$jumlahHari = (int) $tanggalAwal->format('t');
$hariPertama = (int) $tanggalAwal->format('N');

$tanggalAkhir = $tanggalAwal->modify('last day of this month');
$hariIni = date('Y-m-d');

$agendaPerTanggal = [];
$totalAgendaBulan = [];

// Memasukkan agenda ke tanggal yang sesuai
foreach ($agenda as $item) {
    if (empty($item['tanggalmulai'])) {
        continue;
    }

    try {
        $mulai = new DateTimeImmutable($item['tanggalmulai']);

        $selesai = !empty($item['tanggalselesai'])
            ? new DateTimeImmutable($item['tanggalselesai'])
            : $mulai;

        // Lewati agenda yang tidak berada di bulan terpilih
        if ($selesai < $tanggalAwal || $mulai > $tanggalAkhir) {
            continue;
        }

        $totalAgendaBulan[] = $item;

        $tanggalMulaiLoop = $mulai < $tanggalAwal
            ? $tanggalAwal
            : $mulai;

        $tanggalSelesaiLoop = $selesai > $tanggalAkhir
            ? $tanggalAkhir
            : $selesai;

        for (
            $tanggal = $tanggalMulaiLoop;
            $tanggal <= $tanggalSelesaiLoop;
            $tanggal = $tanggal->modify('+1 day')
        ) {
            $hari = (int) $tanggal->format('j');
            $agendaPerTanggal[$hari][] = $item;
        }

    } catch (Throwable $e) {
        continue;
    }
}

// URL navigasi, mempertahankan parameter routing yang sudah ada
$queryParams = $_GET;

$bulanSebelumnya = $tanggalAwal->modify('-1 month');
$bulanBerikutnya = $tanggalAwal->modify('+1 month');

$querySebelumnya = array_merge($queryParams, [
    'bulan' => (int) $bulanSebelumnya->format('n'),
    'tahun' => (int) $bulanSebelumnya->format('Y')
]);

$queryBerikutnya = array_merge($queryParams, [
    'bulan' => (int) $bulanBerikutnya->format('n'),
    'tahun' => (int) $bulanBerikutnya->format('Y')
]);

$querySekarang = array_merge($queryParams, [
    'bulan' => (int) date('n'),
    'tahun' => (int) date('Y')
]);

$pathSekarang = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';

$urlSebelumnya = $pathSekarang . '?' . http_build_query($querySebelumnya);
$urlBerikutnya = $pathSekarang . '?' . http_build_query($queryBerikutnya);
$urlSekarang = $pathSekarang . '?' . http_build_query($querySekarang);

$jumlahSel = ceil(($hariPertama - 1 + $jumlahHari) / 7) * 7;
?>

<style>
.calendar-page {
    color: #1e293b;
}

.calendar-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.calendar-heading h1 {
    margin: 7px 0;
    font-size: 27px;
    font-weight: 800;
    color: #18345f;
}

.calendar-heading p {
    margin: 0;
    color: #94a3b8;
    font-size: 13px;
}

.calendar-subtitle {
    color: #6478bd;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.calendar-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 19px;
    padding: 24px;
    box-shadow: 0 8px 25px rgba(15, 35, 75, .045);
}

.calendar-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-bottom: 22px;
    border-bottom: 1px solid #edf1f7;
    margin-bottom: 20px;
}

.calendar-month h2 {
    margin: 0;
    color: #18345f;
    font-size: 23px;
    font-weight: 850;
}

.calendar-month span {
    display: block;
    margin-top: 5px;
    color: #94a3b8;
    font-size: 12px;
}

.calendar-navigation {
    display: flex;
    align-items: center;
    gap: 8px;
}

.calendar-navigation a {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    color: #34558c;
    background: #fff;
    text-decoration: none;
    font-size: 20px;
    transition: .2s;
}

.calendar-navigation a:hover {
    background: #183f78;
    color: white;
    border-color: #183f78;
}

.calendar-today {
    padding: 11px 15px;
    background: #edf3ff;
    color: #28549a;
    border-radius: 10px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 750;
    transition: .2s;
}

.calendar-today:hover {
    background: #dce8ff;
}

.calendar-summary {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 20px;
    background: #f6f8ff;
    border: 1px solid #e8edff;
    border-radius: 12px;
    color: #64748b;
    font-size: 12px;
}

.calendar-summary strong {
    color: #3458a0;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
}

.calendar-weekday {
    padding: 12px 5px;
    text-align: center;
    color: #8492a8;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
}

.calendar-day {
    min-height: 115px;
    padding: 10px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 12px;
    transition: .2s;
    min-width: 0;
}

.calendar-day:hover {
    border-color: #a9bdf2;
    background: #fafbff;
}

.calendar-day.empty {
    background: #f8fafc;
    border-color: transparent;
}

.calendar-day.today {
    background: #f0f5ff;
    border: 1px solid #9bb6ed;
}

.calendar-day-number {
    width: 27px;
    height: 27px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    color: #475569;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.calendar-day.today .calendar-day-number {
    background: #315ba4;
    color: white;
}

.calendar-event {
    display: block;
    margin-top: 5px;
    padding: 6px 7px;
    border-radius: 7px;
    background: #edf3ff;
    border-left: 3px solid #5279ca;
    color: #31538f;
    font-size: 10px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.calendar-event.status-selesai {
    background: #ecfdf5;
    border-left-color: #10b981;
    color: #047857;
}

.calendar-event.status-berlangsung {
    background: #fff7ed;
    border-left-color: #f59e0b;
    color: #b45309;
}

.calendar-event strong {
    display: block;
    font-size: 10px;
    font-weight: 800;
}

.calendar-event small {
    display: block;
    margin-top: 3px;
    font-size: 9px;
}

.calendar-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 17px;
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid #edf1f7;
}

.calendar-legend span {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    font-size: 11px;
}

.legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #5279ca;
}

.legend-dot.green {
    background: #10b981;
}

.legend-dot.orange {
    background: #f59e0b;
}

.calendar-empty {
    padding: 25px;
    text-align: center;
    color: #94a3b8;
    font-size: 12px;
}

@media(max-width: 700px) {
    .calendar-card {
        padding: 13px;
    }

    .calendar-grid {
        gap: 4px;
    }

    .calendar-day {
        min-height: 85px;
        padding: 5px;
        border-radius: 8px;
    }

    .calendar-day-number {
        width: 23px;
        height: 23px;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .calendar-event {
        padding: 4px;
        font-size: 9px;
    }

    .calendar-event strong {
        font-size: 9px;
    }

    .calendar-event small {
        display: none;
    }

    .calendar-weekday {
        font-size: 9px;
        padding: 8px 2px;
    }

    .calendar-month h2 {
        font-size: 19px;
    }

    .calendar-navigation a {
        width: 34px;
        height: 34px;
    }
}
.calendar-navigation .calendar-today {
    width: auto;
    height: auto;
    padding: 9px 13px;
    font-size: 11px !important;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
    border-radius: 9px;
}

.calendar-navigation {
    align-items: center;
}

.calendar-navigation a {
    flex-shrink: 0;
}
</style>

<div class="calendar-page">

    <div class="calendar-heading">
        <div>
            <span class="calendar-subtitle">MANAJEMEN KEGIATAN</span>
            <h1>Kalender Agenda</h1>
            <p>Kelola dan pantau jadwal kegiatan OSIS berdasarkan tanggal.</p>
        </div>
    </div>

    <div class="calendar-card">

        <div class="calendar-top">

            <div class="calendar-month">
                <h2><?= h($namaBulan[$bulan] . ' ' . $tahun) ?></h2>
                <span>Jadwal kegiatan OSIS SMART</span>
            </div>

            <div class="calendar-navigation">

                <a href="<?= h($urlSebelumnya) ?>" aria-label="Bulan sebelumnya">
                    &#8249;
                </a>

                <a href="<?= h($urlBerikutnya) ?>" aria-label="Bulan berikutnya">
                    &#8250;
                </a>

                <a href="<?= h($urlSekarang) ?>" class="calendar-today">
                    Hari Ini
                </a>

            </div>

        </div>

        <div class="calendar-summary">
            <span>📅</span>
            <span>
                Ada <strong><?= count($totalAgendaBulan) ?> agenda</strong>
                pada bulan <?= h($namaBulan[$bulan]) ?> <?= $tahun ?>.
            </span>
        </div>

        <div class="calendar-grid">

            <?php foreach ($namaHari as $nama): ?>
                <div class="calendar-weekday">
                    <?= h($nama) ?>
                </div>
            <?php endforeach; ?>

            <?php for ($posisi = 1; $posisi <= $jumlahSel; $posisi++): ?>

                <?php
                $hari = $posisi - $hariPertama + 1;
                $validHari = $hari >= 1 && $hari <= $jumlahHari;

                $tanggalLengkap = $validHari
                    ? sprintf('%04d-%02d-%02d', $tahun, $bulan, $hari)
                    : '';

                $isToday = $validHari && $tanggalLengkap === $hariIni;
                ?>

                <?php if (!$validHari): ?>

                    <div class="calendar-day empty"></div>

                <?php else: ?>

                    <div class="calendar-day <?= $isToday ? 'today' : '' ?>">

                        <div class="calendar-day-number">
                            <?= $hari ?>
                        </div>

                        <?php if (!empty($agendaPerTanggal[$hari])): ?>

                            <?php foreach ($agendaPerTanggal[$hari] as $item): ?>

                                <?php
                                $status = strtolower(trim($item['status'] ?? ''));
                                $classStatus = '';

                                if ($status === 'selesai') {
                                    $classStatus = 'status-selesai';
                                } elseif ($status === 'berlangsung') {
                                    $classStatus = 'status-berlangsung';
                                }
                                ?>

                                <div class="calendar-event <?= h($classStatus) ?>">

                                    <strong>
                                        <?= h($item['namaagenda'] ?? 'Agenda') ?>
                                    </strong>

                                    <small>
                                        <?= h(ucfirst($status ?: 'Terjadwal')) ?>
                                    </small>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            <?php endfor; ?>

        </div>

        <div class="calendar-legend">
            <span><i class="legend-dot"></i> Agenda terjadwal</span>
            <span><i class="legend-dot orange"></i> Berlangsung</span>
            <span><i class="legend-dot green"></i> Selesai</span>
        </div>

    </div>

</div>
