
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">OS</div>
        <div>
            <strong>OSIS SMART</strong>
            <small>Administrator</small>
        </div>
    </div>

    <div class="sidebar-label">MENU UTAMA</div>

    <a href="<?= linkTo('dashboard') ?>" class="sidebar-link">
        <span>▦</span> Dashboard
    </a>

    <a href="<?= linkTo('agenda-admin') ?>" class="sidebar-link">
        <span>▤</span> Agenda
    </a>

    <a href="<?= linkTo('perlengkapan-admin') ?>" class="sidebar-link">
        <span>▧</span> Perlengkapan Kegiatan
    </a>

    <a href="<?= linkTo('kalender') ?>" class="sidebar-link">
        <span>▦</span> Kalender
    </a>

    <a href="<?= linkTo('dokumentasi-admin') ?>" class="sidebar-link">
        <span>▧</span> Dokumentasi
    </a>

    <a href="<?= linkTo('laporan') ?>" class="sidebar-link">
        <span>▤</span> Laporan
    </a>

    <div class="sidebar-label">DATA MASTER</div>

    <a href="<?= linkTo('user') ?>" class="sidebar-link">
        <span>♙</span> Kelola User
    </a>

    <a href="<?= linkTo('kategori') ?>" class="sidebar-link">
        <span>▦</span> Kategori
    </a>

    <a href="<?= linkTo('lokasi') ?>" class="sidebar-link">
        <span>⌖</span> Lokasi
    </a>

    <div class="sidebar-label">PENGATURAN</div>

    <a href="<?= linkTo('profil') ?>" class="sidebar-link">
        <span>♙</span> Profil
    </a>

    <a href="<?= linkTo('pengaturan') ?>" class="sidebar-link">
        <span>⚙</span> Pengaturan
    </a>

    <a href="<?= linkTo('logout') ?>"
       class="sidebar-link logout-link"
       onclick="return confirm('Yakin ingin logout?')">
        <span>↪</span> Logout
    </a>
</aside>
