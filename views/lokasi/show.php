
<?php
$notice = getNotice();
?>

<style>
.lokasi-detail-page {
    max-width: 800px;
    margin: 0 auto;
    color: #1e293b;
}

.lokasi-detail-header {
    margin-bottom: 25px;
}

.lokasi-detail-header h2 {
    font-size: 24px;
    margin: 0 0 7px;
}

.lokasi-detail-header p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.lokasi-detail-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
}

.lokasi-detail-card-title {
    padding: 20px 24px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-size: 16px;
    font-weight: 700;
}

.lokasi-detail-content {
    padding: 25px;
}

.lokasi-detail-item {
    padding: 16px 0;
    border-bottom: 1px solid #e2e8f0;
}

.lokasi-detail-item:last-child {
    border-bottom: none;
}

.lokasi-detail-label {
    display: block;
    color: #64748b;
    font-size: 13px;
    margin-bottom: 8px;
}

.lokasi-detail-value {
    font-size: 16px;
    font-weight: 600;
}

.lokasi-detail-id {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 13px;
}

.lokasi-detail-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    padding: 20px 24px;
    border-top: 1px solid #e2e8f0;
}

.lokasi-detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.lokasi-detail-back {
    background: #f1f5f9;
    color: #475569;
}

.lokasi-detail-edit {
    background: #2563eb;
    color: white;
}

.lokasi-detail-delete {
    background: #fee2e2;
    color: #b91c1c;
}
</style>

<div class="lokasi-detail-page">

    <div class="lokasi-detail-header">
        <h2>Detail Lokasi</h2>
        <p>Informasi lengkap lokasi kegiatan OSIS.</p>
    </div>

    <?php if ($notice): ?>
        <div style="padding:13px 16px;margin-bottom:18px;border-radius:8px;background:#fee2e2;color:#991b1b;">
            <?= h($notice['message']) ?>
        </div>
    <?php endif; ?>

    <div class="lokasi-detail-card">

        <div class="lokasi-detail-card-title">
            Informasi Lokasi
        </div>

        <div class="lokasi-detail-content">

            <div class="lokasi-detail-item">
                <span class="lokasi-detail-label">ID Lokasi</span>
                <span class="lokasi-detail-id">
                    #<?= h($lokasi['idlokasi']) ?>
                </span>
            </div>

            <div class="lokasi-detail-item">
                <span class="lokasi-detail-label">Nama Lokasi</span>
                <div class="lokasi-detail-value">
                    <?= h($lokasi['namalokasi']) ?>
                </div>
            </div>

        </div>

        <div class="lokasi-detail-actions">

            <a
                href="<?= h(linkTo('lokasi')) ?>"
                class="lokasi-detail-btn lokasi-detail-back">
                Kembali
            </a>

            <a
                href="<?= h(linkTo('lokasi&action=edit&id=' . $lokasi['idlokasi'])) ?>"
                class="lokasi-detail-btn lokasi-detail-edit">
                Edit Lokasi
            </a>

            <form
                method="POST"
                action="<?= h(linkTo('lokasi&action=delete')) ?>"
                onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">

                <input
                    type="hidden"
                    name="_token"
                    value="<?= h(Auth::token()) ?>"
                >

                <input
                    type="hidden"
                    name="idlokasi"
                    value="<?= h($lokasi['idlokasi']) ?>"
                >

                <button
                    type="submit"
                    class="lokasi-detail-btn lokasi-detail-delete">
                    Hapus Lokasi
                </button>

            </form>

        </div>

    </div>
</div>
