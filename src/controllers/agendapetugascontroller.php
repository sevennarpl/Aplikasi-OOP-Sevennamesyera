
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Agenda.php';
class AgendaPetugasController
{
    private PDO $db;
    private Agenda $agenda;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->agenda = new Agenda($db);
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

    private function kembali(): void
    {
        redirect('agenda-petugas');
    }

    public function index(): void
    {
        $this->cekPetugas();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'create':
                $this->create();
                break;

            case 'store':
                $this->store();
                break;

            case 'show':
                $this->show();
                break;

            case 'edit':
                $this->edit();
                break;

            case 'update':
                $this->update();
                break;

            case 'delete':
                $this->delete();
                break;

            default:
                $this->daftar();
                break;
        }
    }

    private function daftar(): void
    {
        $agenda = $this->agenda->all();

        renderPage(
            'Agenda/index',
            'Daftar Agenda',
            true,
            ['agenda' => $agenda]
        );
    }

    private function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $agenda = $this->agenda->find($id);

        if (!$agenda) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Agenda/show',
            'Detail Agenda',
            true,
            ['agenda' => $agenda]
        );
    }

    private function create(): void
    {
        $kategori = $this->db
            ->query("SELECT * FROM kategori ORDER BY namakategori")
            ->fetchAll(PDO::FETCH_ASSOC);

        $lokasi = $this->db
            ->query("SELECT * FROM lokasi ORDER BY namalokasi")
            ->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Agenda/create',
            'Tambah Agenda',
            true,
            [
                'kategori' => $kategori,
                'lokasi' => $lokasi
            ]
        );
    }

    private function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $data = $this->ambilData();

        $user = Auth::user();
        $data['iduser'] = (int) ($user['iduser'] ?? 0);

        if (!$this->validasiData($data)) {
            return;
        }

        $this->agenda->save($data);

        notice('success', 'Agenda berhasil ditambahkan.');
        $this->kembali();
    }

    private function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $agenda = $this->agenda->find($id);

        if (!$agenda) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        $kategori = $this->db
            ->query("SELECT * FROM kategori ORDER BY namakategori")
            ->fetchAll(PDO::FETCH_ASSOC);

        $lokasi = $this->db
            ->query("SELECT * FROM lokasi ORDER BY namalokasi")
            ->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Agenda/edit',
            'Edit Agenda',
            true,
            [
                'agenda' => $agenda,
                'kategori' => $kategori,
                'lokasi' => $lokasi
            ]
        );
    }

    private function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali();
            return;
        }

        $id = (int) ($_GET['id'] ?? 0);
        $agendaLama = $this->agenda->find($id);

        if (!$agendaLama) {
            http_response_code(404);
            exit('Agenda tidak ditemukan.');
        }

        $data = $this->ambilData();
        $data['iduser'] = (int) $agendaLama['iduser'];

        if (!$this->validasiData($data)) {
            return;
        }

        $this->agenda->save($data, $id);

        notice('success', 'Agenda berhasil diperbarui.');
        $this->kembali();
    }

    private function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            notice('error', 'Permintaan hapus tidak valid.');
            $this->kembali();
            return;
        }

        $id = (int) ($_POST['idagenda'] ?? 0);

        if ($id <= 0 || !$this->agenda->find($id)) {
            notice('error', 'Agenda tidak ditemukan.');
            $this->kembali();
            return;
        }

        $this->agenda->delete($id);

        notice('success', 'Agenda berhasil dihapus.');
        $this->kembali();
    }

    private function ambilData(): array
    {
        return [
            'iduser' => 0,
            'idlokasi' => (int) ($_POST['idlokasi'] ?? 0),
            'idkategori' => (int) ($_POST['idkategori'] ?? 0),
            'namaagenda' => trim($_POST['namaagenda'] ?? ''),
            'tanggalmulai' => $_POST['tanggalmulai'] ?? '',
            'tanggalselesai' => $_POST['tanggalselesai'] ?? '',
            'waktumulai' => $_POST['waktumulai'] ?? '',
            'waktuselesai' => $_POST['waktuselesai'] ?? '',
            'durasi' => trim($_POST['durasi'] ?? ''),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
            'status' => $_POST['status'] ?? 'direncanakan'
        ];
    }

    private function validasiData(array $data): bool
    {
        if (
            $data['namaagenda'] === '' ||
            $data['tanggalmulai'] === '' ||
            $data['idlokasi'] <= 0 ||
            $data['idkategori'] <= 0
        ) {
            notice('error', 'Mohon lengkapi data agenda.');
            $this->kembali();
            return false;
        }

        $statusValid = [
            'direncanakan',
            'berlangsung',
            'selesai',
            'dibatalkan'
        ];

        if (!in_array($data['status'], $statusValid, true)) {
            notice('error', 'Status agenda tidak valid.');
            $this->kembali();
            return false;
        }

        if (
            $data['tanggalselesai'] !== '' &&
            $data['tanggalselesai'] < $data['tanggalmulai']
        ) {
            notice(
                'error',
                'Tanggal selesai tidak boleh sebelum tanggal mulai.'
            );
            $this->kembali();
            return false;
        }

        return true;
    }
}
