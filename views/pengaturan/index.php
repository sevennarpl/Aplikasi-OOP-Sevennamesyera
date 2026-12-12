
<?php
$notice = getNotice();
?>

<style>
.setting-page {
    color: #1e293b;
    padding-bottom: 30px;
}

.setting-heading {
    margin-bottom: 25px;
}

.setting-heading span {
    color: #6366f1;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.setting-heading h1 {
    margin: 8px 0;
    font-size: 27px;
    font-weight: 800;
}

.setting-heading p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
}

.setting-alert {
    padding: 13px 16px;
    border-radius: 11px;
    margin-bottom: 20px;
    font-size: 13px;
}

.setting-alert.success {
    background: #dcfce7;
    color: #166534;
}

.setting-alert.error {
    background: #fee2e2;
    color: #991b1b;
}

.setting-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.setting-card {
    background: white;
    border: 1px solid #e5eaf2;
    border-radius: 17px;
    padding: 23px;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .035);
}

.setting-card.full {
    grid-column: 1 / -1;
}

.setting-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
}

.setting-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    font-size: 17px;
}

.setting-icon.purple {
    background: #efedff;
    color: #6955dd;
}

.setting-icon.blue {
    background: #e8f2ff;
    color: #3983dc;
}

.setting-icon.orange {
    background: #fff2e5;
    color: #e99439;
}

.setting-icon.green {
    background: #e5f8ee;
    color: #249b60;
}

.setting-card-header h2 {
    font-size: 15px;
    margin: 0;
    font-weight: 800;
}

.setting-card-header p {
    color: #94a3b8;
    font-size: 11px;
    margin: 5px 0 0;
}

.setting-field {
    margin-bottom: 17px;
}

.setting-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #475569;
}

.setting-field input,
.setting-field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #dce3ed;
    background: #f8fafc;
    border-radius: 10px;
    outline: none;
    font: inherit;
    font-size: 13px;
    color: #1e293b;
}

.setting-field input:focus,
.setting-field textarea:focus {
    border-color: #7770e8;
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
}

.setting-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    color: white;
    background: linear-gradient(120deg, #4f46e5, #8055dc);
    border: none;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
}

.setting-save:hover {
    opacity: .9;
}

.setting-theme-options {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.setting-theme-option {
    display: block;
    cursor: pointer;
}

.setting-theme-option input {
    position: absolute;
    opacity: 0;
}

.setting-theme-preview {
    border: 2px solid #e2e8f0;
    border-radius: 13px;
    padding: 15px;
    transition: .2s;
}

.setting-theme-option input:checked + .setting-theme-preview {
    border-color: #6961df;
    background: #f5f3ff;
}

.theme-sample {
    height: 65px;
    border-radius: 8px;
    margin-bottom: 12px;
    padding: 10px;
}

.theme-sample.light {
    background: #f1f5f9;
}

.theme-sample.dark {
    background: #1e293b;
}

.theme-sample-line {
    height: 7px;
    width: 65%;
    border-radius: 10px;
    background: #a5b4fc;
    margin-bottom: 7px;
}

.theme-sample-block {
    height: 20px;
    width: 45%;
    border-radius: 5px;
    background: #cbd5e1;
}

.theme-sample.dark .theme-sample-block {
    background: #475569;
}

.setting-theme-preview strong {
    font-size: 12px;
}

.setting-readonly {
    padding: 13px;
    background: #f8fafc;
    border: 1px solid #e8edf4;
    border-radius: 10px;
    font-size: 13px;
    color: #475569;
}

.setting-readonly small {
    display: block;
    color: #94a3b8;
    margin-bottom: 5px;
}

.setting-note {
    margin-top: 15px;
    color: #94a3b8;
    font-size: 11px;
    line-height: 1.7;
}

@media(max-width: 700px) {
    .setting-grid {
        grid-template-columns: 1fr;
    }

    .setting-card.full {
        grid-column: auto;
    }

    .setting-card {
        padding: 18px;
    }
}
</style>

<div class="setting-page">

    <div class="setting-heading">
        <span>PREFERENSI SISTEM</span>
        <h1>Pengaturan</h1>
        <p>Kelola informasi aplikasi dan preferensi tampilan OSIS SMART.</p>
    </div>

    <?php if ($notice): ?>
        <div class="setting-alert <?= h($notice['type'] ?? 'success') ?>">
            <?= h($notice['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="setting-grid">

        <!-- PROFIL APLIKASI -->
        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-icon purple">
                    <i class="fa-solid fa-window-maximize"></i>
                </div>
                <div>
                    <h2>Profil Aplikasi</h2>
                    <p>Informasi dasar aplikasi.</p>
                </div>
            </div>

            <?php if ($isAdmin): ?>
                <form method="POST" action="<?= h(linkTo('pengaturan')) ?>">
                    <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">
                    <input type="hidden" name="aksi" value="update_aplikasi">

                    <div class="setting-field">
                        <label>Nama Aplikasi</label>
                        <input type="text" name="nama_aplikasi"
                               value="<?= h($pengaturan['nama_aplikasi']) ?>" required>
                    </div>

                    <div class="setting-field">
                        <label>Deskripsi Aplikasi</label>
                        <textarea name="deskripsi" rows="3"><?= h($pengaturan['deskripsi']) ?></textarea>
                    </div>

                    <button class="setting-save" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Profil
                    </button>
                </form>
            <?php else: ?>
                <div class="setting-readonly">
                    <small>Nama Aplikasi</small>
                    <strong><?= h($pengaturan['nama_aplikasi']) ?></strong>
                </div>
                <p class="setting-note"><?= h($pengaturan['deskripsi']) ?></p>
            <?php endif; ?>

        </div>

        <!-- IDENTITAS OSIS -->
        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h2>Identitas OSIS</h2>
                    <p>Informasi organisasi dan sekolah.</p>
                </div>
            </div>

            <?php if ($isAdmin): ?>
                <form method="POST" action="<?= h(linkTo('pengaturan')) ?>">
                    <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">
                    <input type="hidden" name="aksi" value="update_aplikasi">

                    <div class="setting-field">
                        <label>Nama Organisasi</label>
                        <input type="text" name="nama_organisasi"
                               value="<?= h($pengaturan['nama_organisasi']) ?>" required>
                    </div>

                    <div class="setting-field">
                        <label>Nama Sekolah</label>
                        <input type="text" name="nama_sekolah"
                               value="<?= h($pengaturan['nama_sekolah']) ?>">
                    </div>

                    <div class="setting-field">
                        <label>Email Organisasi</label>
                        <input type="email" name="email"
                               value="<?= h($pengaturan['email']) ?>">
                    </div>

                    <div class="setting-field">
                        <label>Nomor Telepon</label>
                        <input type="text" name="no_telepon"
                               value="<?= h($pengaturan['no_telepon']) ?>">
                    </div>

                    <button class="setting-save" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Identitas
                    </button>
                </form>
            <?php else: ?>
                <div class="setting-field">
                    <div class="setting-readonly">
                        <small>Nama Organisasi</small>
                        <?= h($pengaturan['nama_organisasi']) ?>
                    </div>
                </div>
                <div class="setting-field">
                    <div class="setting-readonly">
                        <small>Nama Sekolah</small>
                        <?= h($pengaturan['nama_sekolah'] ?: '-') ?>
                    </div>
                </div>
                <div class="setting-field">
                    <div class="setting-readonly">
                        <small>Email</small>
                        <?= h($pengaturan['email'] ?: '-') ?>
                    </div>
                </div>
                <div class="setting-field">
                    <div class="setting-readonly">
                        <small>Nomor Telepon</small>
                        <?= h($pengaturan['no_telepon'] ?: '-') ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <!-- TAMPILAN -->
        <div class="setting-card full">

            <div class="setting-card-header">
                <div class="setting-icon orange">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <div>
                    <h2>Tampilan</h2>
                    <p>Pilih tema tampilan akun kamu.</p>
                </div>
            </div>

            <form method="POST" action="<?= h(linkTo('pengaturan')) ?>">
                <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">
                <input type="hidden" name="aksi" value="update_tema">

                <div class="setting-theme-options">

                    <label class="setting-theme-option">
                        <input type="radio" name="tema" value="terang"
                            <?= $tema === 'terang' ? 'checked' : '' ?>>

                        <div class="setting-theme-preview">
                            <div class="theme-sample light">
                                <div class="theme-sample-line"></div>
                                <div class="theme-sample-block"></div>
                            </div>
                            <strong>
                                <i class="fa-solid fa-sun"></i>
                                Tema Terang
                            </strong>
                        </div>
                    </label>

                    <label class="setting-theme-option">
                        <input type="radio" name="tema" value="gelap"
                            <?= $tema === 'gelap' ? 'checked' : '' ?>>

                        <div class="setting-theme-preview">
                            <div class="theme-sample dark">
                                <div class="theme-sample-line"></div>
                                <div class="theme-sample-block"></div>
                            </div>
                            <strong>
                                <i class="fa-solid fa-moon"></i>
                                Tema Gelap
                            </strong>
                        </div>
                    </label>

                </div>

                <p class="setting-note">
                    Preferensi tema disimpan untuk akun masing-masing.
                    Penerapan tema ke seluruh halaman perlu dihubungkan pada layout utama.
                </p>

                <button type="submit" class="setting-save">
                    <i class="fa-solid fa-check"></i>
                    Simpan Tema
                </button>
            </form>

        </div>

        <!-- INFORMASI KONTAK -->
        <div class="setting-card full">

            <div class="setting-card-header">
                <div class="setting-icon green">
                    <i class="fa-solid fa-address-card"></i>
                </div>
                <div>
                    <h2>Informasi Kontak</h2>
                    <p>Informasi kontak resmi organisasi OSIS.</p>
                </div>
            </div>

            <div class="setting-grid">
                <div class="setting-readonly">
                    <small><i class="fa-solid fa-envelope"></i> Email</small>
                    <?= h($pengaturan['email'] ?: 'Belum diatur') ?>
                </div>

                <div class="setting-readonly">
                    <small><i class="fa-solid fa-phone"></i> Nomor Telepon</small>
                    <?= h($pengaturan['no_telepon'] ?: 'Belum diatur') ?>
                </div>
            </div>

            <?php if (!$isAdmin): ?>
                <p class="setting-note">
                    Informasi kontak hanya dapat diubah oleh Admin.
                </p>
            <?php endif; ?>

        </div>

    </div>
</div>
