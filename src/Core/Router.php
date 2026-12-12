
<?php

class Router
{
    public function dispatch(): void
    {
        // Memeriksa token keamanan setiap form POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::verify();
        }

        // Mengambil koneksi database
        $db = Database::getConnection();

        // Menjalankan controller aplikasi
        $controller = new AppController($db);
        $controller->dispatch();
    }
}
