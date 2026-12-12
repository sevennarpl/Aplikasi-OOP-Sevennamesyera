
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

$tahun = $tahun ?? date('Y');
$laporan = $laporan ?? [];
$totalDokumentasi = (int) ($totalDokumentasi ?? 0);

if (!is_array($laporan)) {
    $laporan = [];
}

$formatTanggal = function ($tanggal) {
    if (empty($tanggal)) {
        return '-';
    }

    $timestamp = strtotime($tanggal);

    return $timestamp !== false
        ? date('d-m-Y', $timestamp)
        : '-';
};

$formatWaktu = function ($waktu) {
    if (empty($waktu)) {
        return '-';
    }

    $timestamp = strtotime($waktu);

    return $timestamp !== false
        ? date('H:i', $timestamp)
        : '-';
};

$totalKegiatan = count($laporan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Tahunan OSIS - <?= h($tahun) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            color: #111827;
            background: #fff;
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        .print-container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
        }

        .print-header {
            padding-bottom: 17px;
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 3px double #111;
        }

        .print-header h1 {
            margin: 0 0 7px;
            font-size: 21px;
            text-transform: uppercase;
        }

        .print-header p {
            margin: 4px 0;
            font-size: 12px;
        }

        .print-title {
            margin: 20px 0;
            text-align: center;
        }

        .print-title h2 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .print-title p {
            margin: 0;
            font-size: 12px;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 17px;
        }

        .summary-item {
            flex: 1;
            padding: 12px;
            border: 1px solid #777;
            text-align: center;
        }

        .summary-item span {
            display: block;
            margin-bottom: 5px;
        }

        .summary-item strong {
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        th,
        td {
            padding: 7px 5px;
            border: 1px solid #555;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #e5e7eb !important;
            color: #111827;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            display: flex;
            justify-content: flex-end;
            margin-top: 45px;
        }

        .signature-box {
            width: 220px;
            text-align: center;
            line-height: 1.7;
        }

        .signature-space {
            height: 65px;
        }

        .print-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 25px 0;
        }

        .print-actions button,
        .print-actions a {
            padding: 10px 17px;
            color: white;
            background: #312e81;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .print-actions a {
            background: #64748b;
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-container {
                max-width: none;
            }

            .print-actions {
                display: none !important;
            }

            tr {
                page-break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }
        }
    </style>
</head>

<body>

<div class="print-container">

    <header class="print-header">
        <h1>OSIS SMART</h1>
        <p>SISTEM INFORMASI KEGIATAN ORGANISASI SISWA INTRA SEKOLAH</p>
        <p>LAPORAN REKAPITULASI KEGIATAN</p>
    </header>

    <section class="print-title">
        <h2>LAPORAN KEGIATAN TAHUNAN</h2>
        <p>Tahun: <?= h($tahun) ?></p>
    </section>

    <section class="summary">
        <div class="summary-item">
            <span>Total Kegiatan</span>
            <strong><?= number_format($totalKegiatan, 0, ',', '.') ?></strong>
        </div>

        <div class="summary-item">
            <span>Total Dokumentasi</span>
            <strong><?= number_format($totalDokumentasi, 0, ',', '.') ?></strong>
        </div>
    </section>

    <table>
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
                        <td class="text-center">
                            <?= $no + 1 ?>
                        </td>

                        <td>
                            <?= h($item['namaagenda'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($item['namakategori'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($item['namalokasi'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($formatTanggal($item['tanggalmulai'] ?? null)) ?>

                            <?php if (!empty($item['tanggalselesai'])): ?>
                                <br>
                                s.d.
                                <?= h($formatTanggal($item['tanggalselesai'])) ?>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?= h($formatWaktu($item['waktumulai'] ?? null)) ?>

                            <?php if (!empty($item['waktuselesai'])): ?>
                                -
                                <?= h($formatWaktu($item['waktuselesai'])) ?>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?= h($item['durasi'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($item['namauser'] ?? '-') ?>
                        </td>

                        <td class="text-center">
                            <?= (int) ($item['jumlahdokumentasi'] ?? 0) ?> File
                        </td>

                        <td class="text-center">
                            <?= h($item['status'] ?? '-') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10" class="text-center">
                        Tidak ada data kegiatan pada tahun <?= h($tahun) ?>.
                    </td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

    <section class="signature">
        <div class="signature-box">
            <p>Mengetahui,</p>
            <p>Pengurus OSIS</p>

            <div class="signature-space"></div>

            <strong>( .................................... )</strong>
        </div>
    </section>

    <div class="print-actions">
        <button type="button" onclick="window.print()">
            Cetak Laporan
        </button>

        <a href="<?= h(linkTo('laporan') . '&action=tahunan&tahun=' . urlencode((string) $tahun)) ?>">
            Kembali
        </a>
    </div>

</div>

</body>
</html>
