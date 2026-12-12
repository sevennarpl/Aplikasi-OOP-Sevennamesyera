<?php

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return self::check()
            && self::user()['role'] === 'admin';
    }

    public static function isPetugas(): bool
    {
        return self::check()
            && self::user()['role'] === 'petugas';
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);
            require __DIR__ . '/../../views/Errors/403.php';
            exit;
        }
    }

    public static function token(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_token'];
    }

    public static function verify(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_token'] ?? '';

            if (!hash_equals($_SESSION['_token'] ?? '', $token)) {
                http_response_code(419);
                exit('Token tidak valid. Silakan muat ulang halaman.');
            }
        }
    }
}