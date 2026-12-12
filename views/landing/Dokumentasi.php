
<?php
$dokumentasi = $dokumentasi ?? [];

$totalFoto = 0;
$totalVideo = 0;

foreach ($dokumentasi as $item) {
    $jenisItem = strtolower($item['jenis'] ?? '');

    if ($jenisItem === 'foto') {
        $totalFoto++;
    } elseif ($jenisItem === 'video') {
        $totalVideo++;
    }
}
?>

<style>
/* =========================================
   OSIS SMART - PHOTO GALLERY
   MASONRY STYLE
========================================= */

.public-documentation-page {
    background: #f8faff;
    color: #172554;
    min-height: 100vh;
    padding-bottom: 90px;
}

.public-documentation-page * {
    box-sizing: border-box;
}

/* HERO */

.documentation-hero {
    min-height: 390px;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    background:
        linear-gradient(110deg, rgba(15,23,62,.96), rgba(49,46,129,.84)),
        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1800&q=85')
        center/cover;
}

.documentation-hero::before,
.documentation-hero::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    pointer-events: none;
}

.documentation-hero::before {
    width: 430px;
    height: 430px;
    right: 7%;
    top: -190px;
}

.documentation-hero::after {
    width: 320px;
    height: 320px;
    right: 15%;
    bottom: -220px;
}

.documentation-hero-content {
    width: min(1150px, 90%);
    margin: auto;
    padding: 75px 0;
    position: relative;
    z-index: 2;
    color: white;
}

.documentation-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 15px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.10);
    color: #ddd6fe;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.documentation-hero h1 {
    max-width: 720px;
    margin: 23px 0 15px;
    color: white;
    font-size: clamp(38px, 6vw, 65px);
    line-height: 1.08;
    font-weight: 850;
    letter-spacing: -2px;
}

.documentation-hero h1 span {
    color: #a5b4fc;
}

.documentation-hero p {
    max-width: 570px;
    color: #dbeafe;
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

.documentation-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    margin-top: 28px;
    padding: 13px 20px;
    border-radius: 10px;
    background: white;
    color: #4338ca;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    transition: .25s;
}

.documentation-hero-btn:hover {
    background: #c7d2fe;
    color: #312e81;
    transform: translateY(-3px);
}

/* STATISTIK */

.documentation-stats {
    width: min(1150px, 90%);
    margin: -42px auto 0;
    position: relative;
    z-index: 5;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.documentation-stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 21px;
    background: white;
    border: 1px solid #edf0f7;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(15,23,42,.06);
}

.documentation-stat-icon {
    width: 47px;
    height: 47px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 19px;
}

.documentation-stat-card:nth-child(2) .documentation-stat-icon {
    background: #ecfdf5;
    color: #059669;
}

.documentation-stat-card:nth-child(3) .documentation-stat-icon {
    background: #fff7ed;
    color: #ea580c;
}

.documentation-stat-card strong {
    display: block;
    font-size: 23px;
    color: #172554;
    font-weight: 850;
}

.documentation-stat-card small {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 600;
}

/* GALERI HEADING */

.public-documentation {
    width: min(1150px, 90%);
    margin: 75px auto 0;
}

.documentation-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.documentation-heading > div:first-child > span {
    color: #6366f1;
    font-size: 11px;
    font-weight: 850;
    letter-spacing: 2px;
}

.documentation-heading h2 {
    margin: 9px 0;
    color: #172554;
    font-size: clamp(27px, 4vw, 36px);
    font-weight: 850;
    letter-spacing: -1px;
}

.documentation-heading p {
    margin: 0;
    color: #8490a5;
    font-size: 14px;
    line-height: 1.7;
}

.documentation-total {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 12px 16px;
    border: 1px solid #e8ebf3;
    border-radius: 12px;
    background: white;
    color: #4f46e5;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}

/* TOOLBAR */

.documentation-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 15px;
    margin-bottom: 30px;
    background: white;
    border: 1px solid #e8ebf3;
    border-radius: 15px;
}

.documentation-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.filter-btn {
    padding: 10px 17px;
    border: 1px solid #e2e8f0;
    border-radius: 30px;
    background: white;
    color: #64748b;
    font: inherit;
    font-size: 12px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s;
}

.filter-btn:hover {
    border-color: #a5b4fc;
    color: #4f46e5;
}

.filter-btn.active {
    background: #4f46e5;
    border-color: #4f46e5;
    color: white;
    box-shadow: 0 5px 14px rgba(79,70,229,.20);
}

.documentation-search {
    position: relative;
    flex: 1;
    max-width: 340px;
    min-width: 220px;
}

.documentation-search i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.documentation-search input {
    width: 100%;
    height: 44px;
    padding: 0 15px 0 43px;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    outline: none;
    background: #f8fafc;
    color: #1e293b;
    font: inherit;
    font-size: 13px;
}

.documentation-search input:focus {
    border-color: #818cf8;
    background: white;
    box-shadow: 0 0 0 3px rgba(99,102,241,.10);
}

/* MASONRY GALLERY */

.documentation-grid {
    columns: 3 280px;
    column-gap: 20px;
}

.documentation-card {
    display: inline-block;
    width: 100%;
    position: relative;
    overflow: hidden;
    margin: 0 0 20px;
    break-inside: avoid;
    border-radius: 17px;
    background: #e0e7ff;
    box-shadow: 0 7px 22px rgba(15,23,42,.07);
    cursor: default;
    transition: .3s ease;
}

.documentation-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 35px rgba(30,41,89,.15);
}

.documentation-media {
    position: relative;
    width: 100%;
    min-height: 180px;
    overflow: hidden;
    background: #dbeafe;
}

/* Ukuran foto bervariasi */

.documentation-card:nth-child(5n + 1) .documentation-media {
    height: 270px;
}

.documentation-card:nth-child(5n + 2) .documentation-media {
    height: 210px;
}

.documentation-card:nth-child(5n + 3) .documentation-media {
    height: 320px;
}

.documentation-card:nth-child(5n + 4) .documentation-media {
    height: 230px;
}

.documentation-card:nth-child(5n + 5) .documentation-media {
    height: 285px;
}

.documentation-media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
    cursor: zoom-in;
}

.documentation-card:hover .documentation-media img {
    transform: scale(1.07);
}

/* OVERLAY FOTO */

.documentation-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 22px;
    background: linear-gradient(
        to top,
        rgba(10,18,45,.88),
        rgba(10,18,45,.15) 55%,
        transparent
    );
    opacity: 0;
    transition: .3s ease;
    pointer-events: none;
}

.documentation-card:hover .documentation-overlay {
    opacity: 1;
}

.documentation-overlay h3 {
    margin: 0 0 7px;
    color: white;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.4;
}

.documentation-overlay p {
    margin: 0;
    color: #e2e8f0;
    font-size: 12px;
    line-height: 1.6;
}

.documentation-overlay span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 12px;
    color: #c7d2fe;
    font-size: 11px;
    font-weight: 700;
}

/* TOMBOL PREVIEW */

.image-view-btn {
    position: absolute;
    top: 13px;
    right: 13px;
    z-index: 3;
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 11px;
    background: rgba(15,23,62,.72);
    color: white;
    cursor: pointer;
    opacity: 0;
    transform: translateY(5px);
    transition: .25s;
}

.documentation-card:hover .image-view-btn {
    opacity: 1;
    transform: translateY(0);
}

.image-view-btn:hover {
    background: #4f46e5;
}

/* VIDEO */

.documentation-media video {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    background: #111827;
}

.video-label {
    position: absolute;
    top: 13px;
    left: 13px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 20px;
    background: rgba(15,23,62,.85);
    color: white;
    font-size: 10px;
    font-weight: 800;
    pointer-events: none;
}

/* KETERANGAN VIDEO */

.video-information {
    padding: 15px 17px;
    background: white;
}

.video-information h3 {
    margin: 0 0 6px;
    color: #172554;
    font-size: 15px;
    font-weight: 800;
}

.video-information p {
    margin: 0;
    color: #8490a5;
    font-size: 12px;
    line-height: 1.6;
}

/* EMPTY STATE */

.documentation-empty {
    column-span: all;
    padding: 65px 20px;
    text-align: center;
    background: white;
    border: 1px dashed #cbd5e1;
    border-radius: 18px;
}

.documentation-empty i {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    margin: 0 auto 18px;
    border-radius: 20px;
    background: #eef2ff;
    color: #6366f1;
    font-size: 25px;
}

.documentation-empty h3 {
    margin: 0 0 8px;
    color: #1e293b;
    font-size: 18px;
}

.documentation-empty p {
    margin: 0;
    color: #94a3b8;
    font-size: 13px;
}

.documentation-no-result {
    display: none;
    padding: 45px 20px;
    text-align: center;
    color: #94a3b8;
}

.documentation-no-result > i {
    display: block;
    margin-bottom: 14px;
    font-size: 30px;
}

.documentation-no-result h3 {
    color: #334155;
    font-size: 17px;
}

/* MODAL FOTO */

.documentation-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background: rgba(9,15,35,.94);
    opacity: 0;
    visibility: hidden;
    transition: .25s;
}

.documentation-modal.show {
    opacity: 1;
    visibility: visible;
}

.documentation-modal img {
    display: block;
    max-width: min(100%, 1100px);
    max-height: 85vh;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0,0,0,.3);
}

.modal-close {
    position: absolute;
    top: 25px;
    right: 30px;
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    background: rgba(255,255,255,.1);
    color: white;
    font-size: 19px;
    cursor: pointer;
    transition: .2s;
}

.modal-close:hover {
    background: #4f46e5;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .documentation-grid {
        columns: 2 240px;
    }
}

@media (max-width: 650px) {
    .documentation-hero {
        min-height: 350px;
    }

    .documentation-hero-content {
        padding: 65px 0;
    }

    .documentation-hero h1 {
        letter-spacing: -1px;
    }

    .documentation-hero p {
        font-size: 14px;
    }

    .documentation-stats {
        margin-top: -25px;
        gap: 9px;
    }

    .documentation-stat-card {
        padding: 12px 9px;
        gap: 8px;
        flex-direction: column;
        align-items: flex-start;
    }

    .documentation-stat-icon {
        width: 35px;
        height: 35px;
        font-size: 13px;
    }

    .documentation-stat-card strong {
        font-size: 18px;
    }

    .documentation-stat-card small {
        font-size: 10px;
    }

    .public-documentation {
        margin-top: 55px;
    }

    .documentation-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .documentation-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .documentation-search {
        min-width: 100%;
        max-width: none;
    }

    .documentation-filters {
        gap: 7px;
    }

    .filter-btn {
        padding: 9px 13px;
        font-size: 11px;
    }

    .documentation-grid {
        columns: 2 140px;
        column-gap: 11px;
    }

    .documentation-card {
        margin-bottom: 11px;
        border-radius: 12px;
    }

    .documentation-card:nth-child(n) .documentation-media {
        height: 190px;
        min-height: 150px;
    }

    .documentation-overlay {
        padding: 12px;
        opacity: 1;
        background: linear-gradient(
            to top,
            rgba(10,18,45,.82),
            transparent 75%
        );
    }

    .documentation-overlay h3 {
        font-size: 12px;
    }

    .documentation-overlay p {
        font-size: 10px;
    }

    .documentation-overlay span {
        font-size: 9px;
    }

    .image-view-btn {
        width: 32px;
        height: 32px;
        opacity: 1;
        transform: none;
        font-size: 11px;
    }

    .video-information {
        padding: 11px;
    }

    .video-information h3 {
        font-size: 12px;
    }

    .video-information p {
        font-size: 10px;
    }

    .documentation-modal {
        padding: 15px;
    }

    .modal-close {
        top: 15px;
        right: 15px;
    }
}
</style>


<div class="public-documentation-page">

    <!-- HERO -->
    <section class="documentation-hero">
        <div class="documentation-hero-content">

            <span class="documentation-label">
                <i class="fa-solid fa-camera"></i>
                GALERI OSIS SMART
            </span>

            <h1>
                Setiap Momen,
                <br>
                <span>Menjadi Kenangan.</span>
            </h1>

            <p>
                Setiap kegiatan memiliki cerita yang berharga.
                Jelajahi berbagai dokumentasi perjalanan OSIS,
                mulai dari kegiatan sekolah, program kerja,
                hingga momen kebersamaan yang penuh inspirasi.
            </p>

            <a href="#galeri" class="documentation-hero-btn">
                Jelajahi Galeri
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>
    </section>


    <!-- STATISTIK -->
    <section class="documentation-stats">

        <div class="documentation-stat-card">
            <div class="documentation-stat-icon">
                <i class="fa-solid fa-images"></i>
            </div>
            <div>
                <strong><?= count($dokumentasi) ?></strong>
                <small>Total Dokumentasi</small>
            </div>
        </div>

        <div class="documentation-stat-card">
            <div class="documentation-stat-icon">
                <i class="fa-regular fa-image"></i>
            </div>
            <div>
                <strong><?= $totalFoto ?></strong>
                <small>Dokumentasi Foto</small>
            </div>
        </div>

        <div class="documentation-stat-card">
            <div class="documentation-stat-icon">
                <i class="fa-solid fa-video"></i>
            </div>
            <div>
                <strong><?= $totalVideo ?></strong>
                <small>Dokumentasi Video</small>
            </div>
        </div>

    </section>


    <!-- GALERI -->
    <section class="public-documentation" id="galeri">

        <div class="documentation-heading">

            <div>
                <span>OUR MEMORIES</span>
                <h2>Galeri Kenangan</h2>
                <p>
                    Cerita di balik setiap kegiatan dan momen
                    kebersamaan keluarga besar OSIS.
                </p>
            </div>

            <div class="documentation-total">
                <i class="fa-solid fa-photo-film"></i>
                <span><?= count($dokumentasi) ?> Dokumentasi</span>
            </div>

        </div>


        <!-- FILTER DAN PENCARIAN -->
        <div class="documentation-toolbar">

            <div class="documentation-filters">

                <button type="button"
                    class="filter-btn active"
                    data-filter="semua">
                    Semua
                </button>

                <button type="button"
                    class="filter-btn"
                    data-filter="foto">
                    <i class="fa-regular fa-image"></i>
                    Foto
                </button>

                <button type="button"
                    class="filter-btn"
                    data-filter="video">
                    <i class="fa-solid fa-video"></i>
                    Video
                </button>

            </div>

            <div class="documentation-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="search"
                    id="searchDokumentasi"
                    placeholder="Cari nama kegiatan..."
                    autocomplete="off"
                >
            </div>

        </div>


        <!-- MASONRY GALLERY -->
        <div class="documentation-grid" id="documentationGrid">

            <?php if (!empty($dokumentasi)): ?>

                <?php foreach ($dokumentasi as $item): ?>

                    <?php
                    $jenis = strtolower($item['jenis'] ?? 'foto');

                    $file = 'storage/uploads/dokumentasi/' .
                        rawurlencode(basename($item['namafile'] ?? ''));

                    $namaAgenda = $item['namaagenda'] ?? 'Kegiatan OSIS';

                    $keterangan = $item['keterangan'] ?? '';

                    $tanggalUpload = $item['tanggalupload'] ?? '';

                    $tanggalTampilan = '-';

                    if (!empty($tanggalUpload) && strtotime($tanggalUpload)) {
                        $tanggalTampilan = date('d/m/Y', strtotime($tanggalUpload));
                    }

                    $teksPencarian = strtolower(
                        $namaAgenda . ' ' . $keterangan
                    );
                    ?>

                    <article
                        class="documentation-card"
                        data-type="<?= h($jenis) ?>"
                        data-search="<?= h($teksPencarian) ?>"
                    >

                        <div class="documentation-media">

                            <?php if ($jenis === 'foto'): ?>

                                <img
                                    src="<?= h($file) ?>"
                                    alt="<?= h($namaAgenda) ?>"
                                    class="gallery-image"
                                    loading="lazy"
                                >

                                <button
                                    type="button"
                                    class="image-view-btn"
                                    aria-label="Perbesar foto"
                                >
                                    <i class="fa-solid fa-expand"></i>
                                </button>

                                <div class="documentation-overlay">

                                    <h3><?= h($namaAgenda) ?></h3>

                                    <p>
                                        <?= h(
                                            $keterangan ?: 'Momen kebersamaan dan dokumentasi kegiatan OSIS SMART.'
                                        ) ?>
                                    </p>

                                    <span>
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= h($tanggalTampilan) ?>
                                    </span>

                                </div>

                            <?php elseif ($jenis === 'video'): ?>

                                <video controls preload="metadata">
                                    <source
                                        src="<?= h($file) ?>"
                                        type="video/mp4"
                                    >
                                    Browser tidak mendukung video.
                                </video>

                                <span class="video-label">
                                    <i class="fa-solid fa-play"></i>
                                    VIDEO
                                </span>

                            <?php else: ?>

                                <div class="documentation-empty">
                                    <i class="fa-solid fa-file-circle-question"></i>
                                    <h3>Jenis file tidak dikenali</h3>
                                </div>

                            <?php endif; ?>

                        </div>

                        <?php if ($jenis === 'video'): ?>

                            <div class="video-information">

                                <h3><?= h($namaAgenda) ?></h3>

                                <p>
                                    <?= h(
                                        $keterangan ?: 'Dokumentasi video kegiatan OSIS SMART.'
                                    ) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="documentation-empty">

                    <i class="fa-regular fa-images"></i>

                    <h3>Belum Ada Dokumentasi</h3>

                    <p>
                        Dokumentasi kegiatan OSIS akan ditampilkan
                        di halaman ini. Nantikan berbagai momen
                        menarik dari kegiatan sekolah.
                    </p>

                </div>

            <?php endif; ?>

        </div>


        <!-- HASIL PENCARIAN KOSONG -->
        <div class="documentation-no-result" id="noResult">

            <i class="fa-solid fa-magnifying-glass"></i>

            <h3>Dokumentasi Tidak Ditemukan</h3>

            <p>
                Coba gunakan kata kunci yang berbeda atau
                pilih kategori dokumentasi lainnya.
            </p>

        </div>

    </section>

</div>


<!-- MODAL PREVIEW FOTO -->
<div class="documentation-modal" id="imageModal">

    <button
        type="button"
        class="modal-close"
        id="closeImageModal"
        aria-label="Tutup preview"
    >
        <i class="fa-solid fa-xmark"></i>
    </button>

    <img
        src=""
        alt="Preview dokumentasi"
        id="modalImage"
    >

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.documentation-card');
    const searchInput = document.getElementById('searchDokumentasi');
    const noResult = document.getElementById('noResult');

    let activeFilter = 'semua';

    // FILTER DAN PENCARIAN
    function filterGallery() {

        const keyword = searchInput.value.toLowerCase().trim();

        let visible = 0;

        cards.forEach(function (card) {

            const type = card.dataset.type || '';
            const search = card.dataset.search || '';

            const matchType =
                activeFilter === 'semua' || type === activeFilter;

            const matchSearch = search.includes(keyword);

            const show = matchType && matchSearch;

            card.style.display = show ? 'inline-block' : 'none';

            if (show) {
                visible++;
            }

            // Hentikan video yang sedang diputar jika disembunyikan
            if (!show) {
                const video = card.querySelector('video');

                if (video) {
                    video.pause();
                }
            }

        });

        if (noResult) {
            noResult.style.display =
                cards.length > 0 && visible === 0 ? 'block' : 'none';
        }
    }


    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            filterButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            activeFilter = button.dataset.filter;

            filterGallery();

        });

    });


    searchInput.addEventListener('input', filterGallery);


    // PREVIEW FOTO
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const closeModal = document.getElementById('closeImageModal');

    document.querySelectorAll('.image-view-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const image = button.parentElement.querySelector('img');

            if (!image) return;

            modalImage.src = image.src;
            modalImage.alt = image.alt;

            modal.classList.add('show');

            document.body.style.overflow = 'hidden';

        });

    });


    // Klik gambar langsung untuk memperbesar
    document.querySelectorAll('.gallery-image').forEach(function (image) {

        image.addEventListener('click', function () {

            modalImage.src = image.src;
            modalImage.alt = image.alt;

            modal.classList.add('show');

            document.body.style.overflow = 'hidden';

        });

    });


    // TUTUP PREVIEW
    function closePreview() {

        modal.classList.remove('show');

        document.body.style.overflow = '';

        modalImage.src = '';

    }

    closeModal.addEventListener('click', closePreview);

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closePreview();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closePreview();
        }

    });

});
</script>
