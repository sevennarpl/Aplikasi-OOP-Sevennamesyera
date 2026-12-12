
<?php

$pdo = Database::getConnection();

$routeAgenda = 'agenda-petugas';

$totalAgenda = (int) $pdo->query("SELECT COUNT(*) FROM agenda")->fetchColumn();
$totalDokumentasi = (int) $pdo->query("SELECT COUNT(*) FROM dokumentasi")->fetchColumn();

$agendaTerbaru = (new Agenda($pdo))->all();

if (!is_array($agendaTerbaru)) {
    $agendaTerbaru = [];
}

$hariIni = new DateTimeImmutable('today');
$hariIniString = $hariIni->format('Y-m-d');

$totalHariIni = 0;
$totalMendatang = 0;
$agendaMendatang = [];
$agendaHariIni = [];

foreach ($agendaTerbaru as $item) {
    if (empty($item['tanggalmulai'])) {
        continue;
    }

    try {
        $mulai = new DateTimeImmutable($item['tanggalmulai']);
        $selesai = !empty($item['tanggalselesai'])
            ? new DateTimeImmutable($item['tanggalselesai'])
            : $mulai;

        $tanggalMulai = $mulai->format('Y-m-d');
        $tanggalSelesai = $selesai->format('Y-m-d');

        // Agenda yang berlangsung hari ini
        if (
            $tanggalMulai <= $hariIniString &&
            $tanggalSelesai >= $hariIniString
        ) {
            $agendaHariIni[] = $item;
            $totalHariIni++;
        }

        // Agenda yang belum dimulai
        if ($tanggalMulai > $hariIniString) {
            $agendaMendatang[] = $item;
            $totalMendatang++;
        }

    } catch (Exception $e) {
        continue;
    }
}

// Urutkan agenda terbaru
usort($agendaTerbaru, function ($a, $b) {
    return strtotime($b['tanggalmulai'] ?? '1970-01-01')
        <=> strtotime($a['tanggalmulai'] ?? '1970-01-01');
});

// Urutkan agenda mendatang
usort($agendaMendatang, function ($a, $b) {
    return strtotime($a['tanggalmulai'] ?? '2099-12-31')
        <=> strtotime($b['tanggalmulai'] ?? '2099-12-31');
});

$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$tanggalSekarang = $hariIni->format('d') . ' ' .
    $namaBulan[(int) $hariIni->format('n')] . ' ' .
    $hariIni->format('Y');

$jamSekarang = (int) date('H');

if ($jamSekarang < 11) {
    $sapaan = 'Selamat pagi';
} elseif ($jamSekarang < 15) {
    $sapaan = 'Selamat siang';
} elseif ($jamSekarang < 18) {
    $sapaan = 'Selamat sore';
} else {
    $sapaan = 'Selamat malam';
}

if (!function_exists('petugasStatusClass')) {
    function petugasStatusClass($status)
    {
        $status = strtolower(trim((string) $status));

        if (str_contains($status, 'selesai')) {
            return 'status-done';
        }

        if (str_contains($status, 'berlangsung')) {
            return 'status-running';
        }

        if (str_contains($status, 'batal')) {
            return 'status-cancel';
        }

        if (str_contains($status, 'rencana') || str_contains($status, 'akan')) {
            return 'status-planned';
        }

        return 'status-default';
    }
}
?>

<div class="petugas-dashboard">

    <section class="petugas-welcome">
        <div class="welcome-content">
            <span class="welcome-label">
                <i class="fa-solid fa-sparkles"></i>
                PANEL PETUGAS OSIS SMART
            </span>

            <h1><?= h($sapaan) ?>, Petugas! 👋</h1>

            <p>
                Selamat datang kembali. Pantau jadwal, kelola kegiatan,
                dan pastikan dokumentasi OSIS tersimpan dengan baik.
            </p>

            <div class="welcome-date">
                <i class="fa-regular fa-calendar"></i>
                <?= h($tanggalSekarang) ?>
            </div>
        </div>

        <div class="welcome-decoration">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="petugas-stats-grid">

        <div class="petugas-stat-card stat-blue">
            <div class="petugas-stat-top">
                <div class="petugas-stat-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <span class="stat-caption">Seluruh kegiatan</span>
            </div>
            <h2><?= number_format($totalAgenda) ?></h2>
            <p>Total Agenda</p>
            <div class="stat-bottom">
                <i class="fa-solid fa-chart-simple"></i>
                Semua data kegiatan OSIS
            </div>
        </div>

        <div class="petugas-stat-card stat-purple">
            <div class="petugas-stat-top">
                <div class="petugas-stat-icon">
                    <i class="fa-solid fa-images"></i>
                </div>
                <span class="stat-caption">File tersimpan</span>
            </div>
            <h2><?= number_format($totalDokumentasi) ?></h2>
            <p>Total Dokumentasi</p>
            <div class="stat-bottom">
                <i class="fa-solid fa-photo-film"></i>
                Foto dan video kegiatan
            </div>
        </div>

        <div class="petugas-stat-card stat-orange">
            <div class="petugas-stat-top">
                <div class="petugas-stat-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <span class="stat-caption">Jadwal hari ini</span>
            </div>
            <h2><?= number_format($totalHariIni) ?></h2>
            <p>Agenda Hari Ini</p>
            <div class="stat-bottom">
                <i class="fa-solid fa-clock"></i>
                Termasuk kegiatan yang berlanjut
            </div>
        </div>

        <div class="petugas-stat-card stat-green">
            <div class="petugas-stat-top">
                <div class="petugas-stat-icon">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <span class="stat-caption">Jadwal berikutnya</span>
            </div>
            <h2><?= number_format($totalMendatang) ?></h2>
            <p>Agenda Mendatang</p>
            <div class="stat-bottom">
                <i class="fa-solid fa-arrow-trend-up"></i>
                Kegiatan setelah hari ini
            </div>
        </div>

    </section>

    <!-- PINTASAN -->
    <section class="petugas-section">
        <div class="petugas-section-heading">
            <div>
                <span class="section-eyebrow">AKSES CEPAT</span>
                <h2>Menu Pintasan</h2>
                <p>Akses fitur yang sering digunakan.</p>
            </div>
        </div>

        <div class="petugas-shortcut-grid">

            <a href="<?= linkTo($routeAgenda) ?>" class="petugas-shortcut shortcut-blue">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div>
                    <h3>Agenda Kegiatan</h3>
                    <p>Lihat dan kelola agenda</p>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square shortcut-arrow"></i>
            </a>

            <a href="<?= linkTo('kalender') ?>" class="petugas-shortcut shortcut-purple">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-calendar-week"></i>
                </div>
                <div>
                    <h3>Kalender</h3>
                    <p>Pantau jadwal kegiatan</p>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square shortcut-arrow"></i>
            </a>

            <a href="<?= linkTo('dokumentasi-admin') ?>" class="petugas-shortcut shortcut-orange">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-photo-film"></i>
                </div>
                <div>
                    <h3>Dokumentasi</h3>
                    <p>Kelola foto dan video</p>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square shortcut-arrow"></i>
            </a>

            <a href="<?= linkTo('laporan') ?>" class="petugas-shortcut shortcut-green">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <h3>Laporan</h3>
                    <p>Lihat laporan kegiatan</p>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square shortcut-arrow"></i>
            </a>

        </div>
    </section>

    <!-- AGENDA TERBARU DAN KALENDER -->
    <div class="petugas-content-grid">

        <section class="petugas-panel agenda-panel">
            <div class="petugas-panel-heading">
                <div>
                    <span class="section-eyebrow">INFORMASI KEGIATAN</span>
                    <h2>Agenda Terbaru</h2>
                    <p>Enam kegiatan dengan tanggal mulai terbaru.</p>
                </div>

                <a href="<?= linkTo($routeAgenda) ?>" class="petugas-text-link">
                    Lihat semua <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="petugas-table-wrapper">
                <table class="petugas-table">
                    <thead>
                        <tr>
                            <th>Nama Agenda</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($agendaTerbaru)): ?>
                            <?php foreach (array_slice($agendaTerbaru, 0, 6) as $item): ?>
                                <?php
                                $tanggalAgenda = $item['tanggalmulai'] ?? '';
                                $tanggalTampil = '-';

                                if ($tanggalAgenda && strtotime($tanggalAgenda)) {
                                    $tanggalTampil = date('d/m/Y', strtotime($tanggalAgenda));
                                }

                                $status = $item['status'] ?? 'Belum ditentukan';
                                ?>
                                <tr>
                                    <td>
                                        <div class="agenda-name-cell">
                                            <span class="agenda-row-icon">
                                                <i class="fa-solid fa-calendar-day"></i>
                                            </span>
                                            <strong><?= h($item['namaagenda'] ?? '-') ?></strong>
                                        </div>
                                    </td>
                                    <td><?= h($tanggalTampil) ?></td>
                                    <td>
                                        <span class="petugas-status <?= h(petugasStatusClass($status)) ?>">
                                            <?= h($status) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">
                                    <div class="petugas-empty-state">
                                        <i class="fa-regular fa-calendar-xmark"></i>
                                        <strong>Belum ada agenda</strong>
                                        <span>Agenda kegiatan akan muncul di sini.</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- KALENDER -->
        <section class="petugas-panel calendar-panel">
            <div class="petugas-panel-heading">
                <div>
                    <span class="section-eyebrow">JADWAL OSIS</span>
                    <h2>Kalender Kegiatan</h2>
                    <p>Periksa jadwal kegiatan OSIS.</p>
                </div>

                <span class="calendar-heading-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>
            </div>

            <div class="petugas-calendar-card">
                <div class="calendar-illustration">
                    <div class="calendar-illustration-top">
                        <span></span><span></span><span></span>
                    </div>
                    <i class="fa-solid fa-calendar-days"></i>
                    <strong><?= $hariIni->format('d') ?></strong>
                    <span><?= h($namaBulan[(int) $hariIni->format('n')]) ?></span>
                </div>

                <h3>Jangan lewatkan agenda!</h3>
                <p>
                    Periksa jadwal kegiatan agar semua aktivitas OSIS
                    dapat dipersiapkan dengan baik.
                </p>

                <a href="<?= linkTo('kalender') ?>" class="petugas-calendar-button">
                    Buka Kalender
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

    </div>

    <!-- AGENDA MENDATANG -->
    <section class="petugas-panel">
        <div class="petugas-panel-heading">
            <div>
                <span class="section-eyebrow">JADWAL SELANJUTNYA</span>
                <h2>Agenda Mendatang</h2>
                <p>Kegiatan yang akan segera dilaksanakan.</p>
            </div>

            <a href="<?= linkTo($routeAgenda) ?>" class="petugas-text-link">
                Semua agenda <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="petugas-upcoming-list">
            <?php if (!empty($agendaMendatang)): ?>
                <?php foreach (array_slice($agendaMendatang, 0, 4) as $item): ?>
                    <?php
                    $tanggal = new DateTimeImmutable($item['tanggalmulai']);
                    $tanggalSelesai = !empty($item['tanggalselesai'])
                        ? new DateTimeImmutable($item['tanggalselesai'])
                        : $tanggal;
                    ?>

                    <div class="petugas-upcoming-item">
                        <div class="petugas-upcoming-date">
                            <strong><?= $tanggal->format('d') ?></strong>
                            <span><?= h($namaBulan[(int) $tanggal->format('n')]) ?></span>
                        </div>

                        <div class="petugas-upcoming-info">
                            <strong><?= h($item['namaagenda'] ?? 'Agenda tanpa nama') ?></strong>

                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                <?= $tanggal->format('d/m/Y') ?>

                                <?php if ($tanggalSelesai->format('Y-m-d') !== $tanggal->format('Y-m-d')): ?>
                                    - <?= $tanggalSelesai->format('d/m/Y') ?>
                                <?php endif; ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-circle-info"></i>
                                <?= h($item['status'] ?? 'Belum ditentukan') ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="petugas-upcoming-empty">
                    <i class="fa-regular fa-calendar-check"></i>
                    <strong>Belum ada agenda mendatang</strong>
                    <span>Jadwal kegiatan berikutnya akan ditampilkan di sini.</span>
                </div>
            <?php endif; ?>
        </div>
    </section>



    <!-- TIPS -->
    <section class="petugas-info-banner">
        <div class="info-banner-icon">
            <i class="fa-solid fa-lightbulb"></i>
        </div>

        <div>
            <h3>Tips untuk Petugas</h3>
            <p>
                Pastikan informasi agenda selalu diperbarui dan dokumentasi
                setiap kegiatan tersimpan dengan baik.
            </p>
        </div>
    </section>

</div>
