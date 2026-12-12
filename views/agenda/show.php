
<?php
$routeAgenda = Auth::isPetugas()
    ? 'agenda-petugas'
    : 'agenda-admin';

$urlKembali = linkTo($routeAgenda);

$urlEdit = linkTo(
    $routeAgenda . '&action=edit&id=' . (int) ($agenda['idagenda'] ?? 0)
);

$statusList = [
    'direncanakan' => 'Direncanakan',
    'berlangsung' => 'Sedang Berlangsung',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];

$status = $agenda['status'] ?? 'direncanakan';
$statusLabel = $statusList[$status] ?? ucfirst($status);

$statusClass = [
    'direncanakan' => 'planned',
    'berlangsung' => 'running',
    'selesai' => 'finished',
    'dibatalkan' => 'cancelled'
][$status] ?? 'planned';

$tanggalMulai = !empty($agenda['tanggalmulai'])
    ? date('d M Y', strtotime($agenda['tanggalmulai']))
    : '-';

$tanggalSelesai = !empty($agenda['tanggalselesai'])
    ? date('d M Y', strtotime($agenda['tanggalselesai']))
    : '-';

$waktuMulai = !empty($agenda['waktumulai'])
    ? date('H:i', strtotime($agenda['waktumulai']))
    : '-';

$waktuSelesai = !empty($agenda['waktuselesai'])
    ? date('H:i', strtotime($agenda['waktuselesai']))
    : '-';
?>

<style>
.agenda-detail-page {
    color: #202b45;
    padding-bottom: 30px;
}

.agenda-detail-page * {
    box-sizing: border-box;
}

/* HEADER */
.ad-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.ad-heading h1 {
    font-size: 25px;
    font-weight: 800;
    margin: 0;
    color: #202b45;
}

.ad-heading p {
    color: #8792a8;
    font-size: 13px;
    margin: 7px 0 0;
}

.ad-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: white;
    color: #53627d;
    border: 1px solid #e8ebf3;
    border-radius: 10px;
    padding: 11px 16px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.ad-back:hover {
    color: #5548d9;
    border-color: #c9c4ff;
    transform: translateY(-2px);
}

/* HERO */
.ad-hero {
    position: relative;
    overflow: hidden;
    border-radius: 17px;
    padding: 29px;
    color: white;
    background: linear-gradient(120deg, #354ce0 0%, #6654df 55%, #8a56dc 100%);
    box-shadow: 0 12px 30px rgba(83, 76, 213, .19);
    margin-bottom: 21px;
}

.ad-hero::before {
    content: "";
    position: absolute;
    width: 250px;
    height: 250px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    right: -55px;
    top: -120px;
}

.ad-hero::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
    right: 100px;
    bottom: -125px;
}

.ad-hero-content {
    position: relative;
    z-index: 1;
}

.ad-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    border: 1px solid rgba(255,255,255,.25);
    background: rgba(255,255,255,.13);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    margin-bottom: 16px;
}

.ad-hero h2 {
    font-size: 27px;
    line-height: 1.35;
    font-weight: 800;
    margin: 0 0 13px;
    max-width: 750px;
    overflow-wrap: anywhere;
}

.ad-hero-meta {
    display: flex;
    gap: 19px;
    flex-wrap: wrap;
    color: rgba(255,255,255,.85);
    font-size: 12px;
}

.ad-hero-meta span {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ad-hero-meta i {
    color: #d9d5ff;
}

/* GRID */
.ad-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 285px;
    gap: 20px;
    align-items: start;
}

.ad-main {
    display: flex;
    flex-direction: column;
    gap: 19px;
}

.ad-card {
    background: white;
    border: 1px solid #edf0f6;
    border-radius: 15px;
    padding: 23px;
    box-shadow: 0 4px 15px rgba(31, 45, 80, .025);
}

.ad-card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 21px;
}

.ad-heading-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 17px;
    flex-shrink: 0;
}

.ad-purple {
    background: #efedff;
    color: #6955dd;
}

.ad-blue {
    background: #e9f2ff;
    color: #3682e8;
}

.ad-orange {
    background: #fff2e6;
    color: #ec943b;
}

.ad-green {
    background: #e6f8ef;
    color: #25a66a;
}

.ad-card-heading h3 {
    font-size: 14px;
    color: #283550;
    font-weight: 800;
    margin: 0;
}

.ad-card-heading p {
    color: #9aa4b5;
    font-size: 11px;
    margin: 5px 0 0;
}

/* INFORMATION CARDS */
.ad-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.ad-info-box {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border-radius: 12px;
    background: #f9faff;
    border: 1px solid #edf0fa;
    min-width: 0;
    transition: .2s;
}

.ad-info-box:hover {
    border-color: #d9d5ff;
    transform: translateY(-2px);
}

.ad-info-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}

.ad-info-box small {
    display: block;
    color: #929cb0;
    font-size: 10px;
    font-weight: 700;
    margin: 2px 0 7px;
}

.ad-info-box strong {
    display: block;
    font-size: 12px;
    color: #34415d;
    font-weight: 800;
    overflow-wrap: anywhere;
}

/* SCHEDULE */
.ad-schedule {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.ad-schedule-box {
    padding: 17px;
    border-radius: 12px;
    background: linear-gradient(135deg, #f1f5ff, #f8f7ff);
    border: 1px solid #e9edff;
}

.ad-schedule-box.time {
    background: linear-gradient(135deg, #fff5eb, #fffaf5);
    border-color: #ffebd8;
}

.ad-schedule-box small {
    display: block;
    font-size: 10px;
    color: #8b97ad;
    font-weight: 700;
    margin-bottom: 9px;
}

.ad-schedule-box strong {
    display: block;
    color: #3c4d9a;
    font-size: 15px;
    font-weight: 800;
}

.ad-schedule-box.time strong {
    color: #d17c35;
}

/* DESCRIPTION */
.ad-description {
    background: #f8f9fd;
    border: 1px solid #edf0f6;
    border-radius: 12px;
    padding: 17px;
    color: #65718a;
    font-size: 12px;
    line-height: 1.9;
    white-space: normal;
    overflow-wrap: anywhere;
}

/* SIDEBAR */
.ad-sidebar {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.ad-side-card {
    background: white;
    border: 1px solid #edf0f6;
    border-radius: 15px;
    padding: 21px;
    box-shadow: 0 4px 15px rgba(31, 45, 80, .025);
}

.ad-side-title {
    color: #293650;
    font-size: 13px;
    font-weight: 800;
    margin: 0 0 17px;
}

.ad-status-panel {
    padding: 19px;
    border-radius: 13px;
    text-align: center;
    margin-bottom: 17px;
}

.ad-status-panel i {
    font-size: 26px;
    display: block;
    margin-bottom: 11px;
}

.ad-status-panel strong {
    font-size: 13px;
    font-weight: 800;
}

.ad-status-panel.planned {
    background: #fff7e6;
    color: #ca9028;
}

.ad-status-panel.running {
    background: #e9f9f0;
    color: #23975b;
}

.ad-status-panel.finished {
    background: #edf2ff;
    color: #4a67d5;
}

.ad-status-panel.cancelled {
    background: #fff0f0;
    color: #d45151;
}

.ad-edit-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px;
    border-radius: 10px;
    color: white;
    background: linear-gradient(110deg, #4056e8, #7655db);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 6px 14px rgba(79, 83, 213, .17);
    transition: .2s;
}

.ad-edit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 18px rgba(79, 83, 213, .25);
}

.ad-summary-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f1f6;
}

.ad-summary-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.ad-summary-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0efff;
    color: #7059db;
    font-size: 13px;
    flex-shrink: 0;
}

.ad-summary-item small {
    display: block;
    font-size: 10px;
    color: #98a2b4;
    margin-bottom: 5px;
}

.ad-summary-item strong {
    display: block;
    font-size: 11px;
    color: #3b4861;
    overflow-wrap: anywhere;
}

.ad-tip {
    border-radius: 13px;
    padding: 17px;
    background: linear-gradient(135deg, #eaf3ff, #f1edff);
    border: 1px solid #e4e9ff;
}

.ad-tip strong {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #5263c6;
    font-size: 11px;
    margin-bottom: 8px;
}

.ad-tip p {
    font-size: 10px;
    line-height: 1.8;
    color: #7884a7;
    margin: 0;
}

/* RESPONSIVE */
@media(max-width: 1000px) {
    .ad-layout {
        grid-template-columns: 1fr;
    }

    .ad-sidebar {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .ad-heading h1 {
        font-size: 21px;
    }

    .ad-back {
        width: 100%;
        justify-content: center;
    }

    .ad-hero {
        padding: 22px;
    }

    .ad-hero h2 {
        font-size: 21px;
    }

    .ad-card {
        padding: 17px;
    }

    .ad-info-grid,
    .ad-schedule {
        grid-template-columns: 1fr;
    }

    .ad-sidebar {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="agenda-detail-page">

    <div class="ad-top">
        <div class="ad-heading">
            <h1>Detail Agenda</h1>
            <p>Informasi lengkap kegiatan organisasi OSIS.</p>
        </div>

        <a href="<?= h($urlKembali) ?>" class="ad-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Agenda
        </a>
    </div>

    <!-- HERO -->
    <div class="ad-hero">
        <div class="ad-hero-content">

            <div class="ad-hero-label">
                <i class="fa-solid fa-calendar-check"></i>
                DETAIL KEGIATAN OSIS
            </div>

            <h2><?= h($agenda['namaagenda'] ?? '-') ?></h2>

            <div class="ad-hero-meta">
                <span>
                    <i class="fa-solid fa-tag"></i>
                    <?= h($agenda['namakategori'] ?? '-') ?>
                </span>

                <span>
                    <i class="fa-solid fa-location-dot"></i>
                    <?= h($agenda['namalokasi'] ?? '-') ?>
                </span>
            </div>

        </div>
    </div>

    <div class="ad-layout">

        <div class="ad-main">

            <!-- INFORMASI -->
            <div class="ad-card">

                <div class="ad-card-heading">
                    <div class="ad-heading-icon ad-purple">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h3>Informasi Kegiatan</h3>
                        <p>Identitas dan detail dasar agenda.</p>
                    </div>
                </div>

                <div class="ad-info-grid">

                    <div class="ad-info-box">
                        <div class="ad-info-icon ad-purple">
                            <i class="fa-solid fa-tag"></i>
                        </div>
                        <div>
                            <small>Kategori</small>
                            <strong><?= h($agenda['namakategori'] ?? '-') ?></strong>
                        </div>
                    </div>

                    <div class="ad-info-box">
                        <div class="ad-info-icon ad-blue">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <small>Lokasi</small>
                            <strong><?= h($agenda['namalokasi'] ?? '-') ?></strong>
                        </div>
                    </div>

                    <div class="ad-info-box">
                        <div class="ad-info-icon ad-orange">
                            <i class="fa-solid fa-hashtag"></i>
                        </div>
                        <div>
                            <small>ID Agenda</small>
                            <strong>#<?= h($agenda['idagenda'] ?? '-') ?></strong>
                        </div>
                    </div>

                    <div class="ad-info-box">
                        <div class="ad-info-icon ad-green">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div>
                            <small>Durasi</small>
                            <strong><?= h($agenda['durasi'] ?? '-') ?: '-' ?></strong>
                        </div>
                    </div>

                </div>

            </div>

            <!-- JADWAL -->
            <div class="ad-card">

                <div class="ad-card-heading">
                    <div class="ad-heading-icon ad-blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <h3>Jadwal Pelaksanaan</h3>
                        <p>Waktu pelaksanaan kegiatan OSIS.</p>
                    </div>
                </div>

                <div class="ad-schedule">

                    <div class="ad-schedule-box">
                        <small>
                            <i class="fa-solid fa-calendar-plus"></i>
                            TANGGAL MULAI
                        </small>
                        <strong><?= h($tanggalMulai) ?></strong>
                    </div>

                    <div class="ad-schedule-box">
                        <small>
                            <i class="fa-solid fa-calendar-check"></i>
                            TANGGAL SELESAI
                        </small>
                        <strong><?= h($tanggalSelesai) ?></strong>
                    </div>

                    <div class="ad-schedule-box time">
                        <small>
                            <i class="fa-solid fa-clock"></i>
                            WAKTU MULAI
                        </small>
                        <strong><?= h($waktuMulai) ?></strong>
                    </div>

                    <div class="ad-schedule-box time">
                        <small>
                            <i class="fa-solid fa-clock"></i>
                            WAKTU SELESAI
                        </small>
                        <strong><?= h($waktuSelesai) ?></strong>
                    </div>

                </div>

            </div>

            <!-- KETERANGAN -->
            <div class="ad-card">

                <div class="ad-card-heading">
                    <div class="ad-heading-icon ad-orange">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div>
                        <h3>Keterangan Kegiatan</h3>
                        <p>Catatan dan informasi tambahan agenda.</p>
                    </div>
                </div>

                <div class="ad-description">
                    <?php if (!empty($agenda['keterangan'])): ?>
                        <?= nl2br(h($agenda['keterangan'])) ?>
                    <?php else: ?>
                        <i>Belum ada keterangan tambahan untuk kegiatan ini.</i>
                    <?php endif; ?>
                </div>

            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="ad-sidebar">

            <div class="ad-side-card">

                <h3 class="ad-side-title">
                    <i class="fa-solid fa-chart-pie" style="color:#7059db;"></i>
                    Status Kegiatan
                </h3>

                <div class="ad-status-panel <?= h($statusClass) ?>">

                    <?php if ($status === 'selesai'): ?>
                        <i class="fa-solid fa-circle-check"></i>
                    <?php elseif ($status === 'berlangsung'): ?>
                        <i class="fa-solid fa-spinner"></i>
                    <?php elseif ($status === 'dibatalkan'): ?>
                        <i class="fa-solid fa-circle-xmark"></i>
                    <?php else: ?>
                        <i class="fa-solid fa-calendar-check"></i>
                    <?php endif; ?>

                    <strong><?= h($statusLabel) ?></strong>

                </div>

                <p class="ad-tip" style="margin:0 0 17px;">
                    <strong>
                        <i class="fa-solid fa-lightbulb"></i>
                        Informasi
                    </strong>
                    <span style="font-size:10px;line-height:1.7;color:#7884a7;">
                        Status ini menunjukkan kondisi kegiatan berdasarkan data agenda.
                    </span>
                </p>

                <a href="<?= h($urlEdit) ?>" class="ad-edit-btn">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit Agenda
                </a>

            </div>

            <div class="ad-side-card">

                <h3 class="ad-side-title">Ringkasan Agenda</h3>

                <div class="ad-summary-item">
                    <div class="ad-summary-icon">
                        <i class="fa-solid fa-hashtag"></i>
                    </div>
                    <div>
                        <small>Nomor Agenda</small>
                        <strong>#<?= h($agenda['idagenda'] ?? '-') ?></strong>
                    </div>
                </div>

                <div class="ad-summary-item">
                    <div class="ad-summary-icon" style="background:#e8f3ff;color:#3982d9;">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <small>Kategori</small>
                        <strong><?= h($agenda['namakategori'] ?? '-') ?></strong>
                    </div>
                </div>

                <div class="ad-summary-item">
                    <div class="ad-summary-icon" style="background:#e8f9ef;color:#299b62;">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <small>Lokasi</small>
                        <strong><?= h($agenda['namalokasi'] ?? '-') ?></strong>
                    </div>
                </div>

            </div>

            <div class="ad-tip">
                <strong>
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    Tips Pengelolaan
                </strong>
                <p>
                    Pastikan informasi agenda, jadwal, lokasi, dan status
                    selalu diperbarui agar data kegiatan OSIS tetap akurat.
                </p>
            </div>

        </div>

    </div>

</div>