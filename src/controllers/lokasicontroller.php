
<?php

class LokasiController
{
    private PDO $db;
    private Lokasi $lokasi;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->lokasi = new Lokasi($db);
    }

    // Menampilkan daftar lokasi
    public function index(): void
    {
        Auth::requireAdmin();

        $lokasi = $this->lokasi->all();

        renderPage(
            'Lokasi/index',
            'Kelola Lokasi',
            true,
            ['lokasi' => $lokasi]
        );
    }

    // Form tambah lokasi
    public function create(): void
    {
        Auth::requireAdmin();

        renderPage(
            'Lokasi/create',
            'Tambah Lokasi',
            true
        );
    }

    // Menyimpan lokasi baru
    public function store(): void
    {
        Auth::requireAdmin();

        $nama = trim($_POST['namalokasi'] ?? '');

        if ($nama === '') {
            notice('error', 'Nama lokasi wajib diisi.');
            redirect('lokasi&action=create');
        }

        $this->lokasi->save($nama);

        notice('success', 'Lokasi berhasil ditambahkan.');
        redirect('lokasi');
    }

    // Form edit lokasi
    public function edit(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $lokasi = $this->lokasi->find($id);

        if (!$lokasi) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Lokasi/edit',
            'Edit Lokasi',
            true,
            ['lokasi' => $lokasi]
        );
    }

    // Memperbarui lokasi
    public function update(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_POST['idlokasi'] ?? 0);
        $nama = trim($_POST['namalokasi'] ?? '');

        if ($id <= 0 || $nama === '') {
            notice('error', 'Data lokasi tidak valid.');
            redirect('lokasi');
        }

        $this->lokasi->save($nama, $id);

        notice('success', 'Lokasi berhasil diperbarui.');
        redirect('lokasi');
    }

    // Detail lokasi
    public function show(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $lokasi = $this->lokasi->find($id);

        if (!$lokasi) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Lokasi/show',
            'Detail Lokasi',
            true,
            ['lokasi' => $lokasi]
        );
    }

    // Menghapus lokasi
    public function delete(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_POST['idlokasi'] ?? 0);

        if ($id <= 0) {
            notice('error', 'ID lokasi tidak valid.');
            redirect('lokasi');
        }

        try {
            $this->lokasi->delete($id);
            notice('success', 'Lokasi berhasil dihapus.');
        } catch (PDOException $e) {
            notice('error', 'Lokasi tidak bisa dihapus karena masih digunakan oleh agenda.');
        }

        redirect('lokasi');
    }
}
