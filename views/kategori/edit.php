
<?php
$notice = getNotice();
?>

<style>
.kategori-form-page{padding:24px;color:#1e293b}
.kategori-form-card{max-width:700px;background:white;padding:28px;border-radius:16px;box-shadow:0 5px 25px #0f172a0d}
.kategori-form-card h2{margin:0 0 7px;font-size:24px}
.kategori-muted{color:#64748b;margin-bottom:25px}
.kategori-field{display:flex;flex-direction:column;gap:9px}
.kategori-field label{font-weight:700;font-size:14px}
.kategori-field input{padding:13px;border:1px solid #e2e8f0;border-radius:9px;width:100%;box-sizing:border-box}
.kategori-buttons{display:flex;gap:12px;margin-top:25px}
.kategori-btn{padding:12px 18px;border:0;border-radius:9px;text-decoration:none;font-weight:700;cursor:pointer}
.kategori-primary{background:#2563eb;color:white}
.kategori-secondary{background:#f1f5f9;color:#475569}
.kategori-alert{padding:12px;background:#eff6ff;color:#1d4ed8;border-radius:9px;margin-bottom:18px}
</style>

<div class="kategori-form-page">
    <div class="kategori-form-card">

        <h2><i class="fa-solid fa-pen-to-square"></i> Edit Kategori</h2>
        <p class="kategori-muted">Perbarui nama kategori kegiatan.</p>

        <?php if ($notice): ?>
            <div class="kategori-alert">
                <?= h($notice['message'] ?? '') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= h(linkTo('kategori&action=update')) ?>">

            <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">

            <input type="hidden" name="idkategori"
                   value="<?= h($kategori['idkategori']) ?>">

            <div class="kategori-field">
                <label for="namakategori">Nama Kategori</label>

                <input
                    type="text"
                    id="namakategori"
                    name="namakategori"
                    value="<?= h($kategori['namakategori']) ?>"
                    maxlength="100"
                    required
                    autofocus
                >
            </div>

            <div class="kategori-buttons">
                <button type="submit" class="kategori-btn kategori-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>

                <a href="<?= h(linkTo('kategori')) ?>"
                   class="kategori-btn kategori-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
