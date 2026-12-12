
<?php
$notice = getNotice();
?>

<style>
/* =================================
   LAPORAN OSIS SMART - NEW DESIGN
================================= */

.report-page {
    width: 100%;
    color: #1e293b;
}

/* HEADER */
.report-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 28px 30px;
    margin-bottom: 24px;
    background: linear-gradient(120deg, #172554, #1d4ed8);
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(30, 64, 175, .15);
}

.report-heading h1 {
    margin: 0 0 8px;
    color: #ffffff;
    font-size: 25px;
    font-weight: 750;
}

.report-heading p {
    margin: 0;
    color: #dbeafe;
    font-size: 13px;
}

.report-eyebrow {
    display: inline-block;
    margin-bottom: 8px;
    color: #2563eb;
    font-size: 11px;
    font-weight: 750;
    letter-spacing: 1.2px;
}

.report-heading .report-eyebrow {
    color: #bfdbfe;
}

.report-heading-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 15px;
    background: rgba(255,255,255,.16);
    color: #ffffff;
    font-size: 25px;
}

/* ALERT */
.report-alert {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 10px;
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
    font-size: 13px;
}

/* STATISTIK */
.report-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.report-stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    padding: 21px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-bottom: 3px solid #2563eb;
    border-radius: 13px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, .05);
    transition: .2s ease;
}

.report-stat-card:nth-child(2) {
    border-bottom-color: #059669;
}

.report-stat-card:nth-child(3) {
    border-bottom-color: #ea580c;
}

.report-stat-card:nth-child(4) {
    border-bottom-color: #7c3aed;
}

.report-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, .09);
}

.report-stat-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 18px;
}

.report-stat-icon.blue {
    background: #dbeafe;
    color: #1d4ed8;
}

.report-stat-icon.green {
    background: #d1fae5;
    color: #047857;
}

.report-stat-icon.orange {
    background: #ffedd5;
    color: #c2410c;
}

.report-stat-icon.purple {
    background: #ede9fe;
    color: #6d28d9;
}

.report-stat-card span {
    display: block;
    margin-bottom: 5px;
    color: #64748b;
    font-size: 12px;
}

.report-stat-card h2 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    font-weight: 750;
}

/* SECTION */
.report-section {
    padding: 24px;
    margin-bottom: 24px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
}

.report-section-heading {
    margin-bottom: 20px;
}

.report-section-heading h3,
.report-table-heading h3 {
    margin: 0 0 6px;
    color: #172554;
    font-size: 17px;
    font-weight: 750;
}

.report-section-heading p,
.report-table-heading p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
}

/* PILIHAN LAPORAN */
.report-type-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.report-type-card {
    display: flex;
    flex-direction: column;
    min-height: 190px;
    padding: 21px;
    color: inherit;
    text-decoration: none;
    background: #ffffff;
    border: 1px solid #dbeafe;
    border-radius: 13px;
    transition: .2s ease;
}

.report-type-card:hover {
    transform: translateY(-4px);
    background: #eff6ff;
    border-color: #3b82f6;
    box-shadow: 0 8px 20px rgba(37, 99, 235, .12);
}

.report-type-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    border-radius: 12px;
    font-size: 19px;
}

.report-type-icon.blue {
    background: #dbeafe;
    color: #1d4ed8;
}

.report-type-icon.green {
    background: #d1fae5;
    color: #047857;
}

.report-type-icon.purple {
    background: #ede9fe;
    color: #6d28d9;
}

.report-type-content h4 {
    margin: 0 0 7px;
    color: #172554;
    font-size: 15px;
    font-weight: 750;
}

.report-type-content p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}

.report-type-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto;
    padding-top: 17px;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 750;
}

/* FILTER */
.report-filter-form {
    display: flex;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 15px;
}

.report-filter-field {
    flex: 1;
    min-width: 190px;
}

.report-filter-field label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.report-filter-field input {
    width: 100%;
    height: 43px;
    padding: 0 12px;
    color: #334155;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: .2s ease;
}

.report-filter-field input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

.report-filter-actions {
    display: flex;
    gap: 9px;
}

.report-btn-primary,
.report-btn-reset,
.report-btn-print {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 43px;
    padding: 0 17px;
    border: none;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.report-btn-primary {
    color: #ffffff;
    background: #2563eb;
    box-shadow: 0 3px 8px rgba(37, 99, 235, .18);
}

.report-btn-primary:hover {
    background: #1e40af;
}

.report-btn-reset {
    color: #334155;
    background: #e2e8f0;
}

.report-btn-reset:hover {
    background: #cbd5e1;
}

/* TABEL */
.report-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.report-btn-print {
    flex-shrink: 0;
    color: #ffffff;
    background: #172554;
}

.report-btn-print:hover {
    background: #1d4ed8;
}

.report-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #dbe3ef;
    border-radius: 11px;
}

.report-table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
    font-size: 12px;
}

.report-table thead {
    background: #dbeafe;
}

.report-table th {
    padding: 14px 12px;
    color: #1e3a8a;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
    border-bottom: 2px solid #93c5fd;
}

.report-table td {
    padding: 13px 12px;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}

.report-table tbody tr:nth-child(even) {
    background: #f8fbff;
}

.report-table tbody tr:hover {
    background: #eff6ff;
}

.report-table tbody tr:last-child td {
    border-bottom: none;
}

.report-table th:first-child,
.report-table td:first-child {
    text-align: center;
}

.report-number {
    color: #64748b !important;
}

.report-activity strong {
    color: #172554;
    font-weight: 700;
}

.report-table td small {
    display: inline-block;
    margin-top: 4px;
    color: #64748b;
    font-size: 10px;
}

.report-document-count {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #475569;
    white-space: nowrap;
}

.report-document-count i {
    color: #2563eb;
}

.report-status {
    display: inline-block;
    padding: 5px 10px;
    color: #1d4ed8;
    background: #dbeafe;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.report-empty {
    padding: 45px 15px !important;
    text-align: center !important;
}

.report-empty > i {
    display: block;
    margin-bottom: 12px;
    color: #64748b;
    font-size: 30px;
}

.report-empty strong {
    display: block;
    color: #172554;
    font-size: 14px;
}

.report-empty p {
    margin: 7px 0 0;
    color: #64748b;
    font-size: 12px;
}

.report-table-footer {
    display: flex;
    justify-content: flex-end;
    padding-top: 15px;
    color: #64748b;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .report-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .report-heading {
        padding: 21px;
    }

    .report-heading h1 {
        font-size: 21px;
    }

    .report-heading-icon {
        width: 45px;
        height: 45px;
        font-size: 19px;
    }

    .report-section {
        padding: 17px;
    }

    .report-type-grid {
        grid-template-columns: 1fr;
    }

    .report-filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .report-filter-field {
        width: 100%;
    }

    .report-filter-actions {
        width: 100%;
    }

    .report-filter-actions > * {
        flex: 1;
    }

    .report-table-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 420px) {
    .report-stat-grid {
        grid-template-columns: 1fr;
    }
}

/* CETAK */
@media print {
    body * {
        visibility: hidden;
    }

    .report-page,
    .report-page * {
        visibility: visible;
    }

    .report-page {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 10px;
    }

    .report-stat-grid,
    .report-type-grid,
    .report-filter,
    .report-btn-print,
    .report-table-footer,
    .report-heading-icon {
        display: none !important;
    }

    .report-heading {
        padding: 0 0 15px;
        margin-bottom: 15px;
        background: none;
        border-radius: 0;
        border-bottom: 2px solid #222;
        box-shadow: none;
    }

    .report-heading h1,
    .report-heading p,
    .report-heading .report-eyebrow {
        color: #000;
    }

    .report-section {
        padding: 0;
        border: none;
        box-shadow: none;
    }

    .report-table-wrapper {
        overflow: visible;
        border: none;
    }

    .report-table {
        min-width: 0;
        font-size: 9px;
    }

    .report-table th,
    .report-table td {
        padding: 6px 5px;
        color: #000;
        border: 1px solid #999;
    }

    .report-table thead {
        background: #e2e8f0 !important;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    @page {
        size: landscape;
        margin: 10mm;
    }
}
</style>

<?php
$notice = getNotice();
?>

<div class="report-page">

    <section class="report-heading">
        <div>
            <span class="report-eyebrow">PENGELOLAAN DATA</span>
            <h1>Laporan Kegiatan OSIS</h1>
            <p>Pantau, kelola, dan cetak rekap kegiatan OSIS dengan mudah.</p>
        </div>

        <div class="report-heading-icon">
            <i class="fa-solid fa-file-invoice"></i>
        </div>
    </section>

    <?php if ($notice): ?>
        <div class="report-alert">
            <?= h($notice['message']) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <section class="report-stat-grid">

        <div class="report-stat-card">
            <div class="report-stat-icon blue">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <span>Total Kegiatan</span>
                <h2><?= number_format($totalAgenda) ?></h2>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="report-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span>Kegiatan Selesai</span>
                <h2><?= number_format($totalSelesai) ?></h2>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="report-stat-icon orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <span>Direncanakan</span>
                <h2><?= number_format($totalDirencanakan) ?></h2>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="report-stat-icon purple">
                <i class="fa-solid fa-images"></i>
            </div>
            <div>
                <span>Total Dokumentasi</span>
                <h2><?= number_format($totalDokumentasi) ?></h2>
            </div>
        </div>

    </section>

    <!-- PILIHAN LAPORAN -->
    <section class="report-section">

        <div class="report-section-heading">
            <span class="report-eyebrow">JENIS LAPORAN</span>
            <h3>Pilih Periode Laporan</h3>
            <p>Tentukan jenis laporan kegiatan yang ingin kamu lihat.</p>
        </div>

        <div class="report-type-grid">

            <a href="<?= linkTo('laporan') ?>&action=harian"
               class="report-type-card">

                <div class="report-type-icon blue">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>

                <div class="report-type-content">
                    <h4>Laporan Harian</h4>
                    <p>Melihat kegiatan berdasarkan tanggal tertentu.</p>
                </div>

                <div class="report-type-link">
                    Buka laporan
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </a>

            <a href="<?= linkTo('laporan') ?>&action=bulanan"
               class="report-type-card">

                <div class="report-type-icon green">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <div class="report-type-content">
                    <h4>Laporan Bulanan</h4>
                    <p>Melihat rangkuman kegiatan berdasarkan bulan.</p>
                </div>

                <div class="report-type-link">
                    Buka laporan
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </a>

            <a href="<?= linkTo('laporan') ?>&action=tahunan"
               class="report-type-card">

                <div class="report-type-icon purple">
                    <i class="fa-solid fa-calendar"></i>
                </div>

                <div class="report-type-content">
                    <h4>Laporan Tahunan</h4>
                    <p>Melihat seluruh kegiatan berdasarkan tahun.</p>
                </div>

                <div class="report-type-link">
                    Buka laporan
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </a>

        </div>

    </section>

    <!-- FILTER -->
    <section class="report-section report-filter">

        <div class="report-section-heading">
            <span class="report-eyebrow">PENCARIAN DATA</span>
            <h3>Filter Rekap Kegiatan</h3>
            <p>Sesuaikan rentang tanggal untuk menampilkan data kegiatan.</p>
        </div>

        <form method="GET" action="index.php" class="report-filter-form">

            <input type="hidden" name="page" value="laporan">

            <div class="report-filter-field">
                <label for="dari">Dari Tanggal</label>
                <input
                    type="date"
                    name="dari"
                    id="dari"
                    value="<?= h($dari) ?>"
                >
            </div>

            <div class="report-filter-field">
                <label for="sampai">Sampai Tanggal</label>
                <input
                    type="date"
                    name="sampai"
                    id="sampai"
                    value="<?= h($sampai) ?>"
                >
            </div>

            <div class="report-filter-actions">
                <button type="submit" class="report-btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Tampilkan
                </button>

                <a href="<?= linkTo('laporan') ?>" class="report-btn-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>
            </div>

        </form>

    </section>

    <!-- REKAP KEGIATAN -->
    <section class="report-section report-table-section">

        <div class="report-table-heading">
            <div>
                <span class="report-eyebrow">DATA KEGIATAN</span>
                <h3>Rekap Keseluruhan Kegiatan OSIS</h3>
                <p>Daftar seluruh kegiatan berdasarkan periode yang dipilih.</p>
            </div>

            <button
                type="button"
                onclick="window.print()"
                class="report-btn-print"
            >
                <i class="fa-solid fa-print"></i>
                Cetak Rekap
            </button>
        </div>

        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Durasi</th>
                        <th>Petugas</th>
                        <th>Dokumentasi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($laporan)): ?>

                        <?php foreach ($laporan as $no => $item): ?>

                            <tr>
                                <td class="report-number">
                                    <?= $no + 1 ?>
                                </td>

                                <td class="report-activity">
                                    <strong>
                                        <?= h($item['namaagenda']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= h($item['namakategori'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= h($item['namalokasi'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= !empty($item['tanggalmulai'])
                                        ? date('d-m-Y', strtotime($item['tanggalmulai']))
                                        : '-' ?>

                                    <?php if (!empty($item['tanggalselesai'])): ?>
                                        <br>
                                        <small>
                                            s.d.
                                            <?= date('d-m-Y', strtotime($item['tanggalselesai'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= !empty($item['waktumulai'])
                                        ? date('H:i', strtotime($item['waktumulai']))
                                        : '-' ?>

                                    <?php if (!empty($item['waktuselesai'])): ?>
                                        -
                                        <?= date('H:i', strtotime($item['waktuselesai'])) ?>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= h($item['durasi'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= h($item['namauser'] ?? '-') ?>
                                </td>

                                <td>
                                    <span class="report-document-count">
                                        <i class="fa-solid fa-paperclip"></i>
                                        <?= (int) ($item['jumlahdokumentasi'] ?? 0) ?> File
                                    </span>
                                </td>

                                <td>
                                    <span class="report-status">
                                        <?= h($item['status'] ?? '-') ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="report-empty">
                                <i class="fa-regular fa-folder-open"></i>
                                <strong>Belum Ada Data Kegiatan</strong>
                                <p>Data kegiatan belum tersedia pada periode ini.</p>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="report-table-footer">
            <span>
                <i class="fa-solid fa-list"></i>
                Total <?= count($laporan) ?> kegiatan ditampilkan
            </span>
        </div>

    </section>

</div>
