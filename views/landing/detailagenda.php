
<?php

$detail = $detail ?? [];

$foto = $detail['fotodokumentasi'] ?? '';

$fotoUrl = !empty($foto)
    ? 'storage/uploads/dokumentasi/' . rawurlencode(basename($foto))
    : '';

?>

<style>
.detail-agenda-image {
    width: 100%;
    max-height: 480px;
    overflow: hidden;
    border-radius: 16px;
    margin: 25px 0;
    background: #eef2ff;
}

.detail-agenda-image img {
    display: block;
    width: 100%;
    max-height: 480px;
    object-fit: cover;
}

.detail-agenda-no-image {
    min-height: 220px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    color: #818cf8;
}

.detail-agenda-no-image i {
    font-size: 45px;
}

.detail-agenda-no-image span {
    font-size: 13px;
    font-weight: 700;
}
</style>

<section class="section container detail-section">

    <a href="<?= h(linkTo('agenda')) ?>" class="text-link">
        ← Kembali ke Kegiatan
    </a>

    <div class="detail-card">

        <span class="status-label">
            <?= h($detail['status'] ?? '-') ?>
        </span>

        <h1><?= h($detail['namaagenda'] ?? '-') ?></h1>

        <!-- FOTO DOKUMENTASI KEGIATAN -->
        <div class="detail-agenda-image">

            <?php if (!empty($fotoUrl)): ?>

                <img
                    src="<?= h($fotoUrl) ?>"
                    alt="<?= h($detail['namaagenda'] ?? 'Dokumentasi kegiatan') ?>"
                >

            <?php else: ?>

                <div class="detail-agenda-no-image">
                    <i class="fa-regular fa-images"></i>
                    <span>Belum Ada Foto Dokumentasi</span>
                </div>

            <?php endif; ?>

        </div>

        <div class="detail-information">

            <div>
                <span>Kategori</span>
                <strong><?= h($detail['namakategori'] ?? '-') ?></strong>
            </div>

            <div>
                <span>Lokasi</span>
                <strong><?= h($detail['namalokasi'] ?? '-') ?></strong>
            </div>

            <div>
                <span>Tanggal Mulai</span>
                <strong><?= h($detail['tanggalmulai'] ?? '-') ?></strong>
            </div>

            <div>
                <span>Tanggal Selesai</span>
                <strong><?= h($detail['tanggalselesai'] ?? '-') ?></strong>
            </div>

            <div>
                <span>Waktu</span>
                <strong>
                    <?= h($detail['waktumulai'] ?? '-') ?>
                    -
                    <?= h($detail['waktuselesai'] ?? '-') ?>
                </strong>
            </div>

            <div>
                <span>Durasi</span>
                <strong><?= h($detail['durasi'] ?? '-') ?></strong>
            </div>

            <div>
                <span>Penanggung Jawab</span>
                <strong><?= h($detail['namauser'] ?? '-') ?></strong>
            </div>

        </div>

        <div class="detail-description">

            <h3>Keterangan Kegiatan</h3>

            <p>
                <?= nl2br(h($detail['keterangan'] ?? 'Tidak ada keterangan.')) ?>
            </p>

        </div>

    </div>

</section>
