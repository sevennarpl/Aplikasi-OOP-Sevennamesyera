
<?php
$pesan = getNotice();

$jumlahFoto = 0;
$jumlahVideo = 0;

foreach ($dokumentasi ?? [] as $item) {
    if (($item['jenis'] ?? '') === 'foto') {
        $jumlahFoto++;
    } elseif (($item['jenis'] ?? '') === 'video') {
        $jumlahVideo++;
    }
}

$totalDokumentasi = count($dokumentasi ?? []);
?>

<div class="dokumentasi-page">

    <!-- HEADER -->
    <div class="dokumentasi-hero">
        <div class="dokumentasi-hero-content">
            <span class="dokumentasi-eyebrow">
                <i class="fa-solid fa-photo-film"></i>
                PUSAT DOKUMENTASI OSIS
            </span>

            <h1>Galeri Dokumentasi</h1>

            <p>
                Simpan, kelola, dan lihat kembali momen berharga
                dari setiap kegiatan OSIS.
            </p>

            <div class="dokumentasi-hero-info">
                <span>
                    <i class="fa-solid fa-images"></i>
                    <?= $totalDokumentasi ?> Dokumentasi
                </span>
                <span>
                    <i class="fa-regular fa-image"></i>
                    <?= $jumlahFoto ?> Foto
                </span>
                <span>
                    <i class="fa-solid fa-video"></i>
                    <?= $jumlahVideo ?> Video
                </span>
            </div>
        </div>

        <div class="dokumentasi-hero-art">
            <i class="fa-solid fa-camera-retro"></i>
            <span class="art-circle art-circle-one"></span>
            <span class="art-circle art-circle-two"></span>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    <?php if ($pesan): ?>
        <div class="dokumentasi-alert alert-<?= h($pesan['type']) ?>">
            <i class="fa-solid fa-circle-info"></i>
            <span><?= h($pesan['message']) ?></span>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="dokumentasi-summary">
        <div class="dokumentasi-summary-card">
            <div class="summary-icon summary-blue">
                <i class="fa-solid fa-photo-film"></i>
            </div>
            <div>
                <span>Total Dokumentasi</span>
                <strong><?= $totalDokumentasi ?></strong>
            </div>
        </div>

        <div class="dokumentasi-summary-card">
            <div class="summary-icon summary-purple">
                <i class="fa-regular fa-image"></i>
            </div>
            <div>
                <span>Koleksi Foto</span>
                <strong><?= $jumlahFoto ?></strong>
            </div>
        </div>

        <div class="dokumentasi-summary-card">
            <div class="summary-icon summary-orange">
                <i class="fa-solid fa-film"></i>
            </div>
            <div>
                <span>Koleksi Video</span>
                <strong><?= $jumlahVideo ?></strong>
            </div>
        </div>
    </div>

    <!-- GALERI -->
    <section class="dokumentasi-gallery-section">

        <div class="dokumentasi-gallery-heading">
            <div>
                <span class="dokumentasi-section-label">KOLEKSI KEGIATAN</span>
                <h2>Semua Dokumentasi</h2>
                <p>Jelajahi koleksi foto dan video kegiatan OSIS.</p>
            </div>

            <a href="<?= linkTo('dokumentasi-admin&action=create') ?>"
               class="dokumentasi-add-button">
                <i class="fa-solid fa-plus"></i>
                Tambah Dokumentasi
            </a>
        </div>

        <!-- SEARCH DAN FILTER -->
        <div class="dokumentasi-toolbar">
            <div class="dokumentasi-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="cariDokumentasi"
                    placeholder="Cari nama agenda atau keterangan..."
                >
            </div>

            <div class="dokumentasi-filters">
                <button type="button" class="filter-dokumentasi active" data-filter="semua">
                    Semua
                </button>
                <button type="button" class="filter-dokumentasi" data-filter="foto">
                    <i class="fa-regular fa-image"></i> Foto
                </button>
                <button type="button" class="filter-dokumentasi" data-filter="video">
                    <i class="fa-solid fa-video"></i> Video
                </button>
            </div>
        </div>

        <!-- GRID -->
        <?php if (!empty($dokumentasi)): ?>
            <div class="dokumentasi-gallery-grid" id="dokumentasiGallery">

                <?php foreach ($dokumentasi as $i => $item): ?>
                    <?php
                    $namaFile = basename($item['namafile'] ?? '');
                    $fileUrl = 'storage/uploads/dokumentasi/' . rawurlencode($namaFile);
                    $jenis = strtolower($item['jenis'] ?? '');
                    $agenda = $item['namaagenda'] ?? 'Kegiatan OSIS';
                    $keterangan = $item['keterangan'] ?? '';
                    ?>

                    <article
                        class="dokumentasi-gallery-card"
                        data-jenis="<?= h($jenis) ?>"
                        data-search="<?= h(strtolower($agenda . ' ' . $keterangan . ' ' . $jenis)) ?>"
                    >

                        <div class="dokumentasi-media">
                            <?php if ($jenis === 'foto'): ?>
                                <img
                                    src="<?= h($fileUrl) ?>"
                                    alt="<?= h($agenda) ?>"
                                    loading="lazy"
                                    class="dokumentasi-media-image"
                                >

                                <button
                                    type="button"
                                    class="dokumentasi-preview-button"
                                    data-preview="<?= h($fileUrl) ?>"
                                    data-jenis="foto"
                                    data-agenda="<?= h($agenda) ?>"
                                    data-keterangan="<?= h($keterangan) ?>"
                                    aria-label="Lihat foto"
                                >
                                    <i class="fa-solid fa-expand"></i>
                                </button>
                            <?php else: ?>
                                <video
                                    class="dokumentasi-media-video"
                                    preload="metadata"
                                    src="<?= h($fileUrl) ?>"
                                ></video>

                                <button
                                    type="button"
                                    class="dokumentasi-preview-button"
                                    data-preview="<?= h($fileUrl) ?>"
                                    data-jenis="video"
                                    data-agenda="<?= h($agenda) ?>"
                                    data-keterangan="<?= h($keterangan) ?>"
                                    aria-label="Putar video"
                                >
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            <?php endif; ?>

                            <span class="dokumentasi-type-badge <?= $jenis === 'foto' ? 'badge-foto' : 'badge-video' ?>">
                                <?php if ($jenis === 'foto'): ?>
                                    <i class="fa-regular fa-image"></i> FOTO
                                <?php else: ?>
                                    <i class="fa-solid fa-video"></i> VIDEO
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="dokumentasi-card-content">
                            <span class="dokumentasi-card-category">
                                DOKUMENTASI KEGIATAN
                            </span>

                            <h3><?= h($agenda) ?></h3>

                            <p class="dokumentasi-card-description">
                                <?= h($keterangan ?: 'Tidak ada keterangan dokumentasi.') ?>
                            </p>

                            <div class="dokumentasi-card-footer">
                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    <?= !empty($item['tanggalupload'])
                                        ? date('d M Y', strtotime($item['tanggalupload']))
                                        : '-' ?>
                                </span>

                                <a
                                    href="<?= linkTo('dokumentasi-admin&action=delete&id=' . (int)$item['iddokumentasi']) ?>"
                                    class="dokumentasi-delete-button"
                                    onclick="return confirm('Yakin ingin menghapus dokumentasi ini?')"
                                    title="Hapus dokumentasi"
                                >
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                            </div>
                        </div>

                    </article>
                <?php endforeach; ?>

            </div>

            <div class="dokumentasi-no-result" id="dokumentasiTidakDitemukan">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>Dokumentasi tidak ditemukan</h3>
                <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
            </div>

        <?php else: ?>
            <div class="dokumentasi-empty">
                <div class="empty-gallery-icon">
                    <i class="fa-regular fa-images"></i>
                </div>
                <h3>Belum Ada Dokumentasi</h3>
                <p>Yuk, mulai kumpulkan momen kegiatan OSIS di sini.</p>
                <a href="<?= linkTo('dokumentasi-admin&action=create') ?>"
                   class="dokumentasi-add-button">
                    <i class="fa-solid fa-plus"></i>
                    Upload Dokumentasi
                </a>
            </div>
        <?php endif; ?>

    </section>
</div>

<!-- POPUP PREVIEW -->
<div class="dokumentasi-modal" id="dokumentasiModal">
    <div class="dokumentasi-modal-content">
        <button type="button" class="dokumentasi-modal-close" id="tutupPreview">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="dokumentasi-modal-media" id="dokumentasiModalMedia"></div>

        <div class="dokumentasi-modal-caption">
            <h3 id="previewAgenda"></h3>
            <p id="previewKeterangan"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('cariDokumentasi');
    const cards = document.querySelectorAll('.dokumentasi-gallery-card');
    const filters = document.querySelectorAll('.filter-dokumentasi');
    const noResult = document.getElementById('dokumentasiTidakDitemukan');

    let activeFilter = 'semua';

    function filterGallery() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visible = 0;

        cards.forEach(function (card) {
            const jenis = card.dataset.jenis;
            const search = card.dataset.search || '';

            const cocokJenis = activeFilter === 'semua' || jenis === activeFilter;
            const cocokSearch = search.includes(keyword);
            const tampil = cocokJenis && cocokSearch;

            card.style.display = tampil ? '' : 'none';

            if (tampil) visible++;
        });

        if (noResult) {
            noResult.style.display = visible === 0 ? 'flex' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterGallery);
    }

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            filters.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            activeFilter = button.dataset.filter;
            filterGallery();
        });
    });

    // PREVIEW POPUP
    const modal = document.getElementById('dokumentasiModal');
    const modalMedia = document.getElementById('dokumentasiModalMedia');
    const closeModal = document.getElementById('tutupPreview');

    document.querySelectorAll('.dokumentasi-preview-button').forEach(function (button) {
        button.addEventListener('click', function () {
            const url = button.dataset.preview;
            const jenis = button.dataset.jenis;

            document.getElementById('previewAgenda').textContent =
                button.dataset.agenda || 'Dokumentasi OSIS';

            document.getElementById('previewKeterangan').textContent =
                button.dataset.keterangan || 'Tidak ada keterangan.';

            if (jenis === 'foto') {
                modalMedia.innerHTML = '';

                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Preview dokumentasi';

                modalMedia.appendChild(img);
            } else {
                modalMedia.innerHTML = '';

                const video = document.createElement('video');
                video.src = url;
                video.controls = true;
                video.autoplay = true;

                modalMedia.appendChild(video);
            }

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    function tutupModal() {
        modal.classList.remove('active');
        modalMedia.innerHTML = '';
        document.body.style.overflow = '';
    }

    closeModal.addEventListener('click', tutupModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupModal();
        }
    });
});
</script>
