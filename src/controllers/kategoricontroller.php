<?php

class KategoriController
{
    private PDO $db;
    private Kategori $kategori;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->kategori = new Kategori($db);
    }

    public function index(): void
    {
        Auth::requireAdmin();

        $kategori = $this->kategori->all();

        renderPage(
            'Kategori/index',
            'Kelola Kategori',
            true,
            ['kategori' => $kategori]
        );
    }

    public function create(): void
    {
        Auth::requireAdmin();

        renderPage(
            'Kategori/create',
            'Tambah Kategori',
            true
        );
    }

    public function store(): void
    {
        Auth::requireAdmin();

        $nama = trim($_POST['namakategori'] ?? '');

        if ($nama === '') {
            notice('error', 'Nama kategori wajib diisi.');
            redirect('kategori&action=create');
        }

        $this->kategori->save($nama);

        notice('success', 'Kategori berhasil ditambahkan.');
        redirect('kategori');
    }

    public function edit(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategori->find($id);

        if (!$kategori) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Kategori/edit',
            'Edit Kategori',
            true,
            ['kategori' => $kategori]
        );
    }

    public function update(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_POST['idkategori'] ?? 0);
        $nama = trim($_POST['namakategori'] ?? '');

        if ($id <= 0 || $nama === '') {
            notice('error', 'Data kategori tidak valid.');
            redirect('kategori');
        }

        $this->kategori->save($nama, $id);

        notice('success', 'Kategori berhasil diperbarui.');
        redirect('kategori');
    }

    public function show(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategori->find($id);

        if (!$kategori) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Kategori/show',
            'Detail Kategori',
            true,
            ['kategori' => $kategori]
        );
    }

    public function delete(): void
    {
        Auth::requireAdmin();

        $id = (int) ($_POST['idkategori'] ?? 0);

        if ($id <= 0) {
            notice('error', 'ID kategori tidak valid.');
            redirect('kategori');
        }

        try {
            $this->kategori->delete($id);
            notice('success', 'Kategori berhasil dihapus.');
        } catch (PDOException $e) {
            notice('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh agenda.');
        }

        redirect('kategori');
    }
}
