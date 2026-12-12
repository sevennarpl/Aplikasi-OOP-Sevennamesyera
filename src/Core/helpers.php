
<?php

// ========================================
// MENGAMANKAN OUTPUT HTML
// ========================================
function h($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}


// ========================================
// MEMBUAT ALAMAT HALAMAN
// ========================================
function linkTo(string $page): string
{
    // Pisahkan nama halaman dan parameter URL
    $parts = preg_split('/[?&]/', $page);

    $route = array_shift($parts);

    $url = 'index.php?page=' . rawurlencode($route);

    // Tambahkan parameter URL
    $params = [];

    foreach ($parts as $part) {
        if ($part === '') {
            continue;
        }

        $pair = explode('=', $part, 2);

        $key = rawurlencode($pair[0]);
        $value = rawurlencode($pair[1] ?? '');

        $params[] = $key . '=' . $value;
    }

    if (!empty($params)) {
        $url .= '&' . implode('&', $params);
    }

    return $url;
}


// ========================================
// MENGARAHKAN HALAMAN
// ========================================
function redirect(string $page): void
{
    header('Location: ' . linkTo($page));
    exit;
}


// ========================================
// MENYIMPAN NOTIFIKASI
// ========================================
function notice(string $type, string $message): void
{
    $_SESSION['notice'] = [
        'type' => $type,
        'message' => $message
    ];
}


// ========================================
// MENGAMBIL NOTIFIKASI
// ========================================
function getNotice(): ?array
{
    if (!isset($_SESSION['notice'])) {
        return null;
    }

    $message = $_SESSION['notice'];

    unset($_SESSION['notice']);

    return $message;
}


// ========================================
// MEMUAT ISI HALAMAN
// ========================================
function page(string $view, array $data = []): void
{
    $file = __DIR__ . '/../../views/' . $view . '.php';

    if (!file_exists($file)) {
        http_response_code(404);

        require __DIR__ . '/../../views/Errors/404.php';

        return;
    }

    extract($data, EXTR_SKIP);

    require $file;
}


// ========================================
// MENAMPILKAN HALAMAN DENGAN LAYOUT
// ========================================
function renderPage(
    string $view,
    string $title = 'OSIS SMART',
    bool $authenticated = false,
    array $data = []
): void {

    // Variabel untuk header dan layout
    $GLOBALS['title'] = $title;
    $GLOBALS['authenticated'] = $authenticated;

    $header = __DIR__ . '/../../views/component/header.php';
    $footer = __DIR__ . '/../../views/component/footerjs.php';

    // Periksa file header
    if (!file_exists($header)) {
        throw new RuntimeException(
            'File views/component/header.php tidak ditemukan.'
        );
    }

    // Periksa file footer
    if (!file_exists($footer)) {
        throw new RuntimeException(
            'File views/component/footerjs.php tidak ditemukan.'
        );
    }

    // Kirim data ke layout
    extract($data, EXTR_SKIP);

    // Tampilkan header
    require $header;

    // Tampilkan halaman
    page($view, $data);

    // Tampilkan footer
    require $footer;
}
