
<?php

class LaporanController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): void
    {
        Auth::requireLogin();

        $action = $_GET['action'] ?? '';

        switch ($action) {
            case 'harian':
                $this->laporanHarian();
                break;

            case 'cetak-harian':
                $this->cetakLaporanHarian();
                break;

            case 'bulanan':
                $this->laporanBulanan();
                break;

            case 'cetak-bulanan':
                $this->cetakLaporanBulanan();
                break;

            case 'tahunan':
                $this->laporanTahunan();
                break;

            case 'cetak-tahunan':
                $this->cetakLaporanTahunan();
                break;

            default:
                $this->tampilkanIndex();
                break;
        }
    }

    // HALAMAN UTAMA LAPORAN
    private function tampilkanIndex(): void
    {
        $dari = $this->validasiTanggal($_GET['dari'] ?? '');
        $sampai = $this->validasiTanggal($_GET['sampai'] ?? '');

        $sql = "
            SELECT
                a.*,
                k.namakategori,
                l.namalokasi,
                u.namauser,
                (
                    SELECT COUNT(*)
                    FROM dokumentasi d
                    WHERE d.idagenda = a.idagenda
                ) AS jumlahdokumentasi
            FROM agenda a
            LEFT JOIN kategori k ON a.idkategori = k.idkategori
            LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
            LEFT JOIN user u ON a.iduser = u.iduser
            WHERE 1=1
        ";

        $params = [];

        if ($dari !== '') {
            $sql .= " AND a.tanggalmulai >= ?";
            $params[] = $dari;
        }

        if ($sampai !== '') {
            $sql .= " AND a.tanggalmulai <= ?";
            $params[] = $sampai;
        }

        $sql .= " ORDER BY a.tanggalmulai DESC";

        $query = $this->db->prepare($sql);
        $query->execute($params);

        $laporan = $query->fetchAll(PDO::FETCH_ASSOC);

        $totalAgenda = count($laporan);
        $totalDokumentasi = 0;
        $totalSelesai = 0;
        $totalDirencanakan = 0;

        foreach ($laporan as $item) {
            $totalDokumentasi += (int) $item['jumlahdokumentasi'];

            $status = strtolower($item['status']);

            if ($status === 'selesai') {
                $totalSelesai++;
            }

            if ($status === 'direncanakan') {
                $totalDirencanakan++;
            }
        }

        renderPage(
            'Laporan/index',
            'Laporan Kegiatan',
            true,
            compact(
                'laporan',
                'dari',
                'sampai',
                'totalAgenda',
                'totalDokumentasi',
                'totalSelesai',
                'totalDirencanakan'
            )
        );
    }

    // LAPORAN HARIAN
    private function laporanHarian(): void
    {
        $tanggal = $this->validasiTanggal(
            $_GET['tanggal'] ?? date('Y-m-d')
        );

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $laporan = $this->ambilLaporanHarian($tanggal);

        $totalAgenda = count($laporan);
        $totalDokumentasi = $this->hitungDokumentasi($laporan);

        renderPage(
            'Laporan/laporanharian',
            'Laporan Harian',
            true,
            compact(
                'tanggal',
                'laporan',
                'totalAgenda',
                'totalDokumentasi'
            )
        );
    }

    // CETAK LAPORAN HARIAN
    private function cetakLaporanHarian(): void
    {
        $tanggal = $this->validasiTanggal(
            $_GET['tanggal'] ?? date('Y-m-d')
        );

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $laporan = $this->ambilLaporanHarian($tanggal);

        page('Laporan/cetaklaporanharian', [
            'tanggal' => $tanggal,
            'laporan' => $laporan
        ]);
    }

    // LAPORAN BULANAN
    private function laporanBulanan(): void
    {
        $bulan = (int) ($_GET['bulan'] ?? date('m'));
        $tahun = $this->validasiTahun($_GET['tahun'] ?? date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('m');
        }

        if ($tahun === '') {
            $tahun = date('Y');
        }

        $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhir = date('Y-m-t', strtotime($awal));

        $laporan = $this->ambilLaporanPeriode($awal, $akhir);

        $totalAgenda = count($laporan);
        $totalDokumentasi = $this->hitungDokumentasi($laporan);

        renderPage(
            'Laporan/laporanbulanan',
            'Laporan Bulanan',
            true,
            compact(
                'bulan',
                'tahun',
                'laporan',
                'totalAgenda',
                'totalDokumentasi'
            )
        );
    }

    // CETAK LAPORAN BULANAN
    private function cetakLaporanBulanan(): void
    {
        $bulan = (int) ($_GET['bulan'] ?? date('m'));
        $tahun = $this->validasiTahun($_GET['tahun'] ?? date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('m');
        }

        if ($tahun === '') {
            $tahun = date('Y');
        }

        $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhir = date('Y-m-t', strtotime($awal));

        $laporan = $this->ambilLaporanPeriode($awal, $akhir);

        page('Laporan/cetaklaporanbulanan', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'laporan' => $laporan
        ]);
    }

    // LAPORAN TAHUNAN
    private function laporanTahunan(): void
    {
        $tahun = $this->validasiTahun($_GET['tahun'] ?? date('Y'));

        if ($tahun === '') {
            $tahun = date('Y');
        }

        $awal = $tahun . '-01-01';
        $akhir = $tahun . '-12-31';

        $laporan = $this->ambilLaporanPeriode($awal, $akhir);

        $totalAgenda = count($laporan);
        $totalDokumentasi = $this->hitungDokumentasi($laporan);

        renderPage(
            'Laporan/laporantahunan',
            'Laporan Tahunan',
            true,
            compact(
                'tahun',
                'laporan',
                'totalAgenda',
                'totalDokumentasi'
            )
        );
    }

    // CETAK LAPORAN TAHUNAN
    private function cetakLaporanTahunan(): void
    {
        $tahun = $this->validasiTahun($_GET['tahun'] ?? date('Y'));

        if ($tahun === '') {
            $tahun = date('Y');
        }

        $awal = $tahun . '-01-01';
        $akhir = $tahun . '-12-31';

        $laporan = $this->ambilLaporanPeriode($awal, $akhir);

        page('Laporan/cetaklaporantahunan', [
            'tahun' => $tahun,
            'laporan' => $laporan
        ]);
    }

    // MENGAMBIL DATA LAPORAN HARIAN
    private function ambilLaporanHarian(string $tanggal): array
    {
        return $this->ambilLaporanPeriode($tanggal, $tanggal, true);
    }

    // MENGAMBIL DATA BERDASARKAN PERIODE
    private function ambilLaporanPeriode(
        string $awal,
        string $akhir,
        bool $urutWaktu = false
    ): array {
        $sql = "
            SELECT
                a.*,
                k.namakategori,
                l.namalokasi,
                u.namauser,
                (
                    SELECT COUNT(*)
                    FROM dokumentasi d
                    WHERE d.idagenda = a.idagenda
                ) AS jumlahdokumentasi
            FROM agenda a
            LEFT JOIN kategori k ON a.idkategori = k.idkategori
            LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
            LEFT JOIN user u ON a.iduser = u.iduser
            WHERE a.tanggalmulai >= ?
              AND a.tanggalmulai <= ?
            ORDER BY a.tanggalmulai ASC
        ";

        if ($urutWaktu) {
            $sql = str_replace(
                "ORDER BY a.tanggalmulai ASC",
                "ORDER BY a.waktumulai ASC",
                $sql
            );
        }

        $query = $this->db->prepare($sql);
        $query->execute([$awal, $akhir]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // MENGHITUNG TOTAL DOKUMENTASI
    private function hitungDokumentasi(array $laporan): int
    {
        $total = 0;

        foreach ($laporan as $item) {
            $total += (int) $item['jumlahdokumentasi'];
        }

        return $total;
    }

    // VALIDASI TANGGAL
    private function validasiTanggal(string $tanggal): string
    {
        if ($tanggal === '') {
            return '';
        }

        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

        if (!$date || $date->format('Y-m-d') !== $tanggal) {
            return '';
        }

        return $tanggal;
    }

    // VALIDASI TAHUN
    private function validasiTahun($tahun): string
    {
        $tahun = (string) $tahun;

        if (!preg_match('/^\d{4}$/', $tahun)) {
            return '';
        }

        $angka = (int) $tahun;

        if ($angka < 2000 || $angka > 2100) {
            return '';
        }

        return $tahun;
    }
}
