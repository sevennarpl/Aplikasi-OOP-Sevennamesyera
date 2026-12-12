
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Perlengkapan.php';

class PerlengkapanAdminController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Memastikan pengguna adalah Admin.
     */
    private function cekAdmin(): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
    }

    /**
     * Menampilkan semua laporan perlengkapan Petugas.
     */
    public function index(): void
    {
        $this->cekAdmin();

        $sql = "SELECT
                    p.*,
                    a.namaagenda,
                    a.tanggalmulai,
                    u.namauser
                FROM perlengkapan_kegiatan p
                INNER JOIN agenda a
                    ON p.idagenda = a.idagenda
                INNER JOIN user u
                    ON p.idpetugas = u.iduser
                ORDER BY
                    a.tanggalmulai DESC,
                    p.dibuat_pada DESC";

        $stmt = $this->db->query($sql);

        $perlengkapan = $stmt->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Perlengkapan/admin',
            'Pemeriksaan Perlengkapan',
            true,
            [
                'perlengkapan' => $perlengkapan
            ]
        );
    }

    /**
     * Menyetujui atau meminta revisi perlengkapan.
     */
    public function review(): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('perlengkapan-admin');
            return;
        }

        $id = (int) ($_POST['idperlengkapan'] ?? 0);

        $status = $_POST['status_pemeriksaan'] ?? '';

        $catatan = trim($_POST['catatan_admin'] ?? '');

        $statusValid = [
            'disetujui',
            'revisi'
        ];

        if (
            $id <= 0 ||
            !in_array($status, $statusValid, true)
        ) {
            notice('error', 'Data pemeriksaan tidak valid.');
            redirect('perlengkapan-admin');
            return;
        }

        if ($status === 'revisi' && $catatan === '') {
            notice('error', 'Catatan revisi wajib diisi.');
            redirect('perlengkapan-admin');
            return;
        }

        $stmt = $this->db->prepare(
            "UPDATE perlengkapan_kegiatan
             SET status_pemeriksaan = :status,
                 catatan_admin = :catatan
             WHERE idperlengkapan = :id"
        );

        $berhasil = $stmt->execute([
            ':status' => $status,
            ':catatan' => $catatan !== '' ? $catatan : null,
            ':id' => $id
        ]);

        if ($berhasil) {
            notice(
                'success',
                $status === 'disetujui'
                    ? 'Perlengkapan berhasil disetujui.'
                    : 'Perlengkapan berhasil dikembalikan untuk revisi.'
            );
        } else {
            notice('error', 'Gagal menyimpan pemeriksaan.');
        }

        redirect('perlengkapan-admin');
    }
}
