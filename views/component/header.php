
<?php
$user = Auth::user();

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if ($baseUrl === '.' || $baseUrl === '/') {
    $baseUrl = '';
}

$tema = $_SESSION['tema'] ?? 'terang';

if (!in_array($tema, ['terang', 'gelap'], true)) {
    $tema = 'terang';
}
?>

<!DOCTYPE html>
<html lang="id" data-theme="<?= h($tema) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= h($title ?? 'OSIS SMART') ?> - OSIS SMART</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="<?= h($baseUrl) ?>/assets/css/style.css?v=10">
    <link rel="stylesheet" href="<?= h($baseUrl) ?>/assets/css/landing.css?v=10">
    <link rel="stylesheet" href="<?= h($baseUrl) ?>/assets/css/dashboard.css?v=10">
    <link rel="stylesheet" href="<?= h($baseUrl) ?>/assets/css/laporan.css?v=10">

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- TEMA -->
    <style>
        html[data-theme="gelap"] body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        html[data-theme="gelap"] .app-layout,
        html[data-theme="gelap"] .app-content,
        html[data-theme="gelap"] .app-main,
        html[data-theme="gelap"] .public-main {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        html[data-theme="gelap"] .content-card,
        html[data-theme="gelap"] .setting-card,
        html[data-theme="gelap"] .ad-card,
        html[data-theme="gelap"] .ad-side-card,
        html[data-theme="gelap"] .pengaturan-card {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        html[data-theme="gelap"] h1,
        html[data-theme="gelap"] h2,
        html[data-theme="gelap"] h3,
        html[data-theme="gelap"] h4,
        html[data-theme="gelap"] p,
        html[data-theme="gelap"] label,
        html[data-theme="gelap"] td,
        html[data-theme="gelap"] th {
            color: #e2e8f0;
        }

        html[data-theme="gelap"] input,
        html[data-theme="gelap"] select,
        html[data-theme="gelap"] textarea {
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }

        html[data-theme="gelap"] input::placeholder,
        html[data-theme="gelap"] textarea::placeholder {
            color: #94a3b8 !important;
        }

        html[data-theme="gelap"] table {
            color: #e2e8f0 !important;
        }

        html[data-theme="gelap"] th,
        html[data-theme="gelap"] td {
            border-color: #334155 !important;
        }

        html[data-theme="gelap"] .pengaturan-readonly {
            background: #334155 !important;
            color: #cbd5e1 !important;
        }
    </style>
</head>

<body>

<?php if ($authenticated): ?>

    <div class="app-layout">

        <?php
        if (Auth::isAdmin()) {
            require __DIR__ . '/user/sidebar-admin.php';
        } else {
            require __DIR__ . '/user/sidebar-petugas.php';
        }
        ?>

        <div class="app-content">

            <?php require __DIR__ . '/user/navbar.php'; ?>

            <main class="app-main">

<?php else: ?>

    <?php require __DIR__ . '/landing/navbar.php'; ?>

    <main class="public-main">

<?php endif; ?>
