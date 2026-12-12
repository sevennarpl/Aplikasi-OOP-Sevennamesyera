
<?php

require_once __DIR__ . '/../Core/Auth.php';

class AppController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function dispatch(): void
    {
        $page = $_GET['page'] ?? 'home';

        $routes = [
            'home' => ['LandingController', 'home'],
            'agenda' => ['LandingController', 'agenda'],
            'detailagenda' => ['LandingController', 'detailAgenda'],
            'dokumentasi' => ['LandingController', 'dokumentasi'],
            'tentang' => ['LandingController', 'tentang'],
            'kontak' => ['LandingController', 'kontak'],

            'login' => ['AuthController', 'login'],
            'logout' => ['AuthController', 'logout'],

            'dashboard' => ['DashboardController', 'index'],

            'user' => ['UserController', 'index'],
            'kategori' => ['KategoriController', 'index'],
            'lokasi' => ['LokasiController', 'index'],

            'agenda-admin' => ['AgendaController', 'index'],
            'agenda-petugas' => ['AgendaPetugasController', 'index'],

            'perlengkapan-petugas' => ['PerlengkapanPetugasController', 'index'],
            'perlengkapan-admin' => ['PerlengkapanAdminController', 'index'],

            'dokumentasi-admin' => ['DokumentasiController', 'index'],

            'kalender' => ['KalenderController', 'index'],
            'laporan' => ['LaporanController', 'index'],
            'profil' => ['ProfilController', 'index'],
            'pengaturan' => ['PengaturanController', 'index'],
        ];

        if (!isset($routes[$page])) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        [$controllerName, $action] = $routes[$page];

        $actionRoutes = [
            'user' => [
                'index', 'create', 'store',
                'edit', 'update', 'show', 'delete'
            ],

            'kategori' => [
                'index', 'create', 'store',
                'edit', 'update', 'show', 'delete'
            ],

            'lokasi' => [
                'index', 'create', 'store',
                'edit', 'update', 'show', 'delete'
            ],

            'profil' => [
                'index', 'update'
            ],

            'perlengkapan-petugas' => [
                'index',
                'store',
                'delete',
                'edit',
                'update'
            ],

            'perlengkapan-admin' => [
                'index',
                'review'
            ],
        ];

        if (isset($actionRoutes[$page])) {
            $requestedAction = $_GET['action'] ?? 'index';

            if (!in_array($requestedAction, $actionRoutes[$page], true)) {
                http_response_code(404);
                require __DIR__ . '/../../views/Errors/404.php';
                return;
            }

            $action = $requestedAction;
        }

        $file = __DIR__ . '/' . $controllerName . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            exit(
                'File controller tidak ditemukan: ' .
                htmlspecialchars($file)
            );
        }

        require_once $file;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            exit(
                'Class tidak ditemukan: ' .
                htmlspecialchars($controllerName)
            );
        }

        $controller = new $controllerName($this->db);

        if (!method_exists($controller, $action)) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        $method = new ReflectionMethod($controller, $action);

        if (!$method->isPublic()) {
            http_response_code(404);
            require __DIR__ . '/../../views/Errors/404.php';
            return;
        }

        $controller->$action();
    }
}
