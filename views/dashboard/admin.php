
<?php
$pdo = Database::getConnection();

/* =====================================
   STATISTIK DASHBOARD
===================================== */

$totalAgenda = (int) $pdo->query(
    "SELECT COUNT(*) FROM agenda"
)->fetchColumn();

$totalDokumentasi = (int) $pdo->query(
    "SELECT COUNT(*) FROM dokumentasi"
)->fetchColumn();

$totalKategori = (int) $pdo->query(
    "SELECT COUNT(*) FROM kategori"
)->fetchColumn();

$totalLokasi = (int) $pdo->query(
    "SELECT COUNT(*) FROM lokasi"
)->fetchColumn();

$totalSelesai = (int) $pdo->query(
    "SELECT COUNT(*) FROM agenda WHERE status = 'selesai'"
)->fetchColumn();

$totalDirencanakan = (int) $pdo->query(
    "SELECT COUNT(*) FROM agenda WHERE status = 'direncanakan'"
)->fetchColumn();

$totalMendatang = (int) $pdo->query(
    "SELECT COUNT(*) FROM agenda WHERE tanggalmulai >= CURDATE()"
)->fetchColumn();

/* =====================================
   AGENDA TERBARU
===================================== */

$stmt = $pdo->query("
    SELECT
        a.*,
        k.namakategori,
        l.namalokasi
    FROM agenda a
    LEFT JOIN kategori k ON a.idkategori = k.idkategori
    LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
    ORDER BY a.idagenda DESC
    LIMIT 6
");

$agendaTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================
   AGENDA MENDATANG
===================================== */

$stmt = $pdo->query("
    SELECT
        a.*,
        l.namalokasi
    FROM agenda a
    LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
    WHERE a.tanggalmulai >= CURDATE()
    ORDER BY a.tanggalmulai ASC, a.waktumulai ASC
    LIMIT 4
");

$agendaMendatang = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================
   DATA GRAFIK KEGIATAN TAHUN INI
===================================== */

$stmt = $pdo->query("
    SELECT
        MONTH(tanggalmulai) AS bulan,
        COUNT(*) AS jumlah
    FROM agenda
    WHERE YEAR(tanggalmulai) = YEAR(CURDATE())
    GROUP BY MONTH(tanggalmulai)
");

$dataGrafik = [];

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $baris) {
    $dataGrafik[(int) $baris['bulan']] = (int) $baris['jumlah'];
}

$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar',
    4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    7 => 'Jul', 8 => 'Agu', 9 => 'Sep',
    10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

$jumlahBulanan = [];

for ($i = 1; $i <= 12; $i++) {
    $jumlahBulanan[$i] = $dataGrafik[$i] ?? 0;
}

$nilaiMaksimum = max(1, max($jumlahBulanan));

/* =====================================
   FORMAT TANGGAL
===================================== */

$formatTanggal = function ($tanggal) {
    if (empty($tanggal)) {
        return '-';
    }

    return date('d M Y', strtotime($tanggal));
};

$formatWaktu = function ($waktu) {
    if (empty($waktu)) {
        return '';
    }

    return date('H:i', strtotime($waktu));
};

?>

<style>
/* =========================================
   ADMIN DASHBOARD - MODERN COLORFUL THEME
========================================= */

.admin-dashboard {
    --ad-navy: #172d59;
    --ad-blue: #3563e9;
    --ad-purple: #7955dc;
    --ad-green: #159b78;
    --ad-cyan: #159bb5;
    --ad-text: #243451;
    --ad-muted: #8290a7;
    color: var(--ad-text);
}

/* HEADER DASHBOARD */

.admin-dashboard .admin-welcome {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 32px 35px;
    background: linear-gradient(
        120deg,
        #172d59 0%,
        #244b9d 55%,
        #416eff 100%
    );
    box-shadow: 0 12px 30px rgba(36,75,157,.18);
}

.admin-dashboard .admin-welcome::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
    right: 90px;
    top: -180px;
}

.admin-dashboard .admin-welcome::after {
    content: "";
    position: absolute;
    width: 210px;
    height: 210px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    right: -60px;
    bottom: -140px;
}

.admin-dashboard .admin-welcome-content,
.admin-dashboard .admin-welcome-action {
    position: relative;
    z-index: 2;
}

.admin-dashboard .admin-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #c8d8ff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.admin-dashboard .admin-welcome h1 {
    color: #fff;
    font-size: 32px;
    font-weight: 850;
    margin: 13px 0 8px;
}

.admin-dashboard .admin-welcome p {
    color: #d8e3ff;
    font-size: 13px;
}

.admin-dashboard .admin-welcome-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 13px;
    padding: 9px 13px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 9px;
    background: rgba(255,255,255,.1);
    color: white;
    font-size: 11px;
}

.admin-dashboard .admin-main-button {
    position: relative;
    z-index: 2;
    background: white;
    color: #2854bd;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 5px 15px rgba(0,0,0,.12);
    transition: .25s;
    text-decoration: none;
}

.admin-dashboard .admin-main-button:hover {
    background: #eaf0ff;
    transform: translateY(-3px);
}

.admin-dashboard .admin-welcome-decoration {
    color: rgba(255,255,255,.13);
}

/* STATISTIK */

.admin-dashboard .admin-statistics {
    gap: 17px;
    margin-top: 22px;
}

.admin-dashboard .admin-stat-card {
    position: relative;
    overflow: hidden;
    border: 1px solid transparent;
    border-radius: 16px;
    padding: 21px;
    box-shadow: 0 5px 18px rgba(30,50,90,.055);
    transition: .25s;
}

.admin-dashboard .admin-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(30,50,90,.11);
}

.admin-dashboard .stat-blue {
    background: linear-gradient(145deg,#edf3ff,#dce8ff);
    border-color: #d6e3ff;
    color: #244caa;
}

.admin-dashboard .stat-green {
    background: linear-gradient(145deg,#e7faf3,#d0f3e6);
    border-color: #c8ecdf;
    color: #087b5b;
}

.admin-dashboard .stat-orange {
    background: linear-gradient(145deg,#f0edff,#e2dcff);
    border-color: #e0d9ff;
    color: #6949c5;
}

.admin-dashboard .stat-purple {
    background: linear-gradient(145deg,#e5f8fc,#d2f0f7);
    border-color: #c8eaf1;
    color: #117e99;
}

.admin-dashboard .admin-stat-icon {
    width: 45px;
    height: 45px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 13px;
    background: rgba(255,255,255,.75);
    font-size: 19px;
}

.admin-dashboard .admin-stat-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
    opacity: .8;
}

.admin-dashboard .admin-stat-card h2 {
    font-size: 31px;
    font-weight: 850;
    margin: 17px 0 3px;
    color: inherit;
}

.admin-dashboard .admin-stat-card p {
    font-size: 13px;
    font-weight: 800;
    color: inherit;
}

.admin-dashboard .admin-stat-note {
    font-size: 10px;
    opacity: .75;
}

.admin-dashboard .admin-stat-card a {
    color: inherit;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
}

/* PANEL */

.admin-dashboard .admin-panel {
    background: #fff;
    border: 1px solid #e9eef8;
    border-radius: 17px;
    padding: 23px;
    box-shadow: 0 5px 20px rgba(30,50,90,.045);
    transition: .2s;
}

.admin-dashboard .admin-panel-heading h2 {
    color: #1e3153;
    font-size: 17px;
    font-weight: 850;
}

.admin-dashboard .admin-panel-heading p {
    color: #8b98ad;
    font-size: 11px;
}

.admin-dashboard .admin-panel-kicker {
    color: #4168d9;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: 1.3px;
}

.admin-dashboard .admin-heading-icon {
    width: 41px;
    height: 41px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #edf2ff;
    color: #4165dc;
}

/* GRAFIK */

.admin-dashboard .admin-chart {
    padding-top: 18px;
}

.admin-dashboard .admin-chart-track {
    background: #edf1fa;
    border-radius: 7px;
    overflow: hidden;
}

.admin-dashboard .admin-chart-bar {
    background: linear-gradient(180deg,#668cff,#345bd5);
    border-radius: 7px 7px 3px 3px;
    box-shadow: 0 3px 8px rgba(52,91,213,.17);
    transition: height .4s;
}

.admin-dashboard .admin-chart-column:nth-child(3n) .admin-chart-bar {
    background: linear-gradient(180deg,#9a83ee,#7455d5);
}

.admin-dashboard .admin-chart-column:nth-child(3n + 2) .admin-chart-bar {
    background: linear-gradient(180deg,#48c9b0,#159b88);
}

.admin-dashboard .admin-chart-month {
    color: #8390a6;
    font-weight: 700;
    font-size: 10px;
}

.admin-dashboard .admin-chart-value {
    color: #3457b5;
    font-weight: 800;
    font-size: 10px;
}

.admin-dashboard .admin-chart-footer {
    background: #f5f7ff;
    border-radius: 10px;
    padding: 11px 13px;
    color: #60739d;
}

/* RINGKASAN */

.admin-dashboard .admin-summary-item {
    border-bottom: 1px solid #edf0f7;
    padding: 14px 0;
}

.admin-dashboard .admin-summary-icon {
    width: 39px;
    height: 39px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.admin-dashboard .summary-orange {
    background: #fff0df;
    color: #d58b32;
}

.admin-dashboard .summary-green {
    background: #e2f8ef;
    color: #169b73;
}

.admin-dashboard .summary-blue {
    background: #e6edff;
    color: #4166db;
}

.admin-dashboard .admin-summary-item strong {
    color: #34445f;
}

.admin-dashboard .admin-summary-item span {
    color: #94a0b3;
}

.admin-dashboard .admin-summary-item b {
    color: #3159bd;
    background: #edf2ff;
    border-radius: 8px;
    padding: 6px 10px;
}

.admin-dashboard .admin-summary-footer {
    background: #f3f6ff;
    color: #7184ad;
    border-radius: 9px;
    padding: 11px;
}

/* PENCARIAN */

.admin-dashboard .admin-search {
    background: #f7f9fd;
    border: 1px solid #e8edf6;
    border-radius: 10px;
}

.admin-dashboard .admin-search i {
    color: #7790ca;
}

.admin-dashboard .admin-search input {
    color: #34445f;
}

.admin-dashboard .admin-search input::placeholder {
    color: #a0aabc;
}

/* TABEL AGENDA */

.admin-dashboard .admin-table thead th {
    background: #edf2ff;
    color: #4863a0;
    font-size: 10px;
    font-weight: 850;
    border-bottom: 1px solid #e0e8fa;
}

.admin-dashboard .admin-table tbody tr {
    transition: background .2s;
}

.admin-dashboard .admin-table tbody tr:hover {
    background: #f5f8ff;
}

.admin-dashboard .admin-agenda-name strong {
    color: #34445f;
}

.admin-dashboard .admin-agenda-name span {
    color: #9aa6b8;
}

.admin-dashboard .admin-date {
    color: #70809c;
    font-size: 11px;
}

.admin-dashboard .admin-date i {
    color: #6683d2;
}

/* STATUS */

.admin-dashboard .admin-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.admin-dashboard .status-selesai {
    background: #dff7ed;
    color: #12805c;
}

.admin-dashboard .status-direncanakan {
    background: #e6edff;
    color: #365cc4;
}

.admin-dashboard .status-berlangsung {
    background: #fff1d9;
    color: #b77a21;
}

.admin-dashboard .status-dibatalkan {
    background: #ffe7e9;
    color: #d04e5c;
}

.admin-dashboard .admin-text-link {
    color: #4165d9;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
}

.admin-dashboard .admin-empty {
    color: #8d9ab0;
}

/* AGENDA MENDATANG */

.admin-dashboard .admin-upcoming-item {
    border-bottom: 1px solid #edf0f7;
    padding: 14px 0;
}

.admin-dashboard .admin-upcoming-date {
    background: linear-gradient(145deg,#e9efff,#dce6ff);
    color: #365bc0;
    border: 1px solid #dce5ff;
    border-radius: 11px;
}

.admin-dashboard .admin-upcoming-date strong {
    font-size: 19px;
}

.admin-dashboard .admin-upcoming-info strong {
    color: #34445f;
}

.admin-dashboard .admin-upcoming-info span {
    color: #8c99ad;
}

.admin-dashboard .admin-upcoming-info span i {
    color: #6680c9;
}

.admin-dashboard .admin-calendar-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #edf2ff;
    color: #365bc0;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 11px;
    font-weight: 800;
    transition: .2s;
    text-decoration: none;
}

.admin-dashboard .admin-calendar-link:hover {
    background: #dfe8ff;
}

.admin-dashboard .admin-upcoming-empty {
    background: #f6f8fd;
    border-radius: 12px;
    padding: 24px 15px;
    color: #8b99b0;
}

/* AKSES CEPAT */

.admin-dashboard .admin-quick-panel {
    margin-top: 22px;
}

.admin-dashboard .admin-quick-grid {
    gap: 14px;
}

.admin-dashboard .admin-quick-item {
    position: relative;
    background: #f9faff;
    border: 1px solid #e9eef8;
    border-radius: 14px;
    padding: 17px;
    transition: .25s;
    text-decoration: none;
}

.admin-dashboard .admin-quick-item:hover {
    transform: translateY(-4px);
    background: #fff;
    border-color: #cbd8ff;
    box-shadow: 0 9px 20px rgba(55,86,160,.09);
}

.admin-dashboard .quick-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 18px;
    margin-bottom: 13px;
}

.admin-dashboard .quick-blue {
    background: #e4ecff;
    color: #3b63d5;
}

.admin-dashboard .quick-purple {
    background: #eee8ff;
    color: #7956d5;
}

.admin-dashboard .quick-orange {
    background: #fff0df;
    color: #d68b37;
}

.admin-dashboard .quick-green {
    background: #e1f7ed;
    color: #17946e;
}

.admin-dashboard .quick-cyan {
    background: #def5fa;
    color: #168da8;
}

.admin-dashboard .admin-quick-item strong {
    color: #34445f;
    font-size: 12px;
}

.admin-dashboard .admin-quick-item span {
    color: #97a2b5;
    font-size: 10px;
}

.admin-dashboard .quick-arrow {
    color: #9aa9c6;
}

/* RESPONSIVE */

@media(max-width: 700px) {
    .admin-dashboard .admin-welcome {
        padding: 24px 20px;
    }

    .admin-dashboard .admin-welcome h1 {
        font-size: 26px;
    }

    .admin-dashboard .admin-panel {
        padding: 17px;
    }
}
/* ================================
   AGENDA TERBARU
================================ */
.admin-agenda-panel {
    background: #ffffff !important;
    border: 1px solid #d5e2ff !important;
    border-radius: 18px !important;
    box-shadow: 0 8px 25px rgba(36, 79, 199, .09) !important;
    overflow: hidden;
}

.admin-agenda-panel h2,
.admin-agenda-panel .panel-title {
    color: #173477 !important;
}

.admin-agenda-panel thead th {
    background: linear-gradient(135deg, #244fc7, #416eff) !important;
    color: #ffffff !important;
    border: none !important;
    padding: 15px !important;
}

.admin-agenda-panel tbody tr:nth-child(even) {
    background: #f0f5ff !important;
}

.admin-agenda-panel tbody tr:nth-child(odd) {
    background: #ffffff !important;
}

.admin-agenda-panel tbody tr:hover {
    background: #e2ebff !important;
}

.admin-agenda-panel tbody td {
    color: #263b65 !important;
    border-bottom: 1px solid #e1e9fb !important;
}


/* ================================
   AGENDA MENDATANG
================================ */
.admin-upcoming-panel {
    background: linear-gradient(160deg, #ffffff, #f0f4ff) !important;
    border: 1px solid #d5e0ff !important;
    border-radius: 18px !important;
    box-shadow: 0 8px 25px rgba(36, 79, 199, .10) !important;
    overflow: hidden;
}

.admin-upcoming-panel h2,
.admin-upcoming-panel .panel-title {
    color: #173477 !important;
}

.admin-upcoming-panel .upcoming-item {
    background: linear-gradient(110deg, #edf3ff, #f5f1ff) !important;
    border: 1px solid #dce5ff !important;
    border-left: 4px solid #416eff !important;
    border-radius: 13px !important;
    margin-bottom: 12px !important;
    padding: 14px !important;
    transition: .25s ease;
}

.admin-upcoming-panel .upcoming-item:hover {
    background: linear-gradient(110deg, #dce8ff, #e9e1ff) !important;
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(65, 110, 255, .12);
}

.admin-upcoming-panel .upcoming-item h3 {
    color: #1b3470 !important;
}

.admin-upcoming-panel .upcoming-item p {
    color: #64748b !important;
}

.admin-upcoming-panel .upcoming-date {
    background: linear-gradient(135deg, #244fc7, #7654d8) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
}
</style>

<div class="admin-dashboard">

    <!-- HEADER DASHBOARD -->
    <section class="admin-welcome">
        <div class="admin-welcome-content">

            <span class="admin-eyebrow">
                <i class="fa-solid fa-house"></i>
                RUANG KERJA ADMIN
            </span>

            <h1>Dashboard</h1>

            <p>
                Pantau dan kelola seluruh kegiatan OSIS dengan lebih mudah.
            </p>

            <div class="admin-welcome-date">
                <i class="fa-regular fa-calendar"></i>
                <?= date('l, d F Y') ?>
            </div>

        </div>

        <div class="admin-welcome-action">
            <a href="<?= linkTo('agenda-admin&action=create') ?>" class="admin-main-button">
                <i class="fa-solid fa-plus"></i>
                Tambah Agenda
            </a>
        </div>

        <div class="admin-welcome-decoration">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="admin-statistics">

        <article class="admin-stat-card stat-blue">

            <div class="admin-stat-top">
                <div class="admin-stat-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <span class="admin-stat-label">Seluruh Data</span>
            </div>

            <h2><?= number_format($totalAgenda) ?></h2>
            <p>Total Agenda</p>

            <a href="<?= linkTo('agenda-admin') ?>">
                Lihat agenda <i class="fa-solid fa-arrow-right"></i>
            </a>

        </article>

        <article class="admin-stat-card stat-green">

            <div class="admin-stat-top">
                <div class="admin-stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <span class="admin-stat-label">Terlaksana</span>
            </div>

            <h2><?= number_format($totalSelesai) ?></h2>
            <p>Agenda Selesai</p>

            <span class="admin-stat-note">
                Kegiatan berstatus selesai
            </span>

        </article>

        <article class="admin-stat-card stat-orange">

            <div class="admin-stat-top">
                <div class="admin-stat-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <span class="admin-stat-label">Akan Datang</span>
            </div>

            <h2><?= number_format($totalMendatang) ?></h2>
            <p>Agenda Mendatang</p>

            <span class="admin-stat-note">
                Berdasarkan tanggal kegiatan
            </span>

        </article>

        <article class="admin-stat-card stat-purple">

            <div class="admin-stat-top">
                <div class="admin-stat-icon">
                    <i class="fa-solid fa-images"></i>
                </div>

                <span class="admin-stat-label">Arsip Kegiatan</span>
            </div>

            <h2><?= number_format($totalDokumentasi) ?></h2>
            <p>Dokumentasi</p>

            <a href="<?= linkTo('dokumentasi') ?>">
                Lihat dokumentasi <i class="fa-solid fa-arrow-right"></i>
            </a>

        </article>

    </section>

    <!-- RINGKASAN DAN GRAFIK -->
    <section class="admin-overview-grid">

        <!-- GRAFIK -->
        <article class="admin-panel admin-chart-panel">

            <div class="admin-panel-heading">

                <div>
                    <span class="admin-panel-kicker">STATISTIK TAHUNAN</span>
                    <h2>Aktivitas Kegiatan</h2>
                    <p>Jumlah agenda yang tercatat setiap bulan.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="fa-solid fa-chart-column"></i>
                </div>

            </div>

            <div class="admin-chart">

                <?php foreach ($namaBulan as $nomor => $bulan): ?>

                    <?php
                    $jumlah = $jumlahBulanan[$nomor];

                    $tinggi = $jumlah > 0
                        ? max(8, ($jumlah / $nilaiMaksimum) * 100)
                        : 3;
                    ?>

                    <div class="admin-chart-column">

                        <span class="admin-chart-value">
                            <?= $jumlah > 0 ? $jumlah : '' ?>
                        </span>

                        <div class="admin-chart-track">
                            <div
                                class="admin-chart-bar"
                                style="height: <?= $tinggi ?>%;"
                                title="<?= $jumlah ?> agenda"
                            ></div>
                        </div>

                        <span class="admin-chart-month">
                            <?= $bulan ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="admin-chart-footer">

                <span>
                    <i class="fa-solid fa-circle"></i>
                    Agenda tahun <?= date('Y') ?>
                </span>

                <strong>
                    <?= number_format(array_sum($jumlahBulanan)) ?> kegiatan
                </strong>

            </div>

        </article>

        <!-- RINGKASAN DATA -->
        <article class="admin-panel admin-summary-panel">

            <div class="admin-panel-heading">

                <div>
                    <span class="admin-panel-kicker">RINGKASAN DATA</span>
                    <h2>Data Pendukung</h2>
                    <p>Informasi data dalam aplikasi.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>

            </div>

            <div class="admin-summary-list">

                <div class="admin-summary-item">

                    <div class="admin-summary-icon summary-orange">
                        <i class="fa-solid fa-list"></i>
                    </div>

                    <div>
                        <strong>Kategori</strong>
                        <span>Jenis kegiatan OSIS</span>
                    </div>

                    <b><?= number_format($totalKategori) ?></b>

                </div>

                <div class="admin-summary-item">

                    <div class="admin-summary-icon summary-green">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div>
                        <strong>Lokasi</strong>
                        <span>Tempat kegiatan</span>
                    </div>

                    <b><?= number_format($totalLokasi) ?></b>

                </div>

                <div class="admin-summary-item">

                    <div class="admin-summary-icon summary-blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div>
                        <strong>Direncanakan</strong>
                        <span>Agenda berstatus direncanakan</span>
                    </div>

                    <b><?= number_format($totalDirencanakan) ?></b>

                </div>

            </div>

            <div class="admin-summary-footer">
                <i class="fa-solid fa-circle-info"></i>
                Data diperbarui otomatis saat dashboard dibuka.
            </div>

        </article>

    </section>

    <!-- AGENDA TERBARU DAN MENDATANG -->
    <section class="admin-content-grid">

        <!-- AGENDA TERBARU -->
        <article class="admin-panel admin-agenda-panel">

            <div class="admin-panel-heading">

                <div>
                    <span class="admin-panel-kicker">PEMANTAUAN KEGIATAN</span>
                    <h2>Agenda Terbaru</h2>
                    <p>Data agenda yang baru ditambahkan.</p>
                </div>

                <a href="<?= linkTo('agenda-admin') ?>" class="admin-text-link">
                    Lihat semua <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="admin-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="search"
                    id="cariAgenda"
                    placeholder="Cari nama agenda atau status..."
                    autocomplete="off"
                >
            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Nama Agenda</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="daftarAgenda">

                        <?php foreach ($agendaTerbaru as $item): ?>

                            <?php
                            $status = strtolower(trim($item['status'] ?? ''));

                            $statusClass = preg_replace(
                                '/[^a-z0-9_-]/',
                                '',
                                $status
                            );
                            ?>

                            <tr class="admin-agenda-row">

                                <td>
                                    <div class="admin-agenda-name">

                                        <strong>
                                            <?= h($item['namaagenda']) ?>
                                        </strong>

                                        <span>
                                            <?= h($item['namakategori'] ?? 'Tanpa kategori') ?>
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <span class="admin-date">
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= h($formatTanggal($item['tanggalmulai'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="admin-status status-<?= h($statusClass) ?>">
                                        <?= h(ucfirst($status ?: 'Belum ada status')) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($agendaTerbaru)): ?>

                            <tr>
                                <td colspan="3" class="admin-empty">

                                    <i class="fa-regular fa-calendar-xmark"></i>

                                    <strong>Belum ada agenda</strong>

                                    <span>
                                        Tambahkan agenda pertama OSIS.
                                    </span>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <div id="hasilPencarian" class="admin-no-result" style="display:none;">
                    Agenda yang kamu cari tidak ditemukan.
                </div>

            </div>

        </article>

        <!-- AGENDA MENDATANG -->
        <article class="admin-panel admin-upcoming-panel">

            <div class="admin-panel-heading">

                <div>
                    <span class="admin-panel-kicker">JADWAL OSIS</span>
                    <h2>Agenda Mendatang</h2>
                    <p>Kegiatan yang akan dilaksanakan.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>

            </div>

            <div class="admin-upcoming-list">

                <?php foreach ($agendaMendatang as $item): ?>

                    <div class="admin-upcoming-item">

                        <div class="admin-upcoming-date">

                            <strong>
                                <?= date('d', strtotime($item['tanggalmulai'])) ?>
                            </strong>

                            <span>
                                <?= date('M', strtotime($item['tanggalmulai'])) ?>
                            </span>

                        </div>

                        <div class="admin-upcoming-info">

                            <strong>
                                <?= h($item['namaagenda']) ?>
                            </strong>

                            <span>
                                <i class="fa-regular fa-clock"></i>

                                <?= h($formatWaktu($item['waktumulai'] ?? '')) ?>

                                <?php if (!empty($item['waktuselesai'])): ?>
                                    - <?= h($formatWaktu($item['waktuselesai'])) ?>
                                <?php endif; ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                <?= h($item['namalokasi'] ?? 'Lokasi belum ditentukan') ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($agendaMendatang)): ?>

                    <div class="admin-upcoming-empty">

                        <i class="fa-regular fa-calendar-check"></i>

                        <strong>Belum ada agenda mendatang</strong>

                        <span>
                            Jadwal kegiatan berikutnya akan muncul di sini.
                        </span>

                    </div>

                <?php endif; ?>

            </div>

            <a href="<?= linkTo('kalender') ?>" class="admin-calendar-link">
                Buka kalender kegiatan
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </article>

    </section>

    <!-- AKSES CEPAT ADMIN -->
    <section class="admin-panel admin-quick-panel">

        <div class="admin-panel-heading">

            <div>
                <span class="admin-panel-kicker">PENGELOLAAN APLIKASI</span>
                <h2>Akses Cepat</h2>
                <p>Pintasan untuk mengelola kebutuhan OSIS.</p>
            </div>

        </div>

        <div class="admin-quick-grid">

            <a href="<?= linkTo('agenda-admin&action=create') ?>" class="admin-quick-item">

                <div class="quick-icon quick-blue">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>

                <strong>Tambah Agenda</strong>
                <span>Buat kegiatan baru</span>

                <i class="fa-solid fa-arrow-up-right-from-square quick-arrow"></i>

            </a>

            <a href="<?= linkTo('agenda-admin') ?>" class="admin-quick-item">

                <div class="quick-icon quick-purple">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <strong>Kelola Agenda</strong>
                <span>Atur data kegiatan</span>

                <i class="fa-solid fa-arrow-up-right-from-square quick-arrow"></i>

            </a>

            <a href="<?= linkTo('dokumentasi') ?>" class="admin-quick-item">

                <div class="quick-icon quick-orange">
                    <i class="fa-solid fa-images"></i>
                </div>

                <strong>Dokumentasi</strong>
                <span>Kelola foto dan video</span>

                <i class="fa-solid fa-arrow-up-right-from-square quick-arrow"></i>

            </a>

            <a href="<?= linkTo('laporan') ?>" class="admin-quick-item">

                <div class="quick-icon quick-green">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <strong>Laporan</strong>
                <span>Lihat rekap kegiatan</span>

                <i class="fa-solid fa-arrow-up-right-from-square quick-arrow"></i>

            </a>

            <a href="<?= linkTo('kalender') ?>" class="admin-quick-item">

                <div class="quick-icon quick-cyan">
                    <i class="fa-solid fa-calendar-week"></i>
                </div>

                <strong>Kalender</strong>
                <span>Pantau jadwal kegiatan</span>

                <i class="fa-solid fa-arrow-up-right-from-square quick-arrow"></i>

            </a>

        </div>

    </section>

</div>

<!-- PENCARIAN AGENDA -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('cariAgenda');
    const rows = document.querySelectorAll('.admin-agenda-row');
    const hasil = document.getElementById('hasilPencarian');

    if (!input) return;

    input.addEventListener('input', function () {

        const keyword = input.value.toLowerCase().trim();
        let ditemukan = 0;

        rows.forEach(function (row) {

            const cocok = row.textContent.toLowerCase().includes(keyword);

            row.style.display = cocok ? '' : 'none';

            if (cocok) {
                ditemukan++;
            }

        });

        if (hasil) {
            hasil.style.display =
                rows.length > 0 && ditemukan === 0 ? 'block' : 'none';
        }

    });

});
</script>
