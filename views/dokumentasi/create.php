
<div class="page-heading">
    <div>
        <span class="page-subtitle">MANAJEMEN KEGIATAN</span>
        <h1>Tambah Dokumentasi</h1>
        <p>Unggah foto atau video kegiatan OSIS.</p>
    </div>

    <a href="<?= linkTo('dokumentasi-admin') ?>" class="btn-primary">
        Kembali
    </a>
</div>

<div class="content-card">
    <form
        action="<?= linkTo('dokumentasi-admin&action=store') ?>"
        method="POST"
        enctype="multipart/form-data"
    >

        <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">

        <div class="form-group">
            <label>Nama Agenda</label>

            <select name="idagenda" class="form-control" required>
                <option value="">Pilih Agenda</option>

                <?php foreach ($agenda as $item): ?>
                    <option value="<?= h($item['idagenda']) ?>">
                        <?= h($item['namaagenda']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Dokumentasi</label>

            <select name="jenis" id="jenisDokumentasi" class="form-control" required>
                <option value="">Pilih Jenis</option>
                <option value="foto">Foto</option>
                <option value="video">Video</option>
            </select>
        </div>

        <div class="form-group">
            <label>Upload File</label>

            <input
                type="file"
                name="namafile"
                id="fileDokumentasi"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
                required
            >

            <small id="petunjukFile">
                Pilih jenis dokumentasi terlebih dahulu.
            </small>
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea
                name="keterangan"
                class="form-control"
                rows="4"
                placeholder="Masukkan keterangan dokumentasi..."
            ></textarea>
        </div>

        <button type="submit" class="btn-primary">
            Simpan Dokumentasi
        </button>

        <a href="<?= linkTo('dokumentasi-admin') ?>" class="btn-delete">
            Batal
        </a>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenis = document.getElementById('jenisDokumentasi');
    const file = document.getElementById('fileDokumentasi');
    const petunjuk = document.getElementById('petunjukFile');

    jenis.addEventListener('change', function () {
        if (jenis.value === 'foto') {
            file.accept = 'image/jpeg,image/png,image/webp';
            petunjuk.textContent = 'Format foto: JPG, JPEG, PNG, WEBP. Maksimal 50 MB.';
        } else if (jenis.value === 'video') {
            file.accept = 'video/mp4,video/webm,video/ogg';
            petunjuk.textContent = 'Format video: MP4, WEBM, OGG. Maksimal 50 MB.';
        } else {
            file.accept = '';
            petunjuk.textContent = 'Pilih jenis dokumentasi terlebih dahulu.';
        }

        file.value = '';
    });
});
</script>
