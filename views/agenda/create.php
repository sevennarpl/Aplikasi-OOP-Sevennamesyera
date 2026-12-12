
<style>
.agenda-form-page {
    color: #1e293b;
}

.agenda-form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 25px;
}

.agenda-form-heading h1 {
    margin: 7px 0;
    font-size: 28px;
    font-weight: 800;
    color: #172554;
}

.agenda-form-heading p {
    margin: 0;
    color: #64748b;
}

.agenda-form-subtitle {
    color: #6366f1;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.agenda-form-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 12px;
    background: #eef2ff;
    color: #4338ca;
    text-decoration: none;
    font-weight: 700;
}

.agenda-form-back:hover {
    background: #e0e7ff;
}

.agenda-form-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 8px 25px rgba(15, 23, 42, .05);
}

.agenda-form-card-title {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 22px;
    margin-bottom: 25px;
    border-bottom: 1px solid #e2e8f0;
}

.agenda-form-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    color: white;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    font-size: 19px;
}

.agenda-form-card-title h2 {
    margin: 0;
    font-size: 18px;
    color: #1e293b;
}

.agenda-form-card-title p {
    margin: 4px 0 0;
    color: #94a3b8;
    font-size: 13px;
}

.agenda-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.agenda-field {
    margin-bottom: 20px;
}

.agenda-field.full {
    grid-column: 1 / -1;
}

.agenda-field label {
    display: block;
    margin-bottom: 9px;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
}

.agenda-field label span {
    color: #ef4444;
}

.agenda-field input,
.agenda-field select,
.agenda-field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 11px;
    background: #f8fafc;
    color: #1e293b;
    font: inherit;
    outline: none;
    transition: .2s;
}

.agenda-field input:focus,
.agenda-field select:focus,
.agenda-field textarea:focus {
    border-color: #6366f1;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
}

.agenda-form-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 22px;
    margin-top: 8px;
    border-top: 1px solid #e2e8f0;
}

.agenda-btn-save,
.agenda-btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border: none;
    border-radius: 11px;
    text-decoration: none;
    font-weight: 700;
    cursor: pointer;
    font-size: 14px;
}

.agenda-btn-save {
    color: white;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
}

.agenda-btn-save:hover {
    box-shadow: 0 5px 15px rgba(99, 102, 241, .25);
    transform: translateY(-1px);
}

.agenda-btn-cancel {
    color: #475569;
    background: #f1f5f9;
}

@media(max-width: 650px) {
    .agenda-form-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .agenda-form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .agenda-form-card {
        padding: 18px;
    }

    .agenda-form-actions {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>

<div class="agenda-form-page">

    <div class="agenda-form-heading">
        <div>
            <span class="agenda-form-subtitle">MANAJEMEN KEGIATAN</span>
            <h1>Tambah Agenda</h1>
            <p>Tambahkan agenda kegiatan OSIS baru.</p>
        </div>

        <a href="<?= linkTo('agenda-admin') ?>" class="agenda-form-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="agenda-form-card">

        <div class="agenda-form-card-title">
            <div class="agenda-form-icon">
                <i class="fa-solid fa-calendar-plus"></i>
            </div>
            <div>
                <h2>Informasi Agenda</h2>
                <p>Lengkapi informasi kegiatan di bawah ini.</p>
            </div>
        </div>

        <form action="<?= linkTo('agenda-admin&action=store') ?>" method="POST">

            <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">

            <div class="agenda-form-grid">

                <div class="agenda-field full">
                    <label>Nama Agenda <span>*</span></label>
                    <input type="text" name="namaagenda"
                           placeholder="Masukkan nama kegiatan"
                           required>
                </div>

                <div class="agenda-field">
                    <label>Kategori <span>*</span></label>
                    <select name="idkategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($kategori as $item): ?>
                            <option value="<?= h($item['idkategori']) ?>">
                                <?= h($item['namakategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="agenda-field">
                    <label>Lokasi <span>*</span></label>
                    <select name="idlokasi" required>
                        <option value="">Pilih Lokasi</option>
                        <?php foreach ($lokasi as $item): ?>
                            <option value="<?= h($item['idlokasi']) ?>">
                                <?= h($item['namalokasi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="agenda-field">
                    <label>Tanggal Mulai <span>*</span></label>
                    <input type="date" name="tanggalmulai" required>
                </div>

                <div class="agenda-field">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggalselesai">
                </div>

                <div class="agenda-field">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktumulai">
                </div>

                <div class="agenda-field">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktuselesai">
                </div>

                <div class="agenda-field">
                    <label>Durasi</label>
                    <input type="text" name="durasi" placeholder="Contoh: 2 jam">
                </div>

                <div class="agenda-field">
                    <label>Status <span>*</span></label>
                    <select name="status" required>
                        <option value="direncanakan">Direncanakan</option>
                        <option value="berlangsung">Berlangsung</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <div class="agenda-field full">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="4"
                              placeholder="Tambahkan keterangan kegiatan..."></textarea>
                </div>

            </div>

            <div class="agenda-form-actions">
                <button type="submit" class="agenda-btn-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Agenda
                </button>

                <a href="<?= linkTo('agenda-admin') ?>" class="agenda-btn-cancel">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
