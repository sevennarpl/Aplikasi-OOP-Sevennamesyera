
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Agenda.php';

class AgendaController
{
    private PDO $db;
    private Agenda $agenda;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->agenda = new Agenda($db);
    }

    private function cekAdmin(): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
    }

    public function index(): void
    {
        $this->cekAdmin();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'create':
                $this->create();
                break;

            case 'store':
                $this->store();
                break;

            case 'edit':
                $this->edit();
                break;

            case 'update':
                $this->update();
                break;

            case 'show':
                $this->show();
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
            'Data Agenda',
            true,
            ['agenda' => $agenda]
        );
    }

    public function show(): void
    {
        $this->cekAdmin();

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

    public function create(): void
    {
        $this->cekAdmin();

        $kategori = $this->db
            ->query("SELECT * FROM kategori ORDER BY namakategori")
            ->fetchAll();

        $lokasi = $this->db
            ->query("SELECT * FROM lokasi ORDER BY namalokasi")
            ->fetchAll();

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

    public function store(): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('agenda-admin');
            return;
        }

        $data = $this->ambilData();

        $user = Auth::user();
        $data['iduser'] = (int) $user['iduser'];

        $this->validasiData($data);

        $this->agenda->save($data);

        notice('success', 'Agenda berhasil ditambahkan.');
        redirect('agenda-admin');
    }

    public function edit(): void
    {
        $this->cekAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $agenda = $this->agenda->find($id);

        if (!$agenda) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        $kategori = $this->db
            ->query("SELECT * FROM kategori ORDER BY namakategori")
            ->fetchAll();

        $lokasi = $this->db
            ->query("SELECT * FROM lokasi ORDER BY namalokasi")
            ->fetchAll();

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

    public function update(): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('agenda-admin');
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

        $this->validasiData($data);

        $this->agenda->save($data, $id);

        notice('success', 'Agenda berhasil diperbarui.');
        redirect('agenda-admin');
    }

    public function delete(): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            notice('error', 'Permintaan hapus tidak valid.');
            redirect('agenda-admin');
            return;
        }

        $id = (int) ($_POST['idagenda'] ?? 0);

        if ($id <= 0 || !$this->agenda->find($id)) {
            notice('error', 'Agenda tidak ditemukan.');
            redirect('agenda-admin');
            return;
        }

        $this->agenda->delete($id);

        notice('success', 'Agenda berhasil dihapus.');
        redirect('agenda-admin');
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

    private function validasiData(array $data): void
    {
        if (
            $data['namaagenda'] === '' ||
            $data['tanggalmulai'] === '' ||
            $data['idlokasi'] <= 0 ||
            $data['idkategori'] <= 0
        ) {
            notice('error', 'Mohon lengkapi data agenda.');
            redirect('agenda-admin');
            exit;
        }

        $statusValid = [
            'direncanakan',
            'berlangsung',
            'selesai',
            'dibatalkan'
        ];

        if (!in_array($data['status'], $statusValid, true)) {
            notice('error', 'Status agenda tidak valid.');
            redirect('agenda-admin');
            exit;
        }

        if (
            $data['tanggalselesai'] !== '' &&
            $data['tanggalselesai'] < $data['tanggalmulai']
        ) {
            notice(
                'error',
                'Tanggal selesai tidak boleh sebelum tanggal mulai.'
            );

            redirect('agenda-admin');
            exit;
        }
    }
}
