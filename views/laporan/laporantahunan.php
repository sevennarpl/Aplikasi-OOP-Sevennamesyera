
<?php
$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
?>

<style>
.year-report {
    color: #1e293b;
}

.year-heading {
    padding: 25px 28px;
    margin-bottom: 22px;
    color: white;
    background: linear-gradient(120deg, #312e81, #7c3aed);
    border-radius: 15px;
}

.year-heading h1 {
    margin: 0 0 7px;
    font-size: 24px;
}

.year-heading p {
    margin: 0;
    color: #ede9fe;
    font-size: 13px;
}

.year-panel {
    padding: 23px;
    margin-bottom: 22px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(15,23,42,.04);
}

.year-filter {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 12px;
}

.year-filter label {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.year-filter input {
    width: 180px;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
}

.year-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    padding: 0 17px;
    color: white;
    background: #6d28d9;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.year-button:hover {
    background: #5b21b6;
}

.year-reset {
    color: #334155;
    background: #e2e8f0;
}

.year-reset:hover {
    background: #cbd5e1;
}

.year-stat-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.year-stat {
    padding: 20px;
    background: white;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #7c3aed;
    border-radius: 12px;
}

.year-stat span {
    display: block;
    margin-bottom: 7px;
    color: #64748b;
    font-size: 12px;
}

.year-stat strong {
    color: #312e81;
    font-size: 25px;
}

.year-table-title {
    margin-bottom: 18px;
}

.year-table-title h3 {
    margin: 0 0 6px;
    color: #312e81;
    font-size: 17px;
}

.year-table-title p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
}

.year-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.year-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
    font-size: 12px;
}

.year-table th {
    padding: 13px 11px;
    color: #4c1d95;
    background: #ede9fe;
    text-align: left;
    white-space: nowrap;
    border-bottom: 2px solid #c4b5fd;
}

.year-table td {
    padding: 12px 11px;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}

.year-table tbody tr:nth-child(even) {
    background: #faf9ff;
}

.year-table tbody tr:hover {
    background: #f5f3ff;
}

.year-status {
    display: inline-block;
    padding: 5px 9px;
    color: #6d28d9;
    background: #ede9fe;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.year-empty {
    padding: 40px 15px !important;
    text-align: center;
}

.year-empty i {
    display: block;
    margin-bottom: 10px;
    font-size: 28px;
    color: #94a3b8;
}

.year-empty strong {
    display: block;
    color: #312e81;
}

.year-empty p {
    margin: 6px 0 0;
    color: #64748b;
}

.year-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 17px;
    flex-wrap: wrap;
}

.year-back {
    color: #475569;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

@media (max-width: 650px) {
    .year-stat-grid {
        grid-template-columns: 1fr;
    }

    .year-panel {
        padding: 16px;
    }

    .year-filter {
        align-items: stretch;
        flex-direction: column;
    }

    .year-filter input {
        width: 100%;
    }
}
</style>

<div class="year-report">

    <section class="year-heading">
        <span style="font-size:11px;letter-spacing:1px;color:#ddd6fe;">
            LAPORAN TAHUNAN
        </span>
        <h1>
            <i class="fa-solid fa-calendar"></i>
            Laporan Kegiatan Tahunan
        </h1>
        <p>Rekap seluruh kegiatan OSIS berdasarkan tahun.</p>
    </section>

    <section class="year-panel">
        <form method="GET" action="index.php" class="year-filter">
            <input type="hidden" name="page" value="laporan">
            <input type="hidden" name="action" value="tahunan">

            <div>
                <label for="tahun">Pilih Tahun</label>
                <input
                    type="number"
                    name="tahun"
                    id="tahun"
                    min="2000"
                    max="2100"
                    value="<?= h($tahun) ?>"
                    required
                >
            </div>

            <button type="submit" class="year-button">
                <i class="fa-solid fa-filter"></i>
                Tampilkan
            </button>

            <a href="<?= linkTo('laporan') ?>&action=tahunan"
               class="year-button year-reset">
                <i class="fa-solid fa-rotate-left"></i>
                Reset
            </a>
        </form>
    </section>

    <section class="year-stat-grid">
        <div class="year-stat">
            <span>Total Kegiatan Tahun <?= h($tahun) ?></span>
            <strong><?= number_format(count($laporan)) ?></strong>
        </div>

        <div class="year-stat">
            <span>Total Dokumentasi</span>
            <strong><?= number_format($totalDokumentasi) ?></strong>
        </div>
    </section>

    <section class="year-panel">

        <div class="year-table-title">
            <h3>Rekap Kegiatan Tahun <?= h($tahun) ?></h3>
            <p>Daftar kegiatan OSIS selama satu tahun.</p>
        </div>

        <div class="year-table-wrapper">
            <table class="year-table">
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
                                <td><?= $no + 1 ?></td>

                                <td>
                                    <strong><?= h($item['namaagenda']) ?></strong>
                                </td>

                                <td><?= h($item['namakategori'] ?? '-') ?></td>

                                <td><?= h($item['namalokasi'] ?? '-') ?></td>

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

                                <td><?= h($item['durasi'] ?? '-') ?></td>

                                <td><?= h($item['namauser'] ?? '-') ?></td>

                                <td>
                                    <?= (int) ($item['jumlahdokumentasi'] ?? 0) ?>
                                    File
                                </td>

                                <td>
                                    <span class="year-status">
                                        <?= h($item['status'] ?? '-') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="year-empty">
                                <i class="fa-regular fa-folder-open"></i>
                                <strong>Belum Ada Data Kegiatan</strong>
                                <p>Tidak ada kegiatan pada tahun <?= h($tahun) ?>.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="year-actions">
            <a href="<?= linkTo('laporan') ?>" class="year-back">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Laporan
            </a>

            <a
                href="<?= linkTo('laporan') ?>&action=cetak-tahunan&tahun=<?= h($tahun) ?>"
                target="_blank"
                class="year-button"
            >
                <i class="fa-solid fa-print"></i>
                Cetak Laporan
            </a>
        </div>

    </section>

</div>
