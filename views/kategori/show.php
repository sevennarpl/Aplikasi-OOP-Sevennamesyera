
<?php
$notice = getNotice();
?>

<style>
.kategori-detail-page{padding:24px;color:#1e293b}
.kategori-detail-card{max-width:750px;background:white;padding:30px;border-radius:16px;box-shadow:0 5px 25px #0f172a0d}
.kategori-detail-heading{display:flex;align-items:center;gap:15px;margin-bottom:25px}
.kategori-detail-icon{width:60px;height:60px;border-radius:15px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:25px}
.kategori-detail-heading h2{margin:0 0 5px;font-size:24px}
.kategori-detail-heading p{margin:0;color:#64748b}
.kategori-info{background:#f8fafc;padding:20px;border-radius:12px;margin-bottom:20px}
.kategori-info label{display:block;font-size:12px;color:#64748b;font-weight:700;margin-bottom:9px;text-transform:uppercase}
.kategori-info strong{font-size:18px;color:#1e293b}
.kategori-id{display:inline-block;padding:6px 12px;border-radius:20px;background:#dbeafe;color:#1d4ed8;font-size:13px;font-weight:700}
.kategori-buttons{display:flex;gap:12px;flex-wrap:wrap;margin-top:25px}
.kategori-btn{padding:12px 18px;border-radius:9px;text-decoration:none;font-weight:700;border:0;cursor:pointer}
.kategori-edit{background:#2563eb;color:white}
.kategori-back{background:#f1f5f9;color:#475569}
.kategori-delete{background:#fee2e2;color:#dc2626}
</style>

<div class="kategori-detail-page">
    <div class="kategori-detail-card">

        <div class="kategori-detail-heading">
            <div class="kategori-detail-icon">
                <i class="fa-solid fa-folder-open"></i>
            </div>

            <div>
                <h2>Detail Kategori</h2>
                <p>Informasi lengkap kategori kegiatan OSIS.</p>
            </div>
        </div>

        <div class="kategori-info">
            <label>ID Kategori</label>
            <span class="kategori-id">
                #<?= h($kategori['idkategori']) ?>
            </span>
        </div>

        <div class="kategori-info">
            <label>Nama Kategori</label>
            <strong><?= h($kategori['namakategori']) ?></strong>
        </div>

        <div class="kategori-buttons">

            <a href="<?= h(linkTo('kategori&action=edit&id=' . $kategori['idkategori'])) ?>"
               class="kategori-btn kategori-edit">
                <i class="fa-solid fa-pen"></i> Edit Kategori
            </a>

            <a href="<?= h(linkTo('kategori')) ?>"
               class="kategori-btn kategori-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

            <form method="POST"
                  action="<?= h(linkTo('kategori&action=delete')) ?>"
                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                <input type="hidden" name="_token"
                       value="<?= h(Auth::token()) ?>">

                <input type="hidden" name="idkategori"
                       value="<?= h($kategori['idkategori']) ?>">

                <button type="submit" class="kategori-btn kategori-delete">
                    <i class="fa-solid fa-trash"></i> Hapus Kategori
                </button>
            </form>

        </div>
    </div>
</div>
