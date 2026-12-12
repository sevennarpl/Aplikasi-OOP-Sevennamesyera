
<?php

require_once __DIR__ . '/../Models/Agenda.php';
require_once __DIR__ . '/../Models/Dokumentasi.php';

class DashboardController
{
    private PDO $db;
    private Agenda $agenda;
    private Dokumentasi $dokumentasi;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->agenda = new Agenda($db);
        $this->dokumentasi = new Dokumentasi($db);
    }

    public function index(): void
    {
        Auth::requireLogin();

        $agenda = $this->agenda->all();
        $dokumentasi = $this->dokumentasi->all();

        if (Auth::isAdmin()) {
            renderPage(
                'Dashboard/admin',
                'Dashboard Admin',
                true,
                [
                    'agenda' => $agenda,
                    'dokumentasi' => $dokumentasi
                ]
            );
        } else {
            renderPage(
                'Dashboard/petugas',
                'Dashboard Petugas',
                true,
                [
                    'agenda' => $agenda,
                    'dokumentasi' => $dokumentasi
                ]
            );
        }
    }
}
