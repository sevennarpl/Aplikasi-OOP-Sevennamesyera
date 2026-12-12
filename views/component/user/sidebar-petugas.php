
<aside class="sidebar" id="sidebar">

    <!-- BRAND -->
    <div class="sidebar-brand">
        <div class="brand-logo">OS</div>
        <div>
            <strong>OSIS SMART</strong>
            <small>Panel Petugas</small>
        </div>
    </div>

    <!-- MENU UTAMA -->
    <div class="sidebar-label">MENU UTAMA</div>

    <a href="<?= linkTo('dashboard') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-house"></i></span>
        Dashboard
    </a>

    <a href="<?= linkTo('agenda-petugas') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-calendar-days"></i></span>
        Agenda
    </a>

    <!-- MENU BARU -->
    <a href="<?= linkTo('perlengkapan-petugas') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-box-open"></i></span>
        Perlengkapan Kegiatan
    </a>

    <a href="<?= linkTo('kalender') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-calendar-week"></i></span>
        Kalender
    </a>

    <a href="<?= linkTo('dokumentasi-admin') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-images"></i></span>
        Dokumentasi
    </a>

    <a href="<?= linkTo('laporan') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-file-lines"></i></span>
        Laporan
    </a>

    <!-- AKUN -->
    <div class="sidebar-label">AKUN</div>

    <a href="<?= linkTo('profil') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-user"></i></span>
        Profil Saya
    </a>

    <!-- PENGATURAN -->
    <div class="sidebar-label">PENGATURAN</div>

    <a href="<?= linkTo('pengaturan') ?>" class="sidebar-link">
        <span><i class="fa-solid fa-gear"></i></span>
        Pengaturan
    </a>

    <!-- LOGOUT -->
    <a href="<?= linkTo('logout') ?>"
       class="sidebar-link logout-link"
       onclick="return confirm('Yakin ingin logout?')">
        <span><i class="fa-solid fa-right-from-bracket"></i></span>
        Logout
    </a>

    <!-- FOOTER -->
    <div class="sidebar-footer">
        <div class="sidebar-footer-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div>
            <strong>OSIS SMART</strong>
            <small>Panel Petugas</small>
        </div>
    </div>

</aside>
