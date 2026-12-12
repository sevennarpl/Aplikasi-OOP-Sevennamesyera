
<header class="public-navbar">
    <div class="container navbar-inner">

        <a href="<?= linkTo('home') ?>" class="brand">
            <div class="brand-logo">OS</div>
            <div>
                <strong>OSIS SMART</strong>
                <small>Organisasi Siswa Intra Sekolah</small>
            </div>
        </a>

        <button class="menu-toggle" id="menuToggle">☰</button>

        <nav class="public-menu" id="publicMenu">
            <a href="<?= linkTo('home') ?>">Beranda</a>
            <a href="<?= linkTo('agenda') ?>">Kegiatan</a>
            <a href="<?= linkTo('dokumentasi') ?>">Galeri</a>
            <a href="<?= linkTo('tentang') ?>">Tentang</a>
            <a href="<?= linkTo('kontak') ?>">Kontak</a>
            <a href="<?= linkTo('login') ?>" class="nav-login">Login</a>
        </nav>

    </div>
</header>
