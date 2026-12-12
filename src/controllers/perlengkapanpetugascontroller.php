
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Perlengkapan.php';

class PerlengkapanPetugasController
{
    private PDO $db;
    private Perlengkapan $perlengkapan;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->perlengkapan = new Perlengkapan($db);
    }

    private function cekPetugas(): void
    {
        Auth::requireLogin();

        if (!Auth::isPetugas()) {
            http_response_code(403);
            require __DIR__ . '/../../views/Errors/403.php';
            exit;
        }
    }

    private function kembali(int $idAgenda = 0): void
    {
        $url = 'perlengkapan-petugas';

        if ($idAgenda > 0) {
            $url .= '&idagenda=' . $idAgenda;
        }

        redirect($url);
    }

    public function index(): void
    {
        $this->cekPetugas();
        $this->daftar();
    }

    private function daftar(?array $editItem = null): void
    {
        $user = Auth::user();
        $idPetugas = (int) ($user['iduser'] ?? 0);

        $agenda = $this->perlengkapan->getAgenda();

        $idAgenda = (int) ($_GET['idagenda'] ?? 0);

        if ($editItem !== null) {
            $idAgenda = (int) $editItem['idagenda'];
        }

        $daftarPerlengkapan = [];

        if ($idAgenda > 0) {
            $daftarPerlengkapan =
                $this->perlengkapan->getByPetugas(
                    $idPetugas,
                    $idAgenda
                );
        }

        $status = $this->perlengkapan->hitungStatus($idPetugas);

        renderPage(
            'Perlengkapan/petugas',
            'Perlengkapan Kegiatan',
            true,
            [
                'agenda' => $agenda,
                'idAgenda' => $idAgenda,
                'daftarPerlengkapan' => $daftarPerlengkapan,
                'status' => $status,
                'editItem' => $editItem
            ]
        );
    }

    public function store(): void
    {
        $this->cekPetugas();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $user = Auth::user();

        $data = [
            'idagenda' => (int) ($_POST['idagenda'] ?? 0),
            'idpetugas' => (int) ($user['iduser'] ?? 0),
            'nama_perlengkapan' => trim($_POST['nama_perlengkapan'] ?? ''),
            'jumlah' => (int) ($_POST['jumlah'] ?? 0),
            'satuan' => trim($_POST['satuan'] ?? 'buah'),
            'keterangan' => trim($_POST['keterangan'] ?? '')
        ];

        if (
            $data['idagenda'] <= 0 ||
            $data['nama_perlengkapan'] === '' ||
            $data['jumlah'] <= 0 ||
            $data['idpetugas'] <= 0
        ) {
            notice('error', 'Mohon lengkapi data perlengkapan.');
            $this->kembali($data['idagenda']);
            return;
        }

        $stmt = $this->db->prepare(
            "SELECT idagenda FROM agenda WHERE idagenda = ?"
        );
        $stmt->execute([$data['idagenda']]);

        if (!$stmt->fetch()) {
            notice('error', 'Agenda tidak ditemukan.');
            $this->kembali();
            return;
        }

        $berhasil = $this->perlengkapan->tambah($data);

        if ($berhasil) {
            notice('success', 'Perlengkapan berhasil ditambahkan.');
        } else {
            notice('error', 'Gagal menambahkan perlengkapan.');
        }

        $this->kembali($data['idagenda']);
    }

    public function edit(): void
    {
        $this->cekPetugas();

        $user = Auth::user();
        $idPetugas = (int) ($user['iduser'] ?? 0);
        $id = (int) ($_GET['idperlengkapan'] ?? 0);

        $stmt = $this->db->prepare(
            "SELECT *
             FROM perlengkapan_kegiatan
             WHERE idperlengkapan = ?
             AND idpetugas = ?
             AND status_pemeriksaan = 'revisi'
             LIMIT 1"
        );

        $stmt->execute([$id, $idPetugas]);
        $editItem = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$editItem) {
            notice('error', 'Data revisi tidak ditemukan atau tidak bisa diedit.');
            $this->kembali();
            return;
        }

        $this->daftar($editItem);
    }

    public function update(): void
    {
        $this->cekPetugas();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $user = Auth::user();
        $idPetugas = (int) ($user['iduser'] ?? 0);

        $id = (int) ($_POST['idperlengkapan'] ?? 0);
        $idAgenda = (int) ($_POST['idagenda'] ?? 0);

        $nama = trim($_POST['nama_perlengkapan'] ?? '');
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $satuan = trim($_POST['satuan'] ?? 'buah');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if (
            $id <= 0 ||
            $idPetugas <= 0 ||
            $nama === '' ||
            $jumlah <= 0
        ) {
            notice('error', 'Mohon lengkapi data perlengkapan dengan benar.');
            $this->kembali($idAgenda);
            return;
        }

        // Hanya data milik petugas sendiri yang masih berstatus revisi
        // yang boleh diperbaiki dan dikirim ulang.
        $stmt = $this->db->prepare(
            "UPDATE perlengkapan_kegiatan
             SET nama_perlengkapan = :nama,
                 jumlah = :jumlah,
                 satuan = :satuan,
                 keterangan = :keterangan,
                 status_pemeriksaan = 'menunggu',
                 catatan_admin = NULL
             WHERE idperlengkapan = :id
             AND idpetugas = :petugas
             AND idagenda = :agenda
             AND status_pemeriksaan = 'revisi'"
        );

        $berhasil = $stmt->execute([
            ':nama' => $nama,
            ':jumlah' => $jumlah,
            ':satuan' => $satuan,
            ':keterangan' => $keterangan,
            ':id' => $id,
            ':petugas' => $idPetugas,
            ':agenda' => $idAgenda
        ]);

        if ($berhasil && $stmt->rowCount() > 0) {
            notice(
                'success',
                'Perlengkapan berhasil diperbaiki dan dikirim ulang ke Admin.'
            );
        } else {
            notice(
                'error',
                'Perlengkapan gagal diperbarui. Pastikan statusnya masih revisi.'
            );
        }

        $this->kembali($idAgenda);
    }

    public function delete(): void
    {
        $this->cekPetugas();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $user = Auth::user();
        $idPetugas = (int) ($user['iduser'] ?? 0);
        $id = (int) ($_POST['idperlengkapan'] ?? 0);
        $idAgenda = (int) ($_POST['idagenda'] ?? 0);

        $stmt = $this->db->prepare(
            "DELETE FROM perlengkapan_kegiatan
             WHERE idperlengkapan = ?
             AND idpetugas = ?
             AND status_pemeriksaan != 'disetujui'"
        );

        $stmt->execute([$id, $idPetugas]);

        if ($stmt->rowCount() > 0) {
            notice('success', 'Perlengkapan berhasil dihapus.');
        } else {
            notice(
                'error',
                'Data tidak ditemukan atau sudah disetujui Admin.'
            );
        }

        $this->kembali($idAgenda);
    }
}
