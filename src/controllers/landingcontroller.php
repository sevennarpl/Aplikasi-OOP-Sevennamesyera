
<?php

require_once __DIR__ . '/../Models/Pengaturan.php';

class LandingController
{
    private $agenda;
    private $dokumentasi;
    private $pengaturan;

    public function __construct()
    {
        $db = Database::getConnection();

        $this->agenda = new Agenda($db);
        $this->dokumentasi = new Dokumentasi($db);
        $this->pengaturan = new Pengaturan($db);
    }

    // HALAMAN BERANDA
    public function home()
    {
        $agenda = $this->agenda->all();
        $dokumentasi = $this->dokumentasi->all();

        $hariIni = new DateTime('today');
        $pengingat = [];

        foreach ($agenda as $item) {
            if (empty($item['tanggalmulai'])) {
                continue;
            }

            try {
                $tanggalAgenda = new DateTime($item['tanggalmulai']);
                $tanggalAgenda->setTime(0, 0, 0);

                if ($tanggalAgenda >= $hariIni) {
                    $pengingat[] = $item;
                }

            } catch (Exception $e) {
                continue;
            }
        }

        usort($pengingat, function ($a, $b) {
            return strtotime($a['tanggalmulai'])
                <=> strtotime($b['tanggalmulai']);
        });

        $pengingat = array_slice($pengingat, 0, 3);

        renderPage(
            'Landing/home',
            'Beranda',
            false,
            compact('agenda', 'pengingat', 'dokumentasi')
        );
    }

    // HALAMAN DAFTAR AGENDA
    public function agenda()
    {
        $agenda = $this->agenda->all();

        renderPage(
            'Landing/agenda',
            'Kegiatan OSIS',
            false,
            compact('agenda')
        );
    }

    // HALAMAN DETAIL AGENDA
    public function detailAgenda()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $detail = $this->agenda->find($id);

        if (!$detail) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        renderPage(
            'Landing/detailagenda',
            'Detail Kegiatan',
            false,
            compact('detail')
        );
    }

    // HALAMAN DOKUMENTASI
    public function dokumentasi()
    {
        $dokumentasi = $this->dokumentasi->all();

        renderPage(
            'Landing/dokumentasi',
            'Dokumentasi',
            false,
            compact('dokumentasi')
        );
    }

    // HALAMAN TENTANG
    public function tentang()
    {
        renderPage(
            'Landing/tentang',
            'Tentang OSIS',
            false
        );
    }

    // HALAMAN KONTAK
    public function kontak()
    {
        // Ambil informasi yang telah disimpan admin
        $pengaturan = $this->pengaturan->get();

        renderPage(
            'Landing/kontak',
            'Kontak',
            false,
            compact('pengaturan')
        );
    }
}
