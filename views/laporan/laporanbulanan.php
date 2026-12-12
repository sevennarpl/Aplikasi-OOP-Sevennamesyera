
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

<section class="page-heading">
    <div>
        <span class="section-subtitle">LAPORAN KEGIATAN</span>
        <h1>Laporan Bulanan</h1>
        <p>Rekap kegiatan OSIS berdasarkan bulan dan tahun.</p>
    </div>
</section>

<!-- FILTER BULAN DAN TAHUN -->
<section class="report-filter">

    <div class="report-filter-heading">
        <div>
            <h3><i class="fa-solid fa-calendar-days"></i> Pilih Periode Laporan</h3>
            <p>Tentukan bulan dan tahun kegiatan yang ingin dilihat.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="report-filter-form">

        <input type="hidden" name="page" value="laporan">
        <input type="hidden" name="action" value="bulanan">

        <div class="report-filter-field">
            <label for="bulan">Bulan</label>
            <select name="bulan" id="bulan" required>
                <?php foreach ($namaBulan as $nomor => $nama): ?>
                    <option
                        value="<?= $nomor ?>"
                        <?= (int) $bulan === $nomor ? 'selected' : '' ?>>
                        <?= h($nama) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="report-filter-field">
            <label for="tahun">Tahun</label>
            <input
                type="number"
                name="tahun"
                id="tahun"
                min="2000"
                max="2100"
                value="<?= h($tahun) ?>"
                required>
        </div>

        <div class="report-filter-actions">
            <button type="submit" class="report-btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>
                Tampilkan
            </button>

            <a href="<?= linkTo('laporan') ?>&action=bulanan"
               class="report-btn-reset">
                Reset
            </a>
        </div>

    </form>

</section>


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
        <div class="report-stat-icon purple">
            <i class="fa-solid fa-images"></i>
        </div>
        <div>
            <span>Total Dokumentasi</span>
            <h2><?= number_format($totalDokumentasi) ?></h2>
        </div>
    </div>

</section>


<!-- TABEL LAPORAN -->
<section class="report-table-section">

    <div class="report-table-heading">
        <div>
            <h3>Rekap Kegiatan Bulanan</h3>
            <p>
                Periode:
                <strong>
                    <?= h($namaBulan[(int) $bulan]) ?>
                    <?= h($tahun) ?>
                </strong>
            </p>
        </div>

        <div class="report-filter-actions">
            <a
                href="<?= linkTo('laporan') ?>&action=cetak-bulanan&bulan=<?= (int) $bulan ?>&tahun=<?= h($tahun) ?>"
                target="_blank"
                class="report-btn-print">
                <i class="fa-solid fa-print"></i>
                Cetak Laporan
            </a>

            <a href="<?= linkTo('laporan') ?>" class="report-btn-reset">
                Kembali
            </a>
        </div>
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
                                <?= date('d-m-Y', strtotime($item['tanggalmulai'])) ?>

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
                                    - <?= date('H:i', strtotime($item['waktuselesai'])) ?>
                                <?php endif; ?>
                            </td>

                            <td><?= h($item['namauser'] ?? '-') ?></td>

                            <td>
                                <?= (int) $item['jumlahdokumentasi'] ?> File
                            </td>

                            <td>
                                <span class="report-status">
                                    <?= h($item['status']) ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="report-empty">
                            <i class="fa-regular fa-folder-open"></i>
                            <strong>Belum Ada Kegiatan</strong>
                            <p>Tidak ada kegiatan pada bulan ini.</p>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <div class="report-table-footer">
        Menampilkan <?= count($laporan) ?> kegiatan.
    </div>

</section>
