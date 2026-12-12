
<style>
.lokasi-edit-page {
    max-width: 750px;
    margin: 0 auto;
    color: #1e293b;
}

.lokasi-edit-header {
    margin-bottom: 25px;
}

.lokasi-edit-header h2 {
    font-size: 24px;
    margin: 0 0 7px;
}

.lokasi-edit-header p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.lokasi-edit-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 25px;
}

.lokasi-edit-group {
    margin-bottom: 20px;
}

.lokasi-edit-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.lokasi-edit-group input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    box-sizing: border-box;
}

.lokasi-edit-group input:focus {
    border-color: #2563eb;
}

.lokasi-edit-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 25px;
}

.lokasi-edit-btn {
    padding: 11px 17px;
    border-radius: 8px;
    border: none;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.lokasi-edit-save {
    background: #2563eb;
    color: white;
}

.lokasi-edit-save:hover {
    background: #1d4ed8;
}

.lokasi-edit-back {
    background: #f1f5f9;
    color: #475569;
}
</style>

<div class="lokasi-edit-page">

    <div class="lokasi-edit-header">
        <h2>Edit Lokasi</h2>
        <p>Perbarui informasi lokasi kegiatan OSIS.</p>
    </div>

    <div class="lokasi-edit-card">

        <form
            action="<?= h(linkTo('lokasi&action=update')) ?>"
            method="POST">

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

            <div class="lokasi-edit-group">
                <label for="namalokasi">Nama Lokasi</label>

                <input
                    type="text"
                    id="namalokasi"
                    name="namalokasi"
                    value="<?= h($lokasi['namalokasi']) ?>"
                    maxlength="100"
                    placeholder="Masukkan nama lokasi"
                    required
                >
            </div>

            <div class="lokasi-edit-actions">

                <a
                    href="<?= h(linkTo('lokasi')) ?>"
                    class="lokasi-edit-btn lokasi-edit-back">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="lokasi-edit-btn lokasi-edit-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>

