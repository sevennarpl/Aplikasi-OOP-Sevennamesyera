
<?php

class ProfilController
{
    private PDO $db;
    private User $user;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function index(): void
    {
        Auth::requireLogin();

        $action = $_GET['action'] ?? '';

        if ($action === 'update') {
            $this->update();
            return;
        }

        $this->show();
    }

    public function show(): void
    {
        Auth::requireLogin();

        $sessionUser = Auth::user();
        $user = $this->user->find((int) $sessionUser['iduser']);

        if (!$user) {
            notice('error', 'Data pengguna tidak ditemukan.');
            redirect('dashboard');
            return;
        }

        renderPage('Profil/index', 'Profil Saya', true, [
            'user' => $user
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('profil');
            return;
        }

        $sessionUser = Auth::user();
        $id = (int) $sessionUser['iduser'];

        $nama = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        if ($nama === '' || $username === '') {
            notice('error', 'Nama dan username wajib diisi.');
            redirect('profil');
            return;
        }

        if ($password !== '' && strlen($password) < 6) {
            notice('error', 'Password minimal 6 karakter.');
            redirect('profil');
            return;
        }

        if ($password !== '' && $password !== $konfirmasi) {
            notice('error', 'Konfirmasi password tidak cocok.');
            redirect('profil');
            return;
        }

        try {
            $cek = $this->db->prepare(
                "SELECT iduser FROM user
                 WHERE username = ? AND iduser != ? LIMIT 1"
            );
            $cek->execute([$username, $id]);

            if ($cek->fetch()) {
                notice('error', 'Username sudah digunakan.');
                redirect('profil');
                return;
            }

            $fotoBaru = null;
            $fotoLama = $sessionUser['foto'] ?? null;

            if (
                isset($_FILES['foto']) &&
                $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $fotoBaru = $this->uploadFoto($_FILES['foto']);
            }

            $data = [
                'namauser' => $nama,
                'username' => $username,
                'nohp' => $nohp,
                'password' => $password
            ];

            $this->user->updateProfile($id, $data, $fotoBaru);

            $userTerbaru = $this->user->find($id);

            if ($userTerbaru) {
                $_SESSION['user'] = array_merge(
                    $_SESSION['user'],
                    $userTerbaru
                );
            }

            if ($fotoBaru !== null) {
                $this->hapusFotoLama($fotoLama);
            }

            notice('success', 'Profil berhasil diperbarui.');
            redirect('profil');

        } catch (Throwable $e) {
            if (isset($fotoBaru) && $fotoBaru !== null) {
                $this->hapusFotoLama($fotoBaru);
            }

            notice(
                'error',
                'Gagal menyimpan profil: ' . $e->getMessage()
            );

            redirect('profil');
        }
    }

    private function uploadFoto(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Upload foto gagal. Kode error: ' . $file['error']);
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Ukuran foto maksimal 2 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            throw new Exception('Format foto harus JPG, PNG, atau WEBP.');
        }

        if (!getimagesize($file['tmp_name'])) {
            throw new Exception('File yang diunggah bukan gambar valid.');
        }

        $uploadDir = dirname(__DIR__, 2) . '/uploads/profil/';

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new Exception('Folder upload gagal dibuat.');
            }
        }

        if (!is_writable($uploadDir)) {
            throw new Exception('Folder uploads/profil tidak bisa ditulis.');
        }

        $namaFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $tujuan = $uploadDir . $namaFile;

        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            throw new Exception('Foto gagal dipindahkan ke folder upload.');
        }

        return 'uploads/profil/' . $namaFile;
    }

    private function hapusFotoLama(?string $foto): void
    {
        if (!$foto) {
            return;
        }

        $namaFile = basename($foto);
        $path = dirname(__DIR__, 2) . '/uploads/profil/' . $namaFile;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
