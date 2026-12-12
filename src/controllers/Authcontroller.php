
<?php

class AuthController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function login()
    {
        if (Auth::user()) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User($this->db);
            $user = $userModel->login($username, $password);

            if ($user) {
                notice('success', 'Login berhasil. Selamat datang!');
                redirect('dashboard');
            }

            notice('error', 'Username atau password salah.');
        }

        renderPage('Auth/login', 'Login', false);
    }

    public function logout()
    {
        Auth::requireLogin();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        redirect('home');
    }
}
