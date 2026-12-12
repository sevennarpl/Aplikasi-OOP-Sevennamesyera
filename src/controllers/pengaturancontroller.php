
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Pengaturan.php';

class PengaturanController
{
    private PDO $db;
    private Pengaturan $pengaturan;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->pengaturan = new Pengaturan($db);
    }

    public function index(): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        $iduser = (int) $user['iduser'];
        $isAdmin = Auth::isAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $aksi = $_POST['aksi'] ?? '';

            // =====================================
            // UPDATE PROFIL APLIKASI DAN IDENTITAS
            // =====================================
            if ($aksi === 'update_aplikasi') {

                if (!$isAdmin) {
                    http_response_code(403);
                    exit('Kamu tidak memiliki izin mengubah pengaturan aplikasi.');
                }

                // Ambil data yang sudah tersimpan
                $dataLama = $this->pengaturan->get();

                // Ambil data baru.
                // Jika suatu input tidak dikirim oleh form,
                // gunakan nilai lama dari database.
                $data = [
                    'nama_aplikasi' => trim(
                        $_POST['nama_aplikasi'] ?? $dataLama['nama_aplikasi']
                    ),

                    'deskripsi' => trim(
                        $_POST['deskripsi'] ?? $dataLama['deskripsi']
                    ),

                    'nama_organisasi' => trim(
                        $_POST['nama_organisasi'] ?? $dataLama['nama_organisasi']
                    ),

                    'nama_sekolah' => trim(
                        $_POST['nama_sekolah'] ?? $dataLama['nama_sekolah']
                    ),

                    'email' => trim(
                        $_POST['email'] ?? $dataLama['email']
                    ),

                    'no_telepon' => trim(
                        $_POST['no_telepon'] ?? $dataLama['no_telepon']
                    )
                ];

                // Validasi nama aplikasi
                if ($data['nama_aplikasi'] === '') {
                    notice('error', 'Nama aplikasi wajib diisi.');
                    redirect('pengaturan');
                    return;
                }

                // Validasi nama organisasi
                if ($data['nama_organisasi'] === '') {
                    notice('error', 'Nama organisasi wajib diisi.');
                    redirect('pengaturan');
                    return;
                }

                // Validasi email
                if (
                    $data['email'] !== '' &&
                    !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
                ) {
                    notice('error', 'Format email tidak valid.');
                    redirect('pengaturan');
                    return;
                }

                // Simpan seluruh data
                $this->pengaturan->update($data);

                notice('success', 'Pengaturan berhasil diperbarui.');
                redirect('pengaturan');
                return;
            }

            // =====================================
            // UPDATE TEMA
            // =====================================
            if ($aksi === 'update_tema') {

                $tema = $_POST['tema'] ?? 'terang';

                if (!in_array($tema, ['terang', 'gelap'], true)) {
                    notice('error', 'Pilihan tema tidak valid.');
                    redirect('pengaturan');
                    return;
                }

                $this->pengaturan->updateTheme($iduser, $tema);

                $_SESSION['tema'] = $tema;

                notice('success', 'Preferensi tema berhasil disimpan.');
                redirect('pengaturan');
                return;
            }
        }

        // =====================================
        // TAMPILKAN HALAMAN PENGATURAN
        // =====================================
        $data = [
            'pengaturan' => $this->pengaturan->get(),
            'tema' => $this->pengaturan->getTheme($iduser),
            'isAdmin' => $isAdmin
        ];

        renderPage(
            'Pengaturan/index',
            'Pengaturan',
            true,
            $data
        );
    }
}
