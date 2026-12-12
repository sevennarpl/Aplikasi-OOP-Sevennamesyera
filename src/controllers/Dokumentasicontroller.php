
<?php

require_once __DIR__ . '/../Core/Auth.php';

class DokumentasiController
{
    private PDO $db;

    private string $folderUpload;

    public function __construct(PDO $db)
    {
        $this->db = $db;

        $this->folderUpload =
            __DIR__ . '/../../storage/uploads/dokumentasi/';
    }

    /*
    |--------------------------------------------------------------------------
    | CEK AKSES
    |--------------------------------------------------------------------------
    */

    private function cekAkses(): void
    {
        Auth::requireLogin();

        if (!Auth::isAdmin() && !Auth::isPetugas()) {
            http_response_code(403);
            require __DIR__ . '/../../views/Errors/403.php';
            exit;
        }
    }

    private function route(): string
    {
        return 'dokumentasi-admin';
    }

    private function kembali(): void
    {
        redirect($this->route());
    }

    /*
    |--------------------------------------------------------------------------
    | ROUTER DOKUMENTASI
    |--------------------------------------------------------------------------
    */

    public function index(): void
    {
        $this->cekAkses();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'create':
                $this->create();
                break;

            case 'store':
                $this->store();
                break;

            case 'delete':
                $this->delete();
                break;

            default:
                $this->daftar();
                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR DOKUMENTASI
    |--------------------------------------------------------------------------
    */

    private function daftar(): void
    {
        $query = $this->db->query("
            SELECT
                d.*,
                a.namaagenda
            FROM dokumentasi d
            LEFT JOIN agenda a
                ON d.idagenda = a.idagenda
            ORDER BY d.tanggalupload DESC
        ");

        $dokumentasi = $query->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Dokumentasi/index',
            'Dokumentasi Kegiatan',
            true,
            [
                'dokumentasi' => $dokumentasi
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */

    private function create(): void
    {
        $query = $this->db->query("
            SELECT
                idagenda,
                namaagenda
            FROM agenda
            ORDER BY tanggalmulai DESC
        ");

        $agenda = $query->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Dokumentasi/create',
            'Tambah Dokumentasi',
            true,
            [
                'agenda' => $agenda
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DOKUMENTASI
    |--------------------------------------------------------------------------
    */

    private function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $idagenda = (int) ($_POST['idagenda'] ?? 0);
        $jenis = strtolower(trim($_POST['jenis'] ?? ''));
        $keterangan = trim($_POST['keterangan'] ?? '');

        $jenisValid = ['foto', 'video'];

        if (
            $idagenda <= 0 ||
            !in_array($jenis, $jenisValid, true) ||
            !isset($_FILES['namafile']) ||
            $_FILES['namafile']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            notice('error', 'Mohon lengkapi data dokumentasi.');
            redirect($this->route() . '&action=create');
            return;
        }

        // CEK AGENDA
        $cekAgenda = $this->db->prepare("
            SELECT COUNT(*)
            FROM agenda
            WHERE idagenda = ?
        ");

        $cekAgenda->execute([$idagenda]);

        if (!$cekAgenda->fetchColumn()) {
            notice('error', 'Agenda tidak ditemukan.');
            redirect($this->route() . '&action=create');
            return;
        }

        $file = $_FILES['namafile'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            notice('error', 'File gagal diunggah.');
            redirect($this->route() . '&action=create');
            return;
        }

        // MAKSIMAL 50 MB
        $maksimal = 50 * 1024 * 1024;

        if ($file['size'] > $maksimal) {
            notice('error', 'Ukuran file maksimal 50 MB.');
            redirect($this->route() . '&action=create');
            return;
        }

        // VALIDASI EKSTENSI
        $ekstensi = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        $ekstensiFoto = [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ];

        $ekstensiVideo = [
            'mp4',
            'webm',
            'ogg'
        ];

        if (
            $jenis === 'foto' &&
            !in_array($ekstensi, $ekstensiFoto, true)
        ) {
            notice(
                'error',
                'Format foto harus JPG, JPEG, PNG, atau WEBP.'
            );

            redirect($this->route() . '&action=create');
            return;
        }

        if (
            $jenis === 'video' &&
            !in_array($ekstensi, $ekstensiVideo, true)
        ) {
            notice(
                'error',
                'Format video harus MP4, WEBM, atau OGG.'
            );

            redirect($this->route() . '&action=create');
            return;
        }

        // VALIDASI MIME
        $mime = (new finfo(FILEINFO_MIME_TYPE))
            ->file($file['tmp_name']);

        $mimeFoto = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $mimeVideo = [
            'video/mp4',
            'video/webm',
            'video/ogg'
        ];

        if (
            ($jenis === 'foto' &&
                !in_array($mime, $mimeFoto, true)) ||

            ($jenis === 'video' &&
                !in_array($mime, $mimeVideo, true))
        ) {
            notice(
                'error',
                'Isi file tidak sesuai dengan jenis dokumentasi.'
            );

            redirect($this->route() . '&action=create');
            return;
        }

        // BUAT FOLDER
        if (!is_dir($this->folderUpload)) {
            if (!mkdir($this->folderUpload, 0755, true) &&
                !is_dir($this->folderUpload)) {
                notice('error', 'Folder upload gagal dibuat.');
                redirect($this->route() . '&action=create');
                return;
            }
        }

        // NAMA FILE AMAN
        $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;

        $lokasiFile = $this->folderUpload . $namaFile;

        if (!move_uploaded_file($file['tmp_name'], $lokasiFile)) {
            notice('error', 'File gagal disimpan.');
            redirect($this->route() . '&action=create');
            return;
        }

        try {
            $query = $this->db->prepare("
                INSERT INTO dokumentasi
                (
                    idagenda,
                    jenis,
                    namafile,
                    keterangan,
                    tanggalupload
                )
                VALUES (?, ?, ?, ?, NOW())
            ");

            $query->execute([
                $idagenda,
                $jenis,
                $namaFile,
                $keterangan
            ]);
        } catch (Throwable $e) {
            if (is_file($lokasiFile)) {
                unlink($lokasiFile);
            }

            throw $e;
        }

        notice('success', 'Dokumentasi berhasil ditambahkan.');

        $this->kembali();
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DOKUMENTASI
    |--------------------------------------------------------------------------
    */

    private function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            notice('error', 'Permintaan hapus tidak valid.');
            $this->kembali();
            return;
        }

        $id = (int) ($_POST['iddokumentasi'] ?? 0);

        if ($id <= 0) {
            notice('error', 'ID dokumentasi tidak valid.');
            $this->kembali();
            return;
        }

        $query = $this->db->prepare("
            SELECT *
            FROM dokumentasi
            WHERE iddokumentasi = ?
        ");

        $query->execute([$id]);

        $data = $query->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            notice('error', 'Dokumentasi tidak ditemukan.');
            $this->kembali();
            return;
        }

        $hapus = $this->db->prepare("
            DELETE FROM dokumentasi
            WHERE iddokumentasi = ?
        ");

        $hapus->execute([$id]);

        $file = $this->folderUpload .
            basename($data['namafile']);

        if (is_file($file)) {
            unlink($file);
        }

        notice('success', 'Dokumentasi berhasil dihapus.');

        $this->kembali();
    }
}
