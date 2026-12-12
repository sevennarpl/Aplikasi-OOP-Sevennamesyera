
<?php
$agenda = $agenda ?? [];
$hariIni = date('Y-m-d');

$daftarKategori = [];

foreach ($agenda as $item) {
    $kategori = trim($item['namakategori'] ?? '');

    if ($kategori !== '' && !in_array($kategori, $daftarKategori, true)) {
        $daftarKategori[] = $kategori;
    }
}

sort($daftarKategori);

function formatTanggalAgenda($tanggal): string
{
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    $timestamp = strtotime($tanggal);

    if (!$timestamp) {
        return '-';
    }

    return date('d', $timestamp) . ' ' .
        $bulan[(int) date('n', $timestamp)] . ' ' .
        date('Y', $timestamp);
}

function statusAgendaPublik(array $item, string $hariIni): string
{
    $status = strtolower(trim($item['status'] ?? ''));

    if ($status === 'dibatalkan') {
        return 'dibatalkan';
    }

    if ($status === 'selesai') {
        return 'selesai';
    }

    $mulai = $item['tanggalmulai'] ?? '';
    $selesai = $item['tanggalselesai'] ?: $mulai;

    if (!$mulai) {
        return 'akan-datang';
    }

    if ($selesai && $selesai < $hariIni) {
        return 'selesai';
    }

    if ($mulai > $hariIni) {
        return 'akan-datang';
    }

    return 'berlangsung';
}

$totalAgenda = count($agenda);
$totalAkanDatang = 0;
$totalBerlangsung = 0;
$totalSelesai = 0;

foreach ($agenda as $item) {
    $statusTampilan = statusAgendaPublik($item, $hariIni);

    if ($statusTampilan === 'akan-datang') {
        $totalAkanDatang++;
    } elseif ($statusTampilan === 'berlangsung') {
        $totalBerlangsung++;
    } elseif ($statusTampilan === 'selesai') {
        $totalSelesai++;
    }
}
?>

<style>
/* =========================================
   HALAMAN KEGIATAN PUBLIK
========================================= */

.public-agenda-page {
    background: #f7f8fc;
    color: #172554;
    min-height: 100vh;
    padding-bottom: 90px;
}

.public-agenda-page * {
    box-sizing: border-box;
}

.agenda-hero {
    position: relative;
    min-height: 390px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(110deg, rgba(15, 23, 62, .96), rgba(49, 46, 129, .88)),
        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1800&q=85') center/cover;
}

.agenda-hero::before {
    content: "";
    position: absolute;
    width: 420px;
    height: 420px;
    right: 8%;
    top: -190px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
}

.agenda-hero::after {
    content: "";
    position: absolute;
    width: 320px;
    height: 320px;
    right: 15%;
    bottom: -220px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
}

.agenda-hero-content {
    position: relative;
    z-index: 2;
    width: min(1150px, 90%);
    margin: auto;
    padding: 75px 0;
    color: white;
}

.agenda-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 15px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.10);
    color: #ddd6fe;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.agenda-hero h1 {
    max-width: 700px;
    margin: 23px 0 15px;
    font-size: clamp(38px, 6vw, 65px);
    line-height: 1.08;
    font-weight: 850;
    letter-spacing: -2px;
}

.agenda-hero h1 span {
    color: #a5b4fc;
}

.agenda-hero p {
    max-width: 570px;
    color: #dbeafe;
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

.agenda-hero-bottom {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    margin-top: 32px;
}

.agenda-hero-bottom span {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #e0e7ff;
    font-size: 13px;
    font-weight: 600;
}

/* STATISTIK */

.agenda-stats {
    width: min(1150px, 90%);
    margin: -45px auto 0;
    position: relative;
    z-index: 5;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.agenda-stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 22px;
    background: white;
    border: 1px solid #edf0f7;
    border-radius: 17px;
    box-shadow: 0 12px 35px rgba(15,23,42,.07);
}

.agenda-stat-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 19px;
}

.agenda-stat-card:nth-child(2) .agenda-stat-icon {
    background: #ecfdf5;
    color: #059669;
}

.agenda-stat-card:nth-child(3) .agenda-stat-icon {
    background: #fff7ed;
    color: #ea580c;
}

.agenda-stat-card:nth-child(4) .agenda-stat-icon {
    background: #f1f5f9;
    color: #64748b;
}

.agenda-stat-card strong {
    display: block;
    font-size: 23px;
    color: #172554;
    font-weight: 850;
}

.agenda-stat-card small {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 600;
}

/* KONTEN AGENDA */

.agenda-public-content {
    width: min(1150px, 90%);
    margin: 75px auto 0;
}

.agenda-public-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 30px;
}

.agenda-public-heading .eyebrow {
    color: #6366f1;
    font-size: 11px;
    font-weight: 850;
    letter-spacing: 2px;
}

.agenda-public-heading h2 {
    margin: 9px 0;
    color: #172554;
    font-size: clamp(26px, 4vw, 36px);
    font-weight: 850;
    letter-spacing: -1px;
}

.agenda-public-heading p {
    margin: 0;
    color: #8490a5;
    font-size: 14px;
    line-height: 1.7;
}

/* FILTER DAN PENCARIAN */

.agenda-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 17px;
    margin-bottom: 27px;
    background: white;
    border: 1px solid #e8ebf3;
    border-radius: 17px;
}

.agenda-search {
    position: relative;
    flex: 1;
    min-width: 220px;
}

.agenda-search i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.agenda-search input {
    width: 100%;
    height: 45px;
    padding: 0 15px 0 43px;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    outline: none;
    background: #f8fafc;
    color: #1e293b;
    font: inherit;
    font-size: 13px;
}

.agenda-search input:focus {
    border-color: #818cf8;
    background: white;
    box-shadow: 0 0 0 3px rgba(99,102,241,.10);
}

.agenda-filter-select {
    height: 45px;
    min-width: 155px;
    padding: 0 35px 0 13px;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    outline: none;
    background: #f8fafc;
    color: #475569;
    font: inherit;
    font-size: 13px;
    cursor: pointer;
}

.agenda-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 27px;
}

.agenda-tab {
    padding: 11px 17px;
    border: 1px solid #e2e8f0;
    border-radius: 30px;
    background: white;
    color: #64748b;
    font: inherit;
    font-size: 12px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s;
}

.agenda-tab:hover {
    border-color: #a5b4fc;
    color: #4f46e5;
}

.agenda-tab.active {
    background: #4f46e5;
    border-color: #4f46e5;
    color: white;
    box-shadow: 0 5px 14px rgba(79,70,229,.20);
}

/* GRID KARTU */

.agenda-public-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.agenda-public-card {
    min-width: 0;
    overflow: hidden;
    background: white;
    border: 1px solid #e9edf5;
    border-radius: 19px;
    box-shadow: 0 5px 20px rgba(15,23,42,.035);
    transition: .25s ease;
    display: flex;
    flex-direction: column;
}

.agenda-public-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 35px rgba(30,41,89,.10);
    border-color: #c7d2fe;
}

/* FOTO DOKUMENTASI */

.agenda-card-image {
    width: 100%;
    height: 205px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #eef2ff, #ddd6fe);
}

.agenda-card-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.agenda-public-card:hover .agenda-card-image img {
    transform: scale(1.06);
}

.agenda-card-image-empty {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #818cf8;
}

.agenda-card-image-empty i {
    font-size: 42px;
}

.agenda-card-image-empty span {
    font-size: 11px;
    font-weight: 750;
}

/* BAGIAN ATAS KARTU */

.agenda-card-top {
    position: relative;
    padding: 23px 23px 20px;
    background: linear-gradient(135deg, #eef2ff, #f5f3ff);
    min-height: 145px;
}

.agenda-card-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 11px;
    border-radius: 9px;
    background: rgba(255,255,255,.85);
    color: #4f46e5;
    font-size: 11px;
    font-weight: 800;
}

.agenda-card-date i {
    font-size: 13px;
}

.agenda-card-category {
    display: inline-block;
    margin-top: 17px;
    color: #6366f1;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 1.3px;
    text-transform: uppercase;
}

.agenda-card-status {
    position: absolute;
    top: 23px;
    right: 20px;
    padding: 7px 10px;
    border-radius: 20px;
    background: #ecfdf5;
    color: #047857;
    font-size: 10px;
    font-weight: 800;
}

.agenda-card-status.status-berlangsung {
    background: #fff7ed;
    color: #c2410c;
}

.agenda-card-status.status-selesai {
    background: #f1f5f9;
    color: #64748b;
}

.agenda-card-status.status-dibatalkan {
    background: #fef2f2;
    color: #dc2626;
}

/* ISI KARTU */

.agenda-card-body {
    flex: 1;
    padding: 21px 23px 23px;
    display: flex;
    flex-direction: column;
}

.agenda-card-body h3 {
    margin: 0 0 12px;
    color: #172554;
    font-size: 19px;
    line-height: 1.4;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.agenda-card-description {
    color: #8490a5;
    font-size: 12px;
    line-height: 1.8;
    margin: 0 0 19px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.agenda-card-meta {
    display: grid;
    gap: 12px;
    padding: 15px 0;
    margin-top: auto;
    border-top: 1px solid #f1f3f8;
}

.agenda-card-meta span {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #64748b;
    font-size: 12px;
}

.agenda-card-meta i {
    width: 17px;
    color: #818cf8;
    text-align: center;
}

.agenda-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding-top: 17px;
    border-top: 1px solid #f1f3f8;
}

.agenda-card-footer small {
    color: #94a3b8;
    font-size: 11px;
}

.agenda-detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 9px;
    background: #eef2ff;
    color: #4f46e5;
    text-decoration: none;
    font-size: 11px;
    font-weight: 800;
    transition: .2s;
}

.agenda-detail-btn:hover {
    background: #4f46e5;
    color: white;
}

/* EMPTY STATE */

.agenda-empty {
    grid-column: 1 / -1;
    padding: 65px 20px;
    text-align: center;
    background: white;
    border: 1px dashed #cbd5e1;
    border-radius: 18px;
}

.agenda-empty-icon {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    margin: 0 auto 18px;
    border-radius: 20px;
    background: #eef2ff;
    color: #6366f1;
    font-size: 25px;
}

.agenda-empty h3 {
    margin: 0 0 8px;
    color: #1e293b;
    font-size: 18px;
}

.agenda-empty p {
    margin: 0;
    color: #94a3b8;
    font-size: 13px;
}

.agenda-no-result {
    display: none;
    padding: 45px 20px;
    text-align: center;
    color: #94a3b8;
}

.agenda-no-result i {
    display: block;
    margin-bottom: 14px;
    font-size: 30px;
}

.agenda-no-result h3 {
    color: #334155;
    font-size: 17px;
}

/* RESPONSIVE */

@media(max-width: 1000px) {
    .agenda-public-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .agenda-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .agenda-hero {
        min-height: 350px;
    }

    .agenda-hero-content {
        padding: 65px 0;
    }

    .agenda-hero h1 {
        letter-spacing: -1px;
    }

    .agenda-hero p {
        font-size: 14px;
    }

    .agenda-hero-bottom {
        gap: 13px;
        flex-direction: column;
    }

    .agenda-stats {
        margin-top: -25px;
        gap: 10px;
    }

    .agenda-stat-card {
        padding: 14px;
        gap: 10px;
    }

    .agenda-stat-icon {
        width: 38px;
        height: 38px;
        font-size: 15px;
    }

    .agenda-stat-card strong {
        font-size: 19px;
    }

    .agenda-stat-card small {
        font-size: 10px;
    }

    .agenda-public-content {
        margin-top: 55px;
    }

    .agenda-public-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .agenda-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .agenda-search {
        min-width: 100%;
    }

    .agenda-filter-select {
        width: 100%;
    }

    .agenda-tabs {
        gap: 7px;
    }

    .agenda-tab {
        padding: 9px 12px;
        font-size: 11px;
    }

    .agenda-public-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .agenda-card-top {
        min-height: 135px;
    }

    .agenda-card-image {
        height: 220px;
    }
}
</style>

<div class="public-agenda-page">

    <!-- HERO -->
    <section class="agenda-hero">
        <div class="agenda-hero-content">

            <span class="agenda-hero-label">
                <i class="fa-solid fa-calendar-days"></i>
                KALENDER KEGIATAN OSIS SMART
            </span>

            <h1>
                Setiap Kegiatan,
                <br>
                Punya <span>Cerita.</span>
            </h1>

            <p>
                Temukan berbagai kegiatan, program, dan agenda OSIS.
                Mari ikut berpartisipasi dan menjadi bagian dari setiap
                langkah positif di lingkungan sekolah.
            </p>

            <div class="agenda-hero-bottom">
                <span>
                    <i class="fa-solid fa-calendar-check"></i>
                    Jadwal kegiatan terbaru
                </span>

                <span>
                    <i class="fa-solid fa-users"></i>
                    Ruang untuk berkarya bersama
                </span>
            </div>

        </div>
    </section>

    <!-- STATISTIK -->
    <section class="agenda-stats">

        <div class="agenda-stat-card">
            <div class="agenda-stat-icon">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div>
                <strong><?= $totalAgenda ?></strong>
                <small>Total Kegiatan</small>
            </div>
        </div>

        <div class="agenda-stat-card">
            <div class="agenda-stat-icon">
                <i class="fa-solid fa-calendar-plus"></i>
            </div>
            <div>
                <strong><?= $totalAkanDatang ?></strong>
                <small>Akan Datang</small>
            </div>
        </div>

        <div class="agenda-stat-card">
            <div class="agenda-stat-icon">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <strong><?= $totalBerlangsung ?></strong>
                <small>Berlangsung</small>
            </div>
        </div>

        <div class="agenda-stat-card">
            <div class="agenda-stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <strong><?= $totalSelesai ?></strong>
                <small>Selesai</small>
            </div>
        </div>

    </section>

    <!-- DAFTAR AGENDA -->
    <section class="agenda-public-content">

        <div class="agenda-public-heading">
            <div>
                <span class="eyebrow">JELAJAHI PROGRAM KAMI</span>
                <h2>Agenda Kegiatan</h2>
                <p>
                    Temukan kegiatan yang sedang berlangsung maupun
                    yang akan datang.
                </p>
            </div>
        </div>

        <!-- PENCARIAN DAN FILTER -->
        <div class="agenda-toolbar">

            <div class="agenda-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="agendaSearch"
                    placeholder="Cari nama kegiatan..."
                    autocomplete="off"
                >
            </div>

            <select id="agendaCategory" class="agenda-filter-select">
                <option value="">Semua Kategori</option>

                <?php foreach ($daftarKategori as $kategori): ?>
                    <option value="<?= h(strtolower($kategori)) ?>">
                        <?= h($kategori) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="agendaStatus" class="agenda-filter-select">
                <option value="">Semua Status</option>
                <option value="akan-datang">Akan Datang</option>
                <option value="berlangsung">Berlangsung</option>
                <option value="selesai">Selesai</option>
                <option value="dibatalkan">Dibatalkan</option>
            </select>

        </div>

        <!-- TAB FILTER -->
        <div class="agenda-tabs">

            <button type="button" class="agenda-tab active" data-filter="semua">
                Semua Kegiatan
            </button>

            <button type="button" class="agenda-tab" data-filter="akan-datang">
                Akan Datang
            </button>

            <button type="button" class="agenda-tab" data-filter="berlangsung">
                Berlangsung
            </button>

            <button type="button" class="agenda-tab" data-filter="selesai">
                Selesai
            </button>

        </div>

        <!-- KARTU AGENDA -->
        <div class="agenda-public-grid" id="agendaGrid">

            <?php if (!empty($agenda)): ?>

                <?php foreach ($agenda as $item): ?>

                    <?php
                    $id = (int) ($item['idagenda'] ?? 0);

                    $nama = $item['namaagenda'] ?? 'Kegiatan OSIS';
                    $kategori = $item['namakategori'] ?? 'Umum';
                    $lokasi = $item['namalokasi'] ?? 'Lokasi belum ditentukan';
                    $tanggalMulai = $item['tanggalmulai'] ?? '';
                    $tanggalSelesai = $item['tanggalselesai'] ?? '';
                    $waktu = $item['waktumulai'] ?? '';
                    $keterangan = $item['keterangan'] ?? '';

                    // Mengambil foto dokumentasi kegiatan
                    $foto = $item['fotodokumentasi'] ?? '';

                    $fotoUrl = !empty($foto)
                        ? 'storage/uploads/dokumentasi/' . rawurlencode(basename($foto))
                        : '';

                    $status = statusAgendaPublik($item, $hariIni);

                    $labelStatus = [
                        'akan-datang' => 'Akan Datang',
                        'berlangsung' => 'Berlangsung',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan'
                    ];

                    $tanggalLabel = formatTanggalAgenda($tanggalMulai);

                    if ($tanggalSelesai && $tanggalSelesai !== $tanggalMulai) {
                        $tanggalLabel .= ' - ' . formatTanggalAgenda($tanggalSelesai);
                    }

                    $searchText = strtolower(
                        $nama . ' ' .
                        $kategori . ' ' .
                        $lokasi . ' ' .
                        $keterangan
                    );
                    ?>

                    <article
                        class="agenda-public-card"
                        data-search="<?= h($searchText) ?>"
                        data-category="<?= h(strtolower($kategori)) ?>"
                        data-status="<?= h($status) ?>"
                    >

                        <!-- FOTO DOKUMENTASI -->
                        <div class="agenda-card-image">

                            <?php if (!empty($fotoUrl)): ?>

                                <img
                                    src="<?= h($fotoUrl) ?>"
                                    alt="<?= h($nama) ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="agenda-card-image-empty">
                                    <i class="fa-regular fa-images"></i>
                                    <span>Belum Ada Foto Dokumentasi</span>
                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="agenda-card-top">

                            <div class="agenda-card-date">
                                <i class="fa-regular fa-calendar"></i>
                                <?= h($tanggalLabel) ?>
                            </div>

                            <span class="agenda-card-status status-<?= h($status) ?>">
                                <?= h($labelStatus[$status] ?? 'Agenda') ?>
                            </span>

                            <span class="agenda-card-category">
                                <?= h($kategori) ?>
                            </span>

                        </div>

                        <div class="agenda-card-body">

                            <h3><?= h($nama) ?></h3>

                            <p class="agenda-card-description">
                                <?= h($keterangan ?: 'Mari ikut berpartisipasi dalam kegiatan OSIS ini dan menjadi bagian dari pengalaman yang berkesan.') ?>
                            </p>

                            <div class="agenda-card-meta">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    <?= h($waktu ?: 'Waktu belum ditentukan') ?>
                                </span>

                                <span>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?= h($lokasi) ?>
                                </span>

                            </div>

                            <div class="agenda-card-footer">

                                <small>
                                    <i class="fa-solid fa-star"></i>
                                    OSIS SMART
                                </small>

                                <a
                                    href="<?= h(linkTo('detailagenda')) ?>&id=<?= $id ?>"
                                    class="agenda-detail-btn"
                                >
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="agenda-empty">
                    <div class="agenda-empty-icon">
                        <i class="fa-regular fa-calendar-xmark"></i>
                    </div>

                    <h3>Belum Ada Kegiatan</h3>

                    <p>
                        Agenda kegiatan OSIS akan ditampilkan di halaman ini.
                        Silakan kunjungi kembali nanti.
                    </p>
                </div>

            <?php endif; ?>

        </div>

        <div class="agenda-no-result" id="agendaNoResult">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h3>Kegiatan Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('agendaSearch');
    const categorySelect = document.getElementById('agendaCategory');
    const statusSelect = document.getElementById('agendaStatus');
    const cards = document.querySelectorAll('.agenda-public-card');
    const tabs = document.querySelectorAll('.agenda-tab');
    const noResult = document.getElementById('agendaNoResult');

    let activeTab = 'semua';

    function filterAgenda() {

        const keyword = searchInput.value.toLowerCase().trim();
        const category = categorySelect.value;
        const selectedStatus = statusSelect.value;

        let visibleCount = 0;

        cards.forEach(function (card) {

            const searchText = card.dataset.search || '';
            const cardCategory = card.dataset.category || '';
            const cardStatus = card.dataset.status || '';

            const matchKeyword = searchText.includes(keyword);

            const matchCategory =
                category === '' || cardCategory === category;

            const matchStatus =
                selectedStatus === '' || cardStatus === selectedStatus;

            const matchTab =
                activeTab === 'semua' || cardStatus === activeTab;

            const visible =
                matchKeyword &&
                matchCategory &&
                matchStatus &&
                matchTab;

            card.style.display = visible ? 'flex' : 'none';

            if (visible) {
                visibleCount++;
            }

        });

        if (noResult) {
            noResult.style.display =
                cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        }
    }

    searchInput.addEventListener('input', filterAgenda);
    categorySelect.addEventListener('change', filterAgenda);
    statusSelect.addEventListener('change', filterAgenda);

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            activeTab = this.dataset.filter;

            statusSelect.value = '';

            filterAgenda();

        });

    });

});
</script>
