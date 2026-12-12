
<?php
$notice = getNotice();
?>

<style>
.lokasi-form-page {
    max-width: 750px;
    margin: 0 auto;
    color: #1e293b;
}

.lokasi-form-header {
    margin-bottom: 25px;
}

.lokasi-form-header h2 {
    font-size: 24px;
    margin: 0 0 7px;
}

.lokasi-form-header p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.lokasi-form-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 25px;
}

.lokasi-form-group {
    margin-bottom: 20px;
}

.lokasi-form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.lokasi-form-group input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    box-sizing: border-box;
}

.lokasi-form-group input:focus {
    border-color: #2563eb;
}

.lokasi-form-help {
    display: block;
    margin-top: 7px;
    font-size: 12px;
    color: #94a3b8;
}

.lokasi-form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 25px;
}

.lokasi-btn {
    padding: 11px 17px;
    border-radius: 8px;
    border: none;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.lokasi-btn-save {
    background: #2563eb;
    color: white;
}

.lokasi-btn-save:hover {
    background: #1d4ed8;
}

.lokasi-btn-back {
    background: #f1f5f9;
    color: #475569;
}

.lokasi-form-alert {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}
</style>

<div class="lokasi-form-page">

    <div class="lokasi-form-header">
        <h2>Tambah Lokasi</h2>
        <p>Tambahkan lokasi baru untuk kegiatan OSIS.</p>
    </div>

    <?php if ($notice): ?>
        <div class="lokasi-form-alert">
            <?= h($notice['message']) ?>
        </div>
    <?php endif; ?>

    <div class="lokasi-form-card">

        <form
            action="<?= h(linkTo('lokasi&action=store')) ?>"
            method="POST">

            <input
                type="hidden"
                name="_token"
                value="<?= h(Auth::token()) ?>"
            >

            <div class="lokasi-form-group">
                <label for="namalokasi">Nama Lokasi</label>

                <input
                    type="text"
                    id="namalokasi"
                    name="namalokasi"
                    placeholder="Contoh: Aula Sekolah"
                    maxlength="100"
                    required
                    autofocus
                >

                <small class="lokasi-form-help">
                    Masukkan nama lokasi yang akan digunakan untuk kegiatan OSIS.
                </small>
            </div>

            <div class="lokasi-form-actions">
                <a
                    href="<?= h(linkTo('lokasi')) ?>"
                    class="lokasi-btn lokasi-btn-back">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="lokasi-btn lokasi-btn-save">
                    Simpan Lokasi
                </button>
            </div>

        </form>

    </div>
</div>
