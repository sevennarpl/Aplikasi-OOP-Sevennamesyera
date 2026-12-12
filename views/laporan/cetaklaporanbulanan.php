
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Bulanan - OSIS SMART</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 25px;
            font-size: 12px;
        }

        .print-actions {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .print-actions button,
        .print-actions a {
            padding: 9px 16px;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .print-actions a {
            background: #64748b;
        }

        .report-header {
            text-align: center;
            border-bottom: 3px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .report-header h2 {
            margin: 0 0 5px;
            font-size: 20px;
        }

        .report-header h3 {
            margin: 5px 0;
            font-size: 16px;
        }

        .report-header p {
            margin: 4px 0;
        }

        .report-title {
            text-align: center;
            margin: 25px 0;
        }

        .report-title h3 {
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }

        .signature {
            width: 260px;
            margin-left: auto;
            margin-top: 50px;
            text-align: center;
        }

        .signature .space {
            height: 65px;
        }

        @media print {
            body {
                margin: 10mm;
            }

            .print-actions {
                display: none;
            }

            th {
                background: #e5e7eb !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }
    </style>
</head>

<body>

    <div class="print-actions">
        <button onclick="window.print()">Cetak Laporan</button>

        <a href="<?= linkTo('laporan') ?>&action=bulanan&bulan=<?= (int) $bulan ?>&tahun=<?= h($tahun) ?>">
            Kembali
        </a>
    </div>

    <div class="report-header">
        <h2>ORGANISASI SISWA INTRA SEKOLAH</h2>
        <h3>OSIS SMART</h3>
        <p>LAPORAN KEGIATAN OSIS</p>
    </div>

    <div class="report-title">
        <h3>Laporan Kegiatan Bulanan</h3>
        <p>
            Periode:
            <strong>
                <?= h($namaBulan[(int) $bulan]) ?>
                <?= h($tahun) ?>
            </strong>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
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
                            <?= h($item['namaagenda']) ?>
                        </td>

                        <td>
                            <?= h($item['namakategori'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($item['namalokasi'] ?? '-') ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($item['tanggalmulai'])) ?>

                            <?php if (!empty($item['tanggalselesai'])): ?>
                                <br>
                                s.d.
                                <?= date('d-m-Y', strtotime($item['tanggalselesai'])) ?>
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

                        <td class="text-center">
                            <?= h($item['durasi'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($item['namauser'] ?? '-') ?>
                        </td>

                        <td class="text-center">
                            <?= (int) ($item['jumlahdokumentasi'] ?? 0) ?> File
                        </td>

                        <td>
                            <?= h($item['status'] ?? '-') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10" class="empty">
                        Tidak ada kegiatan pada bulan ini.
                    </td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature">
        <p>
            Mengetahui,<br>
            Pembina OSIS
        </p>

        <div class="space"></div>

        <strong>(....................................)</strong>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

</body>
</html>
