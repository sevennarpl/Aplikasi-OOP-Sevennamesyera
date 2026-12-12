
<?php

class UserController
{
    private PDO $db;
    private User $userModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->userModel = new User($db);
    }

    // =========================
    // DAFTAR USER
    // =========================
    public function index(): void
    {
        Auth::requireAdmin();

        $users = $this->userModel->all();

        renderPage('User/index', 'Kelola User', true, [
            'users' => $users
        ]);
    }

    // =========================
    // FORM TAMBAH USER
    // =========================
    public function create(): void
    {
        Auth::requireAdmin();

        renderPage('User/create', 'Tambah User', true);
    }

    // =========================
    // SIMPAN USER BARU
    // =========================
    public function store(): void
    {
        Auth::requireAdmin();

        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $nohp = trim($_POST['nohp'] ?? '');
        $role = $_POST['role'] ?? 'petugas';

        if ($namauser === '' || $username === '' || $password === '') {
            notice('error', 'Nama, username, dan password wajib diisi.');
            redirect('user&action=create');
        }

        if (!in_array($role, ['admin', 'petugas'], true)) {
            notice('error', 'Role user tidak valid.');
            redirect('user&action=create');
        }

        // Cek username
        $cek = $this->db->prepare(
            "SELECT COUNT(*) FROM user WHERE username = ?"
        );
        $cek->execute([$username]);

        if ((int) $cek->fetchColumn() > 0) {
            notice('error', 'Username sudah digunakan.');
            redirect('user&action=create');
        }

        try {
            $this->userModel->save([
                'namauser' => $namauser,
                'username' => $username,
                'password' => $password,
                'nohp' => $nohp,
                'role' => $role
            ]);

            notice('success', 'User berhasil ditambahkan.');
            redirect('user');

        } catch (Exception $e) {
            notice('error', 'Gagal menambahkan user.');
            redirect('user&action=create');
        }
    }

    // =========================
    // FORM EDIT USER
    // =========================
    public function edit(): void
    {
        Auth::requireAdmin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            notice('error', 'ID user tidak valid.');
            redirect('user');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            notice('error', 'User tidak ditemukan.');
            redirect('user');
        }

        renderPage('User/edit', 'Edit User', true, [
            'user' => $user
        ]);
    }

    // =========================
    // UPDATE USER
    // =========================
    public function update(): void
    {
        Auth::requireAdmin();

        $id = filter_input(INPUT_POST, 'iduser', FILTER_VALIDATE_INT);

        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $nohp = trim($_POST['nohp'] ?? '');
        $role = $_POST['role'] ?? '';

        if (!$id || $namauser === '' || $username === '') {
            notice('error', 'Data user belum lengkap.');
            redirect('user');
        }

        if (!in_array($role, ['admin', 'petugas'], true)) {
            notice('error', 'Role user tidak valid.');
            redirect('user&action=edit&id=' . $id);
        }

        // Cek username duplikat
        $cek = $this->db->prepare("
            SELECT COUNT(*)
            FROM user
            WHERE username = ? AND iduser != ?
        ");
        $cek->execute([$username, $id]);

        if ((int) $cek->fetchColumn() > 0) {
            notice('error', 'Username sudah digunakan.');
            redirect('user&action=edit&id=' . $id);
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            notice('error', 'User tidak ditemukan.');
            redirect('user');
        }

        try {
            $this->userModel->save([
                'namauser' => $namauser,
                'username' => $username,
                'password' => $password,
                'nohp' => $nohp,
                'role' => $role
            ], $id);

            notice('success', 'Data user berhasil diperbarui.');
            redirect('user');

        } catch (Exception $e) {
            notice('error', 'Gagal memperbarui data user.');
            redirect('user&action=edit&id=' . $id);
        }
    }

    // =========================
    // DETAIL USER
    // =========================
    public function show(): void
    {
        Auth::requireAdmin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            notice('error', 'ID user tidak valid.');
            redirect('user');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            notice('error', 'User tidak ditemukan.');
            redirect('user');
        }

        renderPage('User/show', 'Detail User', true, [
            'user' => $user
        ]);
    }

    // =========================
    // HAPUS USER
    // =========================
    public function delete(): void
    {
        Auth::requireAdmin();

        $id = filter_input(INPUT_POST, 'iduser', FILTER_VALIDATE_INT);
        $currentUser = Auth::user();

        if (!$id) {
            notice('error', 'ID user tidak valid.');
            redirect('user');
        }

        // Tidak boleh menghapus akun sendiri
        if ((int) ($currentUser['iduser'] ?? 0) === $id) {
            notice('error', 'Anda tidak dapat menghapus akun sendiri.');
            redirect('user');
        }

        try {
            $this->userModel->delete($id);

            notice('success', 'User berhasil dihapus.');

        } catch (Exception $e) {
            notice('error', $e->getMessage());
        }

        redirect('user');
    }
}
