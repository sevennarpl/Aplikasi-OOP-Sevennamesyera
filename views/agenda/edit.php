
<?php
$routeAgenda = Auth::isPetugas()
    ? 'agenda-petugas'
    : 'agenda-admin';

$idAgenda = (int) ($agenda['idagenda'] ?? 0);

$urlKembali = linkTo($routeAgenda);
$urlUpdate = linkTo(
    $routeAgenda . '&action=update&id=' . $idAgenda
);
?>

<style>
.agenda-edit {
    color: #172033;
}

.agenda-edit-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.agenda-edit-header h1 {
    font-size: 26px;
    font-weight: 800;
    margin: 0;
    letter-spacing: -.7px;
}

.agenda-edit-header p {
    color: #8a96a9;
    font-size: 13px;
    margin: 7px 0 0;
}

.agenda-edit-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border-radius: 9px;
    background: white;
    border: 1px solid #e7eaf0;
    color: #536078;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.agenda-edit-back:hover {
    background: #f7f8fc;
    color: #3457e8;
}

.agenda-edit-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 270px;
    gap: 20px;
    align-items: start;
}

.agenda-edit-main {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    overflow: hidden;
}

.agenda-edit-section {
    padding: 23px;
    border-bottom: 1px solid #edf0f5;
}

.agenda-edit-section:last-child {
    border-bottom: none;
}

.agenda-edit-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 23px;
}

.agenda-edit-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #edf1ff;
    color: #4165ec;
    flex-shrink: 0;
}

.agenda-edit-icon svg {
    width: 18px;
    height: 18px;
}

.agenda-edit-section-heading h3 {
    font-size: 14px;
    font-weight: 800;
    margin: 0;
    color: #26334a;
}

.agenda-edit-section-heading p {
    font-size: 11px;
    color: #99a3b4;
    margin: 5px 0 0;
}

.agenda-edit-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.agenda-edit-field {
    min-width: 0;
}

.agenda-edit-field.full {
    grid-column: 1 / -1;
}

.agenda-edit-field label {
    display: block;
    font-size: 12px;
    font-weight: 750;
    color: #536078;
    margin-bottom: 9px;
}

.agenda-edit-field label span {
    color: #e05252;
}

.agenda-edit-field input,
.agenda-edit-field select,
.agenda-edit-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #e3e8f0;
    background: white;
    border-radius: 9px;
    padding: 12px 13px;
    font-family: inherit;
    font-size: 12px;
    color: #344157;
    outline: none;
    transition: .2s;
}

.agenda-edit-field input,
.agenda-edit-field select {
    min-height: 43px;
}

.agenda-edit-field textarea {
    min-height: 105px;
    resize: vertical;
}

.agenda-edit-field input:focus,
.agenda-edit-field select:focus,
.agenda-edit-field textarea:focus {
    border-color: #4165ec;
    box-shadow: 0 0 0 3px rgba(65,101,236,.08);
}

.agenda-edit-sidebar {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.agenda-edit-side-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 13px;
    padding: 20px;
}

.agenda-edit-side-card h3 {
    font-size: 13px;
    font-weight: 800;
    margin: 0 0 17px;
    color: #29364c;
}

.agenda-edit-info {
    display: flex;
    gap: 11px;
    margin-bottom: 16px;
    align-items: flex-start;
}

.agenda-edit-info:last-child {
    margin-bottom: 0;
}

.agenda-edit-info svg {
    width: 16px;
    height: 16px;
    color: #4165ec;
    flex-shrink: 0;
    margin-top: 2px;
}

.agenda-edit-info strong {
    display: block;
    font-size: 11px;
    color: #536078;
}

.agenda-edit-info span {
    display: block;
    font-size: 10px;
    color: #9aa4b4;
    margin-top: 4px;
    line-height: 1.5;
}

.agenda-edit-note {
    background: #fff7e9;
    border: 1px solid #ffedca;
    border-radius: 11px;
    padding: 15px;
}

.agenda-edit-note strong {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: #bd811f;
    margin-bottom: 7px;
}

.agenda-edit-note strong svg {
    width: 15px;
    height: 15px;
}

.agenda-edit-note p {
    color: #a88c60;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

.agenda-edit-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 23px;
    border-top: 1px solid #edf0f5;
    background: #fcfcfe;
}

.agenda-edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.agenda-edit-btn svg {
    width: 15px;
    height: 15px;
}

.agenda-edit-cancel {
    background: #f0f2f6;
    color: #66738a;
}

.agenda-edit-save {
    background: #3457e8;
    color: white;
    box-shadow: 0 4px 12px rgba(52,87,232,.16);
}

.agenda-edit-save:hover {
    background: #2445cf;
}

@media (max-width: 950px) {
    .agenda-edit-layout {
        grid-template-columns: 1fr;
    }

    .agenda-edit-sidebar {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .agenda-edit-header h1 {
        font-size: 22px;
    }

    .agenda-edit-back {
        width: 100%;
        justify-content: center;
        box-sizing: border-box;
    }

    .agenda-edit-grid {
        grid-template-columns: 1fr;
    }

    .agenda-edit-field.full {
        grid-column: auto;
    }

    .agenda-edit-section {
        padding: 18px;
    }

    .agenda-edit-sidebar {
        grid-template-columns: 1fr;
    }

    .agenda-edit-actions {
        padding: 15px;
    }

    .agenda-edit-btn {
        flex: 1;
    }
}
</style>

<div class="agenda-edit">

    <div class="agenda-edit-header">
        <div>
            <h1>Edit Agenda</h1>
            <p>Perbarui informasi dan jadwal kegiatan OSIS.</p>
        </div>

        <a href="<?= h($urlKembali) ?>"
           class="agenda-edit-back">
            <i data-lucide="arrow-left"></i>
            Kembali ke Agenda
        </a>
    </div>

    <div class="agenda-edit-layout">

        <div class="agenda-edit-main">

            <form
                action="<?= h($urlUpdate) ?>"
                method="POST">

                <input
                    type="hidden"
                    name="_token"
                    value="<?= h(Auth::token()) ?>"
                >

                <!-- INFORMASI KEGIATAN -->
                <div class="agenda-edit-section">

                    <div class="agenda-edit-section-heading">
                        <div class="agenda-edit-icon">
                            <i data-lucide="clipboard-list"></i>
                        </div>

                        <div>
                            <h3>Informasi Kegiatan</h3>
                            <p>Perbarui identitas dan kategori kegiatan.</p>
                        </div>
                    </div>

                    <div class="agenda-edit-grid">

                        <div class="agenda-edit-field full">
                            <label>Nama Agenda <span>*</span></label>

                            <input
                                type="text"
                                name="namaagenda"
                                value="<?= h($agenda['namaagenda'] ?? '') ?>"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Kategori <span>*</span></label>

                            <select name="idkategori" required>
                                <option value="">Pilih Kategori</option>

                                <?php foreach ($kategori as $item): ?>
                                    <option
                                        value="<?= h($item['idkategori']) ?>"
                                        <?= ($agenda['idkategori'] ?? '') == $item['idkategori'] ? 'selected' : '' ?>
                                    >
                                        <?= h($item['namakategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="agenda-edit-field">
                            <label>Lokasi <span>*</span></label>

                            <select name="idlokasi" required>
                                <option value="">Pilih Lokasi</option>

                                <?php foreach ($lokasi as $item): ?>
                                    <option
                                        value="<?= h($item['idlokasi']) ?>"
                                        <?= ($agenda['idlokasi'] ?? '') == $item['idlokasi'] ? 'selected' : '' ?>
                                    >
                                        <?= h($item['namalokasi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- JADWAL KEGIATAN -->
                <div class="agenda-edit-section">

                    <div class="agenda-edit-section-heading">
                        <div class="agenda-edit-icon">
                            <i data-lucide="calendar-clock"></i>
                        </div>

                        <div>
                            <h3>Jadwal Kegiatan</h3>
                            <p>Perbarui tanggal dan waktu pelaksanaan.</p>
                        </div>
                    </div>

                    <div class="agenda-edit-grid">

                        <div class="agenda-edit-field">
                            <label>Tanggal Mulai <span>*</span></label>

                            <input
                                type="date"
                                name="tanggalmulai"
                                value="<?= h($agenda['tanggalmulai'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Tanggal Selesai</label>

                            <input
                                type="date"
                                name="tanggalselesai"
                                value="<?= h($agenda['tanggalselesai'] ?? '') ?>"
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Waktu Mulai</label>

                            <input
                                type="time"
                                name="waktumulai"
                                value="<?= h(substr($agenda['waktumulai'] ?? '', 0, 5)) ?>"
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Waktu Selesai</label>

                            <input
                                type="time"
                                name="waktuselesai"
                                value="<?= h(substr($agenda['waktuselesai'] ?? '', 0, 5)) ?>"
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Durasi</label>

                            <input
                                type="text"
                                name="durasi"
                                value="<?= h($agenda['durasi'] ?? '') ?>"
                                placeholder="Contoh: 2 jam"
                            >
                        </div>

                        <div class="agenda-edit-field">
                            <label>Status Kegiatan <span>*</span></label>

                            <?php
                            $statusList = [
                                'direncanakan' => 'Direncanakan',
                                'berlangsung' => 'Berlangsung',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan'
                            ];

                            $statusAgenda = strtolower(
                                trim($agenda['status'] ?? 'direncanakan')
                            );
                            ?>

                            <select name="status" required>
                                <?php foreach ($statusList as $value => $label): ?>
                                    <option
                                        value="<?= h($value) ?>"
                                        <?= $statusAgenda === $value ? 'selected' : '' ?>
                                    >
                                        <?= h($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- KETERANGAN -->
                <div class="agenda-edit-section">

                    <div class="agenda-edit-section-heading">
                        <div class="agenda-edit-icon">
                            <i data-lucide="file-text"></i>
                        </div>

                        <div>
                            <h3>Keterangan Tambahan</h3>
                            <p>Perbarui informasi pendukung kegiatan.</p>
                        </div>
                    </div>

                    <div class="agenda-edit-field">
                        <label>Keterangan</label>

                        <textarea
                            name="keterangan"
                            placeholder="Tuliskan informasi tambahan mengenai kegiatan..."
                        ><?= h($agenda['keterangan'] ?? '') ?></textarea>
                    </div>

                </div>

                <!-- TOMBOL -->
                <div class="agenda-edit-actions">

                    <a
                        href="<?= h($urlKembali) ?>"
                        class="agenda-edit-btn agenda-edit-cancel">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="agenda-edit-btn agenda-edit-save">
                        <i data-lucide="save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

        <!-- SIDEBAR -->
        <div class="agenda-edit-sidebar">

            <div class="agenda-edit-side-card">
                <h3>Panduan Pengeditan</h3>

                <div class="agenda-edit-info">
                    <i data-lucide="clipboard-check"></i>
                    <div>
                        <strong>Informasi Kegiatan</strong>
                        <span>Pastikan nama, kategori, dan lokasi kegiatan sesuai.</span>
                    </div>
                </div>

                <div class="agenda-edit-info">
                    <i data-lucide="calendar-days"></i>
                    <div>
                        <strong>Jadwal Kegiatan</strong>
                        <span>Periksa kembali tanggal dan waktu pelaksanaan.</span>
                    </div>
                </div>

                <div class="agenda-edit-info">
                    <i data-lucide="file-text"></i>
                    <div>
                        <strong>Keterangan</strong>
                        <span>Perbarui informasi tambahan jika diperlukan.</span>
                    </div>
                </div>
            </div>

            <div class="agenda-edit-note">
                <strong>
                    <i data-lucide="alert-circle"></i>
                    Perhatian
                </strong>

                <p>
                    Perubahan akan disimpan ke data agenda setelah tombol
                    Simpan Perubahan ditekan.
                </p>
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
