
<?php

require_once __DIR__ . '/../Core/Auth.php';

class KalenderController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): void
    {
        Auth::requireLogin();

        $query = $this->db->query("
            SELECT
                a.idagenda,
                a.namaagenda,
                a.tanggalmulai,
                a.tanggalselesai,
                a.waktumulai,
                a.waktuselesai,
                a.status,
                k.namakategori,
                l.namalokasi
            FROM agenda a
            LEFT JOIN kategori k ON a.idkategori = k.idkategori
            LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
            ORDER BY a.tanggalmulai ASC
        ");

        $agenda = $query->fetchAll(PDO::FETCH_ASSOC);

        renderPage(
            'Kalender/index',
            'Kalender Agenda',
            true,
            ['agenda' => $agenda]
        );
    }
}
