
<?php
$pengaturan = $pengaturan ?? [];

$namaAplikasi = $pengaturan['nama_aplikasi'] ?? 'OSIS SMART';
$deskripsi = $pengaturan['deskripsi'] ?? 'Platform pengelolaan kegiatan OSIS.';
$namaOrganisasi = $pengaturan['nama_organisasi'] ?? 'Organisasi Siswa Intra Sekolah';
$namaSekolah = $pengaturan['nama_sekolah'] ?? '';
$email = $pengaturan['email'] ?? '';
$telepon = $pengaturan['no_telepon'] ?? '';

$teleponLink = preg_replace('/[^0-9+]/', '', $telepon);
?>

<section class="contact-page">

    <!-- HERO -->
    <section class="contact-hero">
        <div class="container contact-hero-inner">

            <div class="contact-hero-content">
                <span class="contact-label">
                    <i class="fa-solid fa-headset"></i>
                    PUSAT INFORMASI
                </span>

                <h1>
                    Ada yang Ingin
                    <span>Kamu Ketahui?</span>
                </h1>

                <p>
                    <?= h($deskripsi) ?>
                    Temukan informasi organisasi dan cara
                    menghubungi pengurus OSIS melalui halaman ini.
                </p>

                <a href="<?= h(linkTo('agenda')) ?>" class="contact-hero-btn">
                    Jelajahi Kegiatan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="contact-hero-visual">
                <div class="contact-circle circle-one"></div>
                <div class="contact-circle circle-two"></div>

                <div class="contact-illustration">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <div class="contact-float-card float-card-one">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <strong>Informasi</strong>
                        <small>Lebih mudah diakses</small>
                    </div>
                </div>

                <div class="contact-float-card float-card-two">
                    <i class="fa-solid fa-users"></i>
                    <div>
                        <strong><?= h($namaAplikasi) ?></strong>
                        <small>Organisasi sekolah</small>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- INFORMASI KONTAK -->
    <section class="contact-main container">

        <div class="contact-heading">
            <span class="contact-section-label">HUBUNGI KAMI</span>
            <h2>Mari Terhubung dengan <span><?= h($namaAplikasi) ?>.</span></h2>
            <p>
                Informasi organisasi dan kontak yang dapat digunakan
                untuk mengenal lebih dekat organisasi kami.
            </p>
        </div>

        <div class="contact-content">

            <!-- INFORMASI ORGANISASI -->
            <div class="contact-info-card">

                <div class="contact-info-top">
                    <div class="contact-info-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>

                    <span>INFORMASI ORGANISASI</span>
                </div>

                <h3><?= h($namaOrganisasi) ?></h3>

                <p><?= h($deskripsi) ?></p>

                <div class="contact-detail-list">

                    <div class="contact-detail-item">
                        <div class="contact-detail-icon blue">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div>
                            <small>Organisasi</small>
                            <strong><?= h($namaOrganisasi) ?></strong>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-detail-icon purple">
                            <i class="fa-solid fa-laptop"></i>
                        </div>

                        <div>
                            <small>Nama Platform</small>
                            <strong><?= h($namaAplikasi) ?></strong>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-detail-icon cyan">
                            <i class="fa-solid fa-school"></i>
                        </div>

                        <div>
                            <small>Nama Sekolah</small>
                            <strong>
                                <?= $namaSekolah !== '' ? h($namaSekolah) : 'Belum diatur' ?>
                            </strong>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-detail-icon green">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>
                            <small>Email</small>

                            <?php if ($email !== ''): ?>
                                <a href="mailto:<?= h($email) ?>">
                                    <?= h($email) ?>
                                </a>
                            <?php else: ?>
                                <strong>Belum diatur</strong>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-detail-icon orange">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div>
                            <small>Nomor Telepon</small>

                            <?php if ($telepon !== ''): ?>
                                <a href="tel:<?= h($teleponLink) ?>">
                                    <?= h($telepon) ?>
                                </a>
                            <?php else: ?>
                                <strong>Belum diatur</strong>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

            <!-- KARTU PESAN -->
            <div class="contact-message-card">

                <div class="contact-message-decoration">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>

                <span class="contact-section-label">BUTUH INFORMASI?</span>

                <h3>Jangan Ragu untuk Bertanya!</h3>

                <p>
                    Untuk informasi lebih lanjut mengenai agenda,
                    kegiatan, dan dokumentasi OSIS, silakan
                    menghubungi pengurus OSIS di sekolah.
                </p>

                <div class="contact-message-note">
                    <i class="fa-solid fa-circle-info"></i>

                    <span>
                        Informasi kontak pada halaman ini mengikuti
                        data yang dikelola melalui dashboard admin.
                    </span>
                </div>

                <?php if ($email !== ''): ?>
                    <a href="mailto:<?= h($email) ?>" class="contact-message-btn">
                        Hubungi Melalui Email
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                <?php elseif ($telepon !== ''): ?>
                    <a href="tel:<?= h($teleponLink) ?>" class="contact-message-btn">
                        Hubungi Sekarang
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                <?php else: ?>
                    <a href="<?= h(linkTo('agenda')) ?>" class="contact-message-btn">
                        Lihat Agenda OSIS
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <!-- LINK HALAMAN -->
    <section class="contact-links">
        <div class="container">

            <div class="contact-heading">
                <span class="contact-section-label">JELAJAHI OSIS SMART</span>
                <h2>Temukan Informasi Lainnya.</h2>
                <p>
                    Kunjungi halaman berikut untuk mengenal
                    lebih jauh aktivitas dan informasi OSIS.
                </p>
            </div>

            <div class="contact-link-grid">

                <a href="<?= h(linkTo('tentang')) ?>" class="contact-link-card">
                    <div class="contact-link-icon purple">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>

                    <div>
                        <h3>Tentang OSIS SMART</h3>
                        <p>Kenali profil dan tujuan platform.</p>
                    </div>

                    <i class="fa-solid fa-arrow-right contact-link-arrow"></i>
                </a>

                <a href="<?= h(linkTo('agenda')) ?>" class="contact-link-card">
                    <div class="contact-link-icon blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div>
                        <h3>Kegiatan OSIS</h3>
                        <p>Lihat berbagai agenda kegiatan.</p>
                    </div>

                    <i class="fa-solid fa-arrow-right contact-link-arrow"></i>
                </a>

                <a href="<?= h(linkTo('dokumentasi')) ?>" class="contact-link-card">
                    <div class="contact-link-icon pink">
                        <i class="fa-solid fa-images"></i>
                    </div>

                    <div>
                        <h3>Dokumentasi</h3>
                        <p>Lihat momen kegiatan OSIS.</p>
                    </div>

                    <i class="fa-solid fa-arrow-right contact-link-arrow"></i>
                </a>

            </div>
        </div>
    </section>

    <!-- PENUTUP -->
    <section class="contact-closing container">

        <div class="contact-closing-content">
            <span><?= h($namaAplikasi) ?></span>

            <h2>Bersama, Wujudkan Organisasi yang Lebih Terarah.</h2>

            <p>
                Setiap kegiatan memiliki cerita.
                Setiap langkah menjadi bagian dari perjalanan organisasi.
            </p>

            <a href="<?= h(linkTo('home')) ?>">
                Kembali ke Beranda
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="contact-closing-icon">
            <i class="fa-solid fa-handshake-angle"></i>
        </div>

    </section>

</section>

<style>
.contact-page {
    color: #1e293b;
    overflow: hidden;
}

.contact-page * {
    box-sizing: border-box;
}

.contact-page .container {
    width: min(1160px, calc(100% - 40px));
    margin-left: auto;
    margin-right: auto;
}

/* HERO */
.contact-hero {
    position: relative;
    overflow: hidden;
    padding: 85px 0;
    color: white;
    background: linear-gradient(120deg, #101d45, #263e7d 58%, #594093);
}

.contact-hero::before,
.contact-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.05);
}

.contact-hero::before {
    width: 390px;
    height: 390px;
    top: -230px;
    right: 8%;
}

.contact-hero::after {
    width: 300px;
    height: 300px;
    bottom: -220px;
    left: 12%;
}

.contact-hero-inner {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 45px;
}

.contact-label,
.contact-section-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.contact-label {
    padding: 10px 16px;
    color: #cbd9ff;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 30px;
}

.contact-hero h1 {
    margin: 25px 0 18px;
    font-size: clamp(36px, 5vw, 57px);
    line-height: 1.13;
    font-weight: 850;
    letter-spacing: -1.5px;
}

.contact-hero h1 span {
    display: block;
    color: #a9c5ff;
}

.contact-hero-content > p {
    max-width: 530px;
    color: #d6def5;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 28px;
}

.contact-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 14px 22px;
    background: white;
    color: #263b78;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    transition: .25s;
}

.contact-hero-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(0,0,0,.2);
}

/* HERO VISUAL */
.contact-hero-visual {
    min-height: 330px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
}

.circle-one {
    width: 300px;
    height: 300px;
}

.circle-two {
    width: 225px;
    height: 225px;
    border-style: dashed;
}

.contact-illustration {
    width: 165px;
    height: 165px;
    display: grid;
    place-items: center;
    border-radius: 42px;
    color: white;
    font-size: 68px;
    background: linear-gradient(145deg, #7ba4ff, #7652c8);
    box-shadow: 0 25px 55px rgba(0,0,0,.25);
    transform: rotate(-8deg);
}

.contact-float-card {
    position: absolute;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    color: #253451;
    background: white;
    border-radius: 14px;
    box-shadow: 0 15px 35px rgba(0,0,0,.2);
}

.contact-float-card > i {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    color: #6177d0;
    background: #edf1ff;
    border-radius: 11px;
}

.contact-float-card strong,
.contact-float-card small {
    display: block;
}

.contact-float-card strong {
    font-size: 12px;
}

.contact-float-card small {
    margin-top: 4px;
    color: #8993a6;
    font-size: 10px;
}

.float-card-one {
    top: 35px;
    right: -5px;
}

.float-card-two {
    bottom: 30px;
    left: -5px;
}

/* MAIN */
.contact-main {
    padding-top: 90px;
    padding-bottom: 95px;
}

.contact-heading {
    max-width: 650px;
    margin: 0 auto 42px;
    text-align: center;
}

.contact-section-label {
    color: #667bd0;
}

.contact-heading h2 {
    margin: 13px 0;
    color: #19294f;
    font-size: clamp(27px, 3vw, 36px);
    line-height: 1.3;
    font-weight: 850;
    letter-spacing: -.7px;
}

.contact-heading h2 span {
    color: #687bd3;
}

.contact-heading > p {
    color: #78849a;
    font-size: 13px;
    line-height: 1.8;
}

.contact-content {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 24px;
}

.contact-info-card,
.contact-message-card {
    position: relative;
    overflow: hidden;
    padding: 34px;
    border-radius: 22px;
}

.contact-info-card {
    background: white;
    border: 1px solid #e9edf5;
    box-shadow: 0 12px 35px rgba(35,54,100,.05);
}

.contact-info-top {
    display: flex;
    align-items: center;
    gap: 13px;
}

.contact-info-icon {
    width: 53px;
    height: 53px;
    display: grid;
    place-items: center;
    color: #6277d0;
    background: #edf0ff;
    border-radius: 15px;
    font-size: 21px;
}

.contact-info-top > span {
    color: #78849a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.contact-info-card h3 {
    margin: 25px 0 10px;
    color: #243456;
    font-size: 23px;
}

.contact-info-card > p {
    color: #7b879a;
    font-size: 13px;
    line-height: 1.85;
}

.contact-detail-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
    margin-top: 27px;
}

.contact-detail-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    background: #f8f9fd;
    border: 1px solid #edf0f7;
    border-radius: 13px;
}

.contact-detail-icon {
    flex-shrink: 0;
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 17px;
}

.contact-detail-icon.blue {
    color: #5579d4;
    background: #eaf0ff;
}

.contact-detail-icon.purple {
    color: #8962c9;
    background: #f1eaff;
}

.contact-detail-icon.cyan {
    color: #329eb4;
    background: #e6f8fb;
}

.contact-detail-icon.green {
    color: #259b78;
    background: #e5f8f0;
}

.contact-detail-icon.orange {
    color: #d18a35;
    background: #fff3e4;
}

.contact-detail-item small,
.contact-detail-item strong {
    display: block;
}

.contact-detail-item small {
    color: #929bad;
    font-size: 11px;
    margin-bottom: 5px;
}

.contact-detail-item strong,
.contact-detail-item a {
    color: #34425d;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.contact-detail-item a:hover {
    color: #6177d0;
}

/* MESSAGE CARD */
.contact-message-card {
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: white;
    background: linear-gradient(145deg, #263d7a, #61459d);
}

.contact-message-decoration {
    position: absolute;
    top: -15px;
    right: 15px;
    color: rgba(255,255,255,.08);
    font-size: 120px;
    transform: rotate(-15deg);
}

.contact-message-card .contact-section-label {
    position: relative;
    color: #c5d4ff;
}

.contact-message-card h3 {
    position: relative;
    max-width: 350px;
    margin: 17px 0;
    font-size: 29px;
    line-height: 1.3;
}

.contact-message-card > p {
    position: relative;
    color: #d7def5;
    font-size: 13px;
    line-height: 1.9;
}

.contact-message-note {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin: 20px 0 25px;
    padding: 15px;
    border: 1px solid rgba(255,255,255,.15);
    background: rgba(255,255,255,.09);
    border-radius: 13px;
}

.contact-message-note i {
    margin-top: 3px;
    color: #b9ceff;
}

.contact-message-note span {
    color: #e0e6f9;
    font-size: 12px;
    line-height: 1.7;
}

.contact-message-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    align-self: flex-start;
    gap: 12px;
    padding: 13px 19px;
    color: #304477;
    background: white;
    border-radius: 11px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    transition: .25s;
}

.contact-message-btn:hover {
    transform: translateY(-3px);
}

/* QUICK LINKS */
.contact-links {
    padding: 80px 0;
    background: #f5f7fc;
}

.contact-link-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.contact-link-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 21px;
    background: white;
    border: 1px solid #edf0f7;
    border-radius: 17px;
    text-decoration: none;
    transition: .25s;
}

.contact-link-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(35,54,100,.08);
}

.contact-link-icon {
    flex-shrink: 0;
    width: 49px;
    height: 49px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    font-size: 19px;
}

.contact-link-icon.purple {
    color: #8660c9;
    background: #f1eaff;
}

.contact-link-icon.blue {
    color: #5779d2;
    background: #eaf0ff;
}

.contact-link-icon.pink {
    color: #d15c91;
    background: #ffedf4;
}

.contact-link-card h3 {
    margin: 0 0 6px;
    color: #2a3a5d;
    font-size: 13px;
}

.contact-link-card p {
    margin: 0;
    color: #8791a3;
    font-size: 11px;
    line-height: 1.6;
}

.contact-link-arrow {
    margin-left: auto;
    color: #8997b7;
    font-size: 13px;
}

/* CLOSING */
.contact-closing {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 80px !important;
    margin-bottom: 80px !important;
    padding: 48px 55px;
    color: white;
    background: linear-gradient(115deg, #1c326a, #59449a);
    border-radius: 24px;
}

.contact-closing-content {
    position: relative;
    z-index: 1;
    max-width: 680px;
}

.contact-closing-content > span {
    color: #c5d4ff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.contact-closing h2 {
    margin: 13px 0;
    font-size: 29px;
    line-height: 1.35;
}

.contact-closing p {
    color: #d9e1fa;
    font-size: 13px;
    line-height: 1.8;
}

.contact-closing-content a {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
    padding: 13px 19px;
    color: #304477;
    background: white;
    border-radius: 11px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    transition: .25s;
}

.contact-closing-content a:hover {
    transform: translateY(-3px);
}

.contact-closing-icon {
    position: absolute;
    right: 55px;
    top: 50%;
    transform: translateY(-50%) rotate(-12deg);
    color: rgba(255,255,255,.1);
    font-size: 150px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .contact-hero-inner {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .contact-hero-content {
        text-align: center;
    }

    .contact-hero-content > p {
        margin-left: auto;
        margin-right: auto;
    }

    .contact-content {
        grid-template-columns: 1fr;
    }

    .contact-link-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .contact-hero {
        padding: 65px 0 30px;
    }

    .contact-hero h1 {
        font-size: 38px;
    }

    .contact-hero-visual {
        min-height: 260px;
    }

    .circle-one {
        width: 245px;
        height: 245px;
    }

    .circle-two {
        width: 190px;
        height: 190px;
    }

    .contact-illustration {
        width: 130px;
        height: 130px;
        font-size: 53px;
    }

    .float-card-one {
        top: 15px;
        right: 0;
    }

    .float-card-two {
        bottom: 12px;
        left: 0;
    }

    .contact-main {
        padding-top: 65px;
        padding-bottom: 65px;
    }

    .contact-info-card,
    .contact-message-card {
        padding: 25px 20px;
    }

    .contact-info-card h3 {
        font-size: 20px;
    }

    .contact-message-card h3 {
        font-size: 25px;
    }

    .contact-links {
        padding: 65px 0;
    }

    .contact-link-card {
        padding: 17px;
    }

    .contact-closing {
        padding: 35px 25px;
        margin-top: 60px !important;
        margin-bottom: 60px !important;
    }

    .contact-closing h2 {
        font-size: 24px;
    }

    .contact-closing-icon {
        right: -15px;
        top: 15px;
        transform: none;
        font-size: 90px;
    }
}
</style>
