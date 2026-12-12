
<?php
$hariIni = date('Y-m-d');

$fotoHero = 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=90';
$fotoDokumentasiDefault = 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=85';
?>

<!-- HERO -->
<section class="hero-section hero-modern">
    <div class="hero-background"
         style="background-image:url('<?= h($fotoHero) ?>')"></div>
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <div class="hero-text">
            <span class="hero-label">ORGANISASI SISWA INTRA SEKOLAH</span>

            <h1>
                Wujudkan Ide.
                <br>
                Ciptakan <span>Perubahan.</span>
            </h1>

            <p>
                Satu langkah kecil untuk menciptakan lingkungan sekolah
                yang aktif, kreatif, dan inspiratif.
            </p>

            <div class="hero-buttons">
                <a href="<?= linkTo('agenda') ?>" class="btn-primary">
                    Jelajahi Kegiatan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="<?= linkTo('tentang') ?>" class="btn-outline">
                    Tentang OSIS
                </a>
            </div>
        </div>
    </div>

    <div class="hero-bottom-label">
        <span>OSIS SMART</span>
        <span>BERGERAK • BERKARYA • BERDAMPAK</span>
    </div>
</section>


<!-- PENGANTAR -->
<section class="intro-section">
    <div class="container intro-inner">
        <div class="intro-label">
            <span class="section-number">01</span>
            <span>TENTANG KAMI</span>
        </div>

        <div class="intro-content">
            <h2>
                Bukan sekadar organisasi,
                tetapi tempat untuk <span>bertumbuh bersama.</span>
            </h2>

            <p>
                OSIS menjadi ruang bagi siswa untuk mengembangkan potensi,
                membangun kepemimpinan, dan menghadirkan kegiatan positif
                di lingkungan sekolah.
            </p>

            <a href="<?= linkTo('tentang') ?>" class="text-link">
                Kenali OSIS Kami
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>



<!-- PENGINGAT -->
<section class="reminder-section home-section">
    <div class="container">

        <div class="modern-section-heading">
            <div>
                <span class="section-kicker">02 / JADWAL KEGIATAN</span>
                <h2>Jangan Sampai Terlewat!</h2>
                <p>Catat tanggalnya dan bersiap menjadi bagian dari kegiatan OSIS.</p>
            </div>

            <a href="<?= linkTo('agenda') ?>" class="text-link">
                Semua Agenda
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($pengingat)): ?>

            <div class="modern-reminder-list">

                <?php foreach ($pengingat as $item): ?>

                    <?php
                    $tanggalAgenda = $item['tanggalmulai'] ?? '';
                    $selisihHari = null;

                    if ($tanggalAgenda) {
                        $tanggal1 = new DateTime(date('Y-m-d'));
                        $tanggal2 = new DateTime($tanggalAgenda);

                        $selisihHari = (int) $tanggal1
                            ->diff($tanggal2)
                            ->format('%r%a');
                    }

                    if ($selisihHari === 0) {
                        $labelHari = 'Hari Ini';
                        $kelasHari = 'today';
                        $ikonHari = 'fa-bolt';
                    } elseif ($selisihHari === 1) {
                        $labelHari = 'Besok';
                        $kelasHari = 'tomorrow';
                        $ikonHari = 'fa-clock';
                    } elseif ($selisihHari !== null && $selisihHari > 1) {
                        $labelHari = $selisihHari . ' Hari Lagi';
                        $kelasHari = 'upcoming';
                        $ikonHari = 'fa-calendar-check';
                    } else {
                        $labelHari = 'Sudah Lewat';
                        $kelasHari = 'past';
                        $ikonHari = 'fa-calendar-xmark';
                    }
                    ?>

                    <article class="modern-reminder-item <?= h($kelasHari) ?>">

                        <div class="reminder-icon-box">
                            <i class="fa-solid <?= h($ikonHari) ?>"></i>
                        </div>

                        <div class="modern-reminder-date">
                            <span class="reminder-day-badge <?= h($kelasHari) ?>">
                                <?= h($labelHari) ?>
                            </span>

                            <strong>
                                <?= $tanggalAgenda
                                    ? date('d M Y', strtotime($tanggalAgenda))
                                    : '-' ?>
                            </strong>
                        </div>

                        <div class="modern-reminder-name">
                            <h3><?= h($item['namaagenda'] ?? 'Agenda OSIS') ?></h3>

                            <span class="reminder-time">
                                <i class="fa-regular fa-clock"></i>
                                <?= h($item['waktumulai'] ?? '-') ?>
                            </span>
                        </div>

                        <a href="<?= linkTo('agenda') ?>"
                           class="reminder-link"
                           aria-label="Lihat agenda">

                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="modern-empty reminder-empty">
                <div class="empty-icon">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>

                <h3>Belum Ada Agenda Terdekat</h3>
                <p>Jadwal kegiatan OSIS akan muncul di sini.</p>
            </div>

        <?php endif; ?>

    </div>
</section>



<!-- AGENDA -->
<section class="home-agenda-section home-section">
    <div class="container">

        <div class="modern-section-heading">
            <div>
                <span class="section-kicker">03 / KEGIATAN</span>
                <h2>Program & Kegiatan</h2>
                <p>Berbagai aktivitas yang menjadi bagian dari perjalanan OSIS.</p>
            </div>

            <a href="<?= linkTo('agenda') ?>" class="text-link">
                Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($agenda)): ?>
            <div class="modern-agenda-list">

                <?php foreach (array_slice($agenda, 0, 4) as $index => $item): ?>
                    <?php
                    $tanggal = !empty($item['tanggalmulai'])
                        ? date('d M Y', strtotime($item['tanggalmulai']))
                        : '-';
                    ?>

                    <article class="modern-agenda-item">
                        <span class="agenda-index">
                            0<?= $index + 1 ?>
                        </span>

                        <div class="agenda-main">
                            <h3><?= h($item['namaagenda'] ?? '') ?></h3>

                            <div class="agenda-detail">
                                <span>
                                    <i class="fa-regular fa-calendar"></i>
                                    <?= h($tanggal) ?>
                                </span>

                                <span>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?= h($item['namalokasi'] ?? 'Lokasi belum ditentukan') ?>
                                </span>
                            </div>
                        </div>

                        <span class="agenda-status">
                            <?= h($item['status'] ?? 'Agenda') ?>
                        </span>

                        <a href="<?= linkTo('agenda') ?>" class="agenda-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </article>
                <?php endforeach; ?>

            </div>
        <?php else: ?>
            <div class="modern-empty">
                <p>Belum ada kegiatan yang tersedia.</p>
            </div>
        <?php endif; ?>

    </div>
</section>


<!-- BANNER -->
<section class="modern-cta">
    <div class="container modern-cta-inner">
        <div>
            <span>BERSAMA OSIS SMART</span>
            <h2>Setiap ide punya kesempatan untuk menjadi nyata.</h2>
            <p>Mari ikut berpartisipasi dan menjadi bagian dari perubahan positif.</p>
        </div>

        <a href="<?= linkTo('agenda') ?>" class="cta-button">
            Mulai Jelajahi
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>


<!-- DOKUMENTASI -->
<section class="home-documentation-section home-section">
    <div class="container">

        <div class="modern-section-heading">
            <div>
                <span class="section-kicker">04 / GALERI</span>
                <h2>Potongan Cerita Kami</h2>
                <p>Beberapa momen dari kegiatan dan perjalanan OSIS.</p>
            </div>

            <a href="<?= linkTo('dokumentasi') ?>" class="text-link">
                Buka Galeri <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($dokumentasi)): ?>
            <div class="modern-gallery">
                <?php foreach (array_slice($dokumentasi, 0, 3) as $item): ?>
                    <?php
                    $jenis = $item['jenis'] ?? 'foto';

                    $foto = $fotoDokumentasiDefault;

                    if ($jenis === 'foto' && !empty($item['namafile'])) {
                        $foto = 'storage/uploads/dokumentasi/' .
                            rawurlencode(basename($item['namafile']));
                    }
                    ?>

                    <article class="modern-gallery-item">
                        <?php if ($jenis === 'foto'): ?>
                            <img
                                src="<?= h($foto) ?>"
                                alt="<?= h($item['namaagenda'] ?? 'Dokumentasi OSIS') ?>"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='<?= h($fotoDokumentasiDefault) ?>';"
                            >
                        <?php else: ?>
                            <div class="gallery-video">
                                <i class="fa-solid fa-circle-play"></i>
                                <span>Dokumentasi Video</span>
                            </div>
                        <?php endif; ?>

                        <div class="gallery-caption">
                            <span><?= h($jenis === 'foto' ? 'FOTO KEGIATAN' : 'VIDEO KEGIATAN') ?></span>
                            <h3><?= h($item['namaagenda'] ?? 'Dokumentasi OSIS') ?></h3>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="modern-empty">
                <p>Dokumentasi kegiatan belum tersedia.</p>
            </div>
        <?php endif; ?>

    </div>
</section>
