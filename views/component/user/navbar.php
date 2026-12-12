
<?php
$user = Auth::user();

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if ($baseUrl === '.' || $baseUrl === '/') {
    $baseUrl = '';
}

$fotoProfil = !empty($user['foto'])
    ? $baseUrl . '/' . ltrim($user['foto'], '/\\')
    : $baseUrl . '/assets/images/default/user.png';
?>

<header class="dashboard-navbar">

    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="navbar-title">
        <span>OSIS SMART</span>
        <small>Panel <?= ucfirst(h($user['role'])) ?></small>
    </div>

    <div class="navbar-profile">

        <img
            src="<?= h($fotoProfil) ?>"
            alt="Foto profil"
            onerror="this.onerror=null;this.src='<?= h($baseUrl) ?>/assets/images/default/user.png';"
        >

        <div>
            <strong><?= h($user['namauser']) ?></strong>
            <small><?= ucfirst(h($user['role'])) ?></small>
        </div>

    </div>

</header>
