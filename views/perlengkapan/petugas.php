
<?php

$agenda = $agenda ?? [];
$idAgenda = (int) ($idAgenda ?? 0);
$daftarPerlengkapan = $daftarPerlengkapan ?? [];
$editItem = $editItem ?? null;

$status = $status ?? [
    'menunggu' => 0,
    'disetujui' => 0,
    'revisi' => 0
];

$namaAgendaTerpilih = '';

foreach ($agenda as $a) {
    if ((int) $a['idagenda'] === $idAgenda) {
        $namaAgendaTerpilih = $a['namaagenda'];
        break;
    }
}

function perlengkapanStatusLabel($nilai): array
{
    $daftar = [
        'menunggu' => ['Menunggu Pemeriksaan', 'waiting'],
        'disetujui' => ['Disetujui Admin', 'approved'],
        'revisi' => ['Perlu Revisi', 'revision']
    ];

    return $daftar[$nilai] ?? ['Tidak Diketahui', 'waiting'];
}

$semuaDisetujui = !empty($daftarPerlengkapan);

foreach ($daftarPerlengkapan as $item) {
    if ($item['status_pemeriksaan'] !== 'disetujui') {
        $semuaDisetujui = false;
        break;
    }
}
?>

<style>
.perlengkapan-page {
    --primary: #3157d5;
    --text: #202b43;
    --muted: #8490a5;
    --border: #e9edf5;
    color: var(--text);
    padding: 24px;
    width: 100%;
    box-sizing: border-box;
}

.perlengkapan-page * {
    box-sizing: border-box;
}

.perlengkapan-page .page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.perlengkapan-page .heading-title {
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 7px;
}

.perlengkapan-page .heading-desc {
    color: var(--muted);
    font-size: 14px;
    margin: 0;
}

.perlengkapan-page .heading-icon,
.perlengkapan-page .stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.perlengkapan-page .heading-icon {
    background: #edf1ff;
    color: var(--primary);
}

.perlengkapan-page .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.perlengkapan-page .stat-card,
.perlengkapan-page .content-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 17px;
    padding: 21px;
    box-shadow: 0 4px 15px rgba(30,45,80,.04);
}

.perlengkapan-page .stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
}

.perlengkapan-page .stat-waiting {
    background: #fff5df;
    color: #d99516;
}

.perlengkapan-page .stat-approved {
    background: #e5f8ee;
    color: #19975b;
}

.perlengkapan-page .stat-revision {
    background: #ffe9e9;
    color: #dc5151;
}

.perlengkapan-page .stat-label {
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 6px;
    font-weight: 600;
}

.perlengkapan-page .stat-number {
    font-size: 26px;
    font-weight: 800;
}

.perlengkapan-page .content-card {
    margin-bottom: 22px;
}

.perlengkapan-page .section-title {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 6px;
}

.perlengkapan-page .section-desc {
    color: var(--muted);
    font-size: 13px;
    margin: 0 0 20px;
}

.perlengkapan-page .field {
    margin-bottom: 16px;
}

.perlengkapan-page .field-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.perlengkapan-page .form-control {
    width: 100%;
    min-height: 45px;
    border: 1px solid #dfe5ef;
    border-radius: 10px;
    padding: 11px 13px;
    background: #fff;
    font-size: 14px;
    outline: none;
    font-family: inherit;
}

.perlengkapan-page .form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(49,87,213,.10);
}

.perlengkapan-page textarea.form-control {
    min-height: 85px;
    resize: vertical;
}

.perlengkapan-page .form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 15px;
}

.perlengkapan-page .btn-primary,
.perlengkapan-page .btn-edit,
.perlengkapan-page .btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    border-radius: 10px;
    padding: 11px 16px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.perlengkapan-page .btn-primary {
    background: var(--primary);
    color: white;
}

.perlengkapan-page .btn-primary:hover {
    background: #2444b5;
}

.perlengkapan-page .btn-edit {
    background: #edf1ff;
    color: #3157d5;
    border: 1px solid #dce4ff;
    white-space: nowrap;
}

.perlengkapan-page .btn-edit:hover {
    background: #dfe7ff;
}

.perlengkapan-page .btn-cancel {
    background: #f1f3f7;
    color: #596579;
    margin-left: 7px;
}

.perlengkapan-page .agenda-info {
    background: #f4f6ff;
    border: 1px solid #e3e9ff;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 18px;
    color: #344d9c;
    font-size: 13px;
}

.perlengkapan-page .table-wrap {
    width: 100%;
    overflow-x: auto;
}

.perlengkapan-page table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.perlengkapan-page th {
    text-align: left;
    padding: 13px;
    font-size: 11px;
    color: #8490a5;
    background: #f8f9fc;
    border-bottom: 1px solid var(--border);
}

.perlengkapan-page td {
    padding: 14px 13px;
    font-size: 13px;
    border-bottom: 1px solid #f0f2f7;
    vertical-align: top;
}

.perlengkapan-page .item-name {
    font-weight: 750;
    margin-bottom: 5px;
}

.perlengkapan-page .status-badge {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.perlengkapan-page .waiting {
    color: #a66b00;
    background: #fff3d6;
}

.perlengkapan-page .approved {
    color: #13834c;
    background: #ddf6e8;
}

.perlengkapan-page .revision {
    color: #c33f3f;
    background: #ffe5e5;
}

.perlengkapan-page .revision-note {
    background: #fff0f0;
    border: 1px solid #ffcaca;
    border-left: 4px solid #dc5151;
    color: #963737;
    padding: 12px;
    border-radius: 9px;
    min-width: 210px;
}

.perlengkapan-page .revision-note-title {
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 7px;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #c33f3f;
}

.perlengkapan-page .revision-note-content {
    font-size: 12px;
    line-height: 1.6;
    white-space: normal;
    overflow-wrap: anywhere;
}

.perlengkapan-page .note-box {
    background: #fff7e8;
    color: #8c641d;
    padding: 9px;
    border-radius: 8px;
    font-size: 12px;
    min-width: 180px;
}

.perlengkapan-page .btn-delete {
    background: #fff0f0;
    color: #d34b4b;
    border: 1px solid #ffdddd;
    padding: 8px 11px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.perlengkapan-page .empty-state {
    text-align: center;
    padding: 35px 15px;
    color: var(--muted);
}

.perlengkapan-page .success-banner {
    padding: 14px;
    background: #e5f8ed;
    color: #18794a;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 700;
}

.perlengkapan-page .edit-panel {
    border: 1px solid #dce4ff;
    background: #f8f9ff;
}

.perlengkapan-page .edit-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.perlengkapan-page .edit-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e7edff;
    color: #3157d5;
    border-radius: 12px;
    font-size: 18px;
}

@media(max-width:850px) {
    .perlengkapan-page .stats-grid {
        grid-template-columns: 1fr;
    }

    .perlengkapan-page .form-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width:550px) {
    .perlengkapan-page {
        padding: 14px;
    }

    .perlengkapan-page .form-grid {
        grid-template-columns: 1fr;
    }

    .perlengkapan-page .heading-title {
        font-size: 21px;
    }
}
</style>

<div class="perlengkapan-page">

    <div class="page-heading">
        <div>
            <h2 class="heading-title">Perlengkapan Kegiatan</h2>
            <p class="heading-desc">
                Kelola kebutuhan perlengkapan untuk setiap agenda OSIS.
            </p>
        </div>

        <div class="heading-icon">
            <i class="fa-solid fa-box-open"></i>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-waiting">◷</div>
            <div>
                <div class="stat-label">Menunggu Pemeriksaan</div>
                <div class="stat-number">
                    <?= (int) ($status['menunggu'] ?? 0) ?>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-approved">✓</div>
            <div>
                <div class="stat-label">Disetujui Admin</div>
                <div class="stat-number">
                    <?= (int) ($status['disetujui'] ?? 0) ?>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-revision">!</div>
            <div>
                <div class="stat-label">Perlu Revisi</div>
                <div class="stat-number">
                    <?= (int) ($status['revisi'] ?? 0) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <h3 class="section-title">Pilih Agenda Kegiatan</h3>
        <p class="section-desc">
            Pilih agenda yang ingin kamu kelola perlengkapannya.
        </p>

        <form method="GET">
            <input type="hidden" name="page" value="perlengkapan-petugas">

            <div class="field">
                <label class="field-label">Agenda Kegiatan</label>

                <select name="idagenda"
                        class="form-control"
                        onchange="this.form.submit()">
                    <option value="">-- Pilih Agenda --</option>

                    <?php foreach ($agenda as $a): ?>
                        <option
                            value="<?= (int) $a['idagenda'] ?>"
                            <?= $idAgenda === (int) $a['idagenda'] ? 'selected' : '' ?>>
                            <?= h($a['namaagenda']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <?php if ($idAgenda > 0 && $namaAgendaTerpilih !== ''): ?>

        <div class="agenda-info">
            <strong>Agenda dipilih:</strong>
            <?= h($namaAgendaTerpilih) ?>
        </div>

        <?php if ($editItem !== null): ?>

            <div class="content-card edit-panel" id="form-edit">
                <div class="edit-heading">
                    <div class="edit-icon">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="section-title">Perbaiki Perlengkapan</h3>
                        <p class="section-desc" style="margin:4px 0 0;">
                            Perbaiki data sesuai catatan dari Admin.
                        </p>
                    </div>
                </div>

                <div class="revision-note" style="margin-bottom:20px;">
                    <div class="revision-note-title">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        CATATAN REVISI DARI ADMIN
                    </div>

                    <div class="revision-note-content">
                        <?php if (!empty($editItem['catatan_admin'])): ?>
                            <?= nl2br(h($editItem['catatan_admin'])) ?>
                        <?php else: ?>
                            Admin belum menuliskan detail revisi.
                        <?php endif; ?>
                    </div>
                </div>

                <form method="POST"
                      action="<?= linkTo('perlengkapan-petugas') ?>&action=update">

                    <input type="hidden"
                           name="_token"
                           value="<?= htmlspecialchars(Auth::token(), ENT_QUOTES, 'UTF-8') ?>">

                    <input type="hidden"
                           name="idperlengkapan"
                           value="<?= (int) $editItem['idperlengkapan'] ?>">

                    <input type="hidden"
                           name="idagenda"
                           value="<?= (int) $editItem['idagenda'] ?>">

                    <div class="form-grid">
                        <div class="field">
                            <label class="field-label">Nama Perlengkapan</label>
                            <input type="text"
                                   name="nama_perlengkapan"
                                   class="form-control"
                                   maxlength="150"
                                   value="<?= h($editItem['nama_perlengkapan']) ?>"
                                   required>
                        </div>

                        <div class="field">
                            <label class="field-label">Jumlah</label>
                            <input type="number"
                                   name="jumlah"
                                   class="form-control"
                                   min="1"
                                   value="<?= (int) $editItem['jumlah'] ?>"
                                   required>
                        </div>

                        <div class="field">
                            <label class="field-label">Satuan</label>
                            <select name="satuan" class="form-control" required>
                                <?php
                                $satuanPilihan = [
                                    'buah', 'unit', 'set', 'pak',
                                    'lembar', 'meter', 'liter',
                                    'dus', 'roll', 'lainnya'
                                ];
                                ?>

                                <?php foreach ($satuanPilihan as $satuan): ?>
                                    <option
                                        value="<?= h($satuan) ?>"
                                        <?= ($editItem['satuan'] ?? '') === $satuan ? 'selected' : '' ?>>
                                        <?= ucfirst(h($satuan)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">Keterangan Tambahan</label>
                        <textarea name="keterangan"
                                  class="form-control"
                                  placeholder="Perbaiki keterangan jika diperlukan..."><?= h($editItem['keterangan'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Ulang ke Admin
                    </button>

                    <a href="<?= linkTo('perlengkapan-petugas') ?>&idagenda=<?= $idAgenda ?>"
                       class="btn-cancel">
                        Batal
                    </a>
                </form>
            </div>

        <?php else: ?>

            <div class="content-card">
                <h3 class="section-title">Tambah Perlengkapan</h3>
                <p class="section-desc">
                    Isi kebutuhan perlengkapan kegiatan. Setelah disimpan,
                    laporan akan langsung masuk ke Admin.
                </p>

                <form method="POST"
                      action="<?= linkTo('perlengkapan-petugas') ?>&action=store">

                    <input type="hidden"
                           name="_token"
                           value="<?= htmlspecialchars(Auth::token(), ENT_QUOTES, 'UTF-8') ?>">

                    <input type="hidden"
                           name="idagenda"
                           value="<?= $idAgenda ?>">

                    <div class="form-grid">
                        <div class="field">
                            <label class="field-label">Nama Perlengkapan</label>
                            <input type="text"
                                   name="nama_perlengkapan"
                                   class="form-control"
                                   placeholder="Contoh: Sapu, kursi, meja"
                                   maxlength="150"
                                   required>
                        </div>

                        <div class="field">
                            <label class="field-label">Jumlah</label>
                            <input type="number"
                                   name="jumlah"
                                   class="form-control"
                                   min="1"
                                   value="1"
                                   required>
                        </div>

                        <div class="field">
                            <label class="field-label">Satuan</label>
                            <select name="satuan" class="form-control" required>
                                <option value="buah">Buah</option>
                                <option value="unit">Unit</option>
                                <option value="set">Set</option>
                                <option value="pak">Pak</option>
                                <option value="lembar">Lembar</option>
                                <option value="meter">Meter</option>
                                <option value="liter">Liter</option>
                                <option value="dus">Dus</option>
                                <option value="roll">Roll</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">Keterangan Tambahan</label>
                        <textarea name="keterangan"
                                  class="form-control"
                                  placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-paper-plane"></i>
                        Simpan & Kirim ke Admin
                    </button>
                </form>
            </div>

        <?php endif; ?>

        <div class="content-card">
            <h3 class="section-title">Daftar Perlengkapan</h3>
            <p class="section-desc">
                Perhatikan catatan Admin jika perlengkapan diminta untuk direvisi.
            </p>

            <?php if ($semuaDisetujui): ?>
                <div class="success-banner">
                    ✓ Semua perlengkapan untuk agenda ini sudah disetujui Admin.
                </div>
            <?php endif; ?>

            <?php if (empty($daftarPerlengkapan)): ?>

                <div class="empty-state">
                    <i class="fa-solid fa-box-open fa-2x"></i>
                    <h4>Belum Ada Perlengkapan</h4>
                    <p>Tambahkan perlengkapan melalui formulir di atas.</p>
                </div>

            <?php else: ?>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Perlengkapan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($daftarPerlengkapan as $i => $item): ?>

                                <?php
                                $statusItem = $item['status_pemeriksaan'] ?? 'menunggu';

                                [$labelStatus, $classStatus] =
                                    perlengkapanStatusLabel($statusItem);

                                $catatanAdmin = trim($item['catatan_admin'] ?? '');
                                ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <div class="item-name">
                                            <?= h($item['nama_perlengkapan']) ?>
                                        </div>
                                        <small>
                                            <?= h($item['keterangan'] ?: '-') ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= (int) $item['jumlah'] ?>
                                        <?= h($item['satuan']) ?>
                                    </td>

                                    <td>
                                        <span class="status-badge <?= $classStatus ?>">
                                            <?= h($labelStatus) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($statusItem === 'revisi'): ?>

                                            <div class="revision-note">
                                                <div class="revision-note-title">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    APA YANG HARUS DIPERBAIKI?
                                                </div>

                                                <div class="revision-note-content">
                                                    <?php if ($catatanAdmin !== ''): ?>
                                                        <?= nl2br(h($catatanAdmin)) ?>
                                                    <?php else: ?>
                                                        Admin belum menuliskan detail revisi.
                                                        Silakan hubungi Admin.
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                        <?php elseif ($catatanAdmin !== ''): ?>

                                            <div class="note-box">
                                                <?= nl2br(h($catatanAdmin)) ?>
                                            </div>

                                        <?php else: ?>

                                            <small style="color:#8490a5;">
                                                Belum ada catatan
                                            </small>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($statusItem === 'revisi'): ?>

                                            <a class="btn-edit"
                                               href="<?= linkTo('perlengkapan-petugas') ?>&action=edit&idperlengkapan=<?= (int) $item['idperlengkapan'] ?>&idagenda=<?= $idAgenda ?>">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit / Perbaiki
                                            </a>

                                        <?php elseif ($statusItem === 'disetujui'): ?>

                                            <span style="color:#19975b;font-weight:700;">
                                                ✓ Selesai
                                            </span>

                                        <?php else: ?>

                                            <form method="POST"
                                                  action="<?= linkTo('perlengkapan-petugas') ?>&action=delete"
                                                  onsubmit="return confirm('Yakin ingin menghapus perlengkapan ini?')">

                                                <input type="hidden"
                                                       name="_token"
                                                       value="<?= htmlspecialchars(Auth::token(), ENT_QUOTES, 'UTF-8') ?>">

                                                <input type="hidden"
                                                       name="idperlengkapan"
                                                       value="<?= (int) $item['idperlengkapan'] ?>">

                                                <input type="hidden"
                                                       name="idagenda"
                                                       value="<?= $idAgenda ?>">

                                                <button type="submit" class="btn-delete">
                                                    Hapus
                                                </button>
                                            </form>

                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </div>

    <?php else: ?>

        <div class="content-card">
            <div class="empty-state">
                <i class="fa-solid fa-calendar-check fa-2x"></i>
                <h4>Pilih Agenda Terlebih Dahulu</h4>
                <p>Silakan pilih agenda untuk mulai mengelola perlengkapan.</p>
            </div>
        </div>

    <?php endif; ?>

</div>
