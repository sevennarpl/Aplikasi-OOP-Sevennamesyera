
<?php

$perlengkapan = $perlengkapan ?? [];

$kelompokAgenda = [];

foreach ($perlengkapan as $item) {
    $idAgenda = $item['idagenda'];

    if (!isset($kelompokAgenda[$idAgenda])) {
        $kelompokAgenda[$idAgenda] = [
            'namaagenda' => $item['namaagenda'],
            'tanggalmulai' => $item['tanggalmulai'],
            'items' => []
        ];
    }

    $kelompokAgenda[$idAgenda]['items'][] = $item;
}

function adminStatusPerlengkapan($status): array
{
    $daftar = [
        'menunggu' => ['Menunggu Pemeriksaan', 'waiting'],
        'disetujui' => ['Disetujui', 'approved'],
        'revisi' => ['Perlu Revisi', 'revision']
    ];

    return $daftar[$status] ?? ['Tidak Diketahui', 'waiting'];
}
?>

<style>
.admin-perlengkapan {
    padding: 24px;
    color: #202b43;
    width: 100%;
    box-sizing: border-box;
}

.admin-perlengkapan * {
    box-sizing: border-box;
}

.admin-perlengkapan .heading {
    margin-bottom: 24px;
}

.admin-perlengkapan .heading h2 {
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 7px;
}

.admin-perlengkapan .heading p {
    color: #8490a5;
    font-size: 14px;
    margin: 0;
}

.admin-perlengkapan .agenda-card {
    background: white;
    border: 1px solid #e9edf5;
    border-radius: 17px;
    margin-bottom: 22px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(30,45,80,.04);
}

.admin-perlengkapan .agenda-header {
    padding: 20px;
    border-bottom: 1px solid #e9edf5;
    background: #fafbff;
}

.admin-perlengkapan .agenda-header h3 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 5px;
}

.admin-perlengkapan .agenda-header small {
    color: #8490a5;
}

.admin-perlengkapan .item-card {
    padding: 20px;
    border-bottom: 1px solid #edf0f5;
}

.admin-perlengkapan .item-card:last-child {
    border-bottom: none;
}

.admin-perlengkapan .item-title {
    font-size: 15px;
    font-weight: 800;
    margin-bottom: 5px;
}

.admin-perlengkapan .muted {
    color: #8490a5;
    font-size: 13px;
}

.admin-perlengkapan .status-badge {
    display: inline-flex;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 750;
}

.admin-perlengkapan .waiting {
    color: #a66b00;
    background: #fff3d6;
}

.admin-perlengkapan .approved {
    color: #13834c;
    background: #ddf6e8;
}

.admin-perlengkapan .revision {
    color: #c33f3f;
    background: #ffe5e5;
}

.admin-perlengkapan .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin: 16px 0;
}

.admin-perlengkapan .detail-box {
    background: #f8f9fc;
    border-radius: 10px;
    padding: 12px;
}

.admin-perlengkapan .detail-box small {
    color: #8490a5;
    display: block;
    margin-bottom: 5px;
}

.admin-perlengkapan .detail-box strong {
    font-size: 13px;
}

.admin-perlengkapan .form-control {
    width: 100%;
    border: 1px solid #dfe5ef;
    border-radius: 10px;
    padding: 11px 13px;
    font-size: 13px;
    font-family: inherit;
}

.admin-perlengkapan .form-control:focus {
    outline: none;
    border-color: #3157d5;
    box-shadow: 0 0 0 3px rgba(49,87,213,.10);
}

.admin-perlengkapan textarea {
    min-height: 75px;
    resize: vertical;
}

.admin-perlengkapan .btn {
    padding: 10px 15px;
    border: 0;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.admin-perlengkapan .btn-approve {
    background: #15945a;
    color: white;
}

.admin-perlengkapan .btn-revision {
    background: #fff0d3;
    color: #a66b00;
}

.admin-perlengkapan .empty-state {
    background: white;
    border: 1px solid #e9edf5;
    border-radius: 17px;
    padding: 45px 20px;
    text-align: center;
    color: #8490a5;
}

@media(max-width:600px) {
    .admin-perlengkapan {
        padding: 14px;
    }

    .admin-perlengkapan .detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="admin-perlengkapan">

    <div class="heading">
        <h2>Pemeriksaan Perlengkapan</h2>
        <p>
            Kelola laporan perlengkapan dari Petugas dan berikan persetujuan.
        </p>
    </div>

    <?php if (empty($kelompokAgenda)): ?>

        <div class="empty-state">
            <i class="fa-solid fa-box-open fa-2x"></i>
            <h3>Belum Ada Laporan</h3>
            <p>Laporan perlengkapan dari Petugas akan muncul di sini.</p>
        </div>

    <?php else: ?>

        <?php foreach ($kelompokAgenda as $agenda): ?>

            <div class="agenda-card">

                <div class="agenda-header">
                    <h3>
                        <i class="fa-solid fa-calendar-check"></i>
                        <?= h($agenda['namaagenda']) ?>
                    </h3>

                    <small>
                        Tanggal:
                        <?= !empty($agenda['tanggalmulai'])
                            ? date('d M Y', strtotime($agenda['tanggalmulai']))
                            : '-' ?>
                    </small>
                </div>

                <?php foreach ($agenda['items'] as $item): ?>

                    <?php
                    [$label, $warna] =
                        adminStatusPerlengkapan($item['status_pemeriksaan']);
                    ?>

                    <div class="item-card">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                            <div>
                                <div class="item-title">
                                    <?= h($item['nama_perlengkapan']) ?>
                                </div>

                                <div class="muted">
                                    Dikirim oleh:
                                    <?= h($item['namauser'] ?? '-') ?>
                                </div>
                            </div>

                            <span class="status-badge <?= $warna ?>">
                                <?= h($label) ?>
                            </span>

                        </div>

                        <div class="detail-grid">

                            <div class="detail-box">
                                <small>Jumlah Perlengkapan</small>
                                <strong>
                                    <?= (int) $item['jumlah'] ?>
                                    <?= h($item['satuan']) ?>
                                </strong>
                            </div>

                            <div class="detail-box">
                                <small>Keterangan Petugas</small>
                                <strong>
                                    <?= h($item['keterangan'] ?: '-') ?>
                                </strong>
                            </div>

                        </div>

                        <?php if (!empty($item['catatan_admin'])): ?>
                            <div class="alert alert-info py-2">
                                <strong>Catatan sebelumnya:</strong><br>
                                <?= nl2br(h($item['catatan_admin'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($item['status_pemeriksaan'] !== 'disetujui'): ?>

                            <form method="POST"
                                  action="<?= linkTo('perlengkapan-admin') ?>&action=review">

                                <input type="hidden"
                                       name="_token"
                                       value="<?= htmlspecialchars(Auth::token(), ENT_QUOTES, 'UTF-8') ?>">

                                <input type="hidden"
                                       name="idperlengkapan"
                                       value="<?= (int) $item['idperlengkapan'] ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Catatan Pemeriksaan
                                    </label>

                                    <textarea name="catatan_admin"
                                              class="form-control"
                                              placeholder="Isi catatan jika meminta revisi..."><?= h($item['catatan_admin'] ?? '') ?></textarea>

                                    <small class="muted">
                                        Catatan wajib diisi jika memilih Minta Revisi.
                                    </small>
                                </div>

                                <div class="d-flex gap-2 flex-wrap">

                                    <button type="submit"
                                            name="status_pemeriksaan"
                                            value="disetujui"
                                            class="btn btn-approve"
                                            onclick="return confirm('Setujui perlengkapan ini?')">

                                        <i class="fa-solid fa-check"></i>
                                        Setujui
                                    </button>

                                    <button type="submit"
                                            name="status_pemeriksaan"
                                            value="revisi"
                                            class="btn btn-revision"
                                            onclick="return confirm('Minta Petugas memperbaiki perlengkapan ini?')">

                                        <i class="fa-solid fa-rotate-left"></i>
                                        Minta Revisi
                                    </button>

                                </div>

                            </form>

                        <?php else: ?>

                            <div class="text-success fw-bold small">
                                <i class="fa-solid fa-circle-check"></i>
                                Perlengkapan telah disetujui Admin.
                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
