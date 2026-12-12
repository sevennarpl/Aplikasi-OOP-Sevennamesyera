
<?php
$agenda = $agenda ?? [];
$pesan = getNotice();

$routeAgenda = Auth::isPetugas()
    ? 'agenda-petugas'
    : 'agenda-admin';

$totalAgenda = count($agenda);
$totalDirencanakan = 0;
$totalBerlangsung = 0;
$totalSelesai = 0;
$totalDibatalkan = 0;

foreach ($agenda as $item) {
    switch ($item['status'] ?? '') {
        case 'direncanakan':
            $totalDirencanakan++;
            break;
        case 'berlangsung':
            $totalBerlangsung++;
            break;
        case 'selesai':
            $totalSelesai++;
            break;
        case 'dibatalkan':
            $totalDibatalkan++;
            break;
    }
}
?>

<style>
.agenda-index {
    color: #26334d;
    padding-bottom: 30px;
}

.agenda-index * {
    box-sizing: border-box;
}

/* HEADER */
.ai-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 23px;
}

.ai-header h1 {
    font-size: 25px;
    font-weight: 800;
    margin: 0;
    color: #202b45;
}

.ai-header p {
    color: #929caf;
    font-size: 13px;
    margin: 7px 0 0;
}

.ai-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    border-radius: 10px;
    color: white;
    background: linear-gradient(110deg, #4056e8, #7954dc);
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 6px 15px rgba(79, 83, 213, .2);
    transition: .2s;
}

.ai-add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 20px rgba(79, 83, 213, .28);
}

/* NOTIFICATION */
.ai-alert {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 14px 17px;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 650;
    margin-bottom: 20px;
}

.ai-alert.success {
    color: #168453;
    background: #e9f9f0;
    border: 1px solid #c9efd9;
}

.ai-alert.error {
    color: #c74343;
    background: #fff0f0;
    border: 1px solid #ffd8d8;
}

/* STATISTICS */
.ai-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.ai-stat {
    position: relative;
    overflow: hidden;
    padding: 19px;
    border-radius: 14px;
    background: white;
    border: 1px solid #edf0f6;
    box-shadow: 0 4px 15px rgba(31, 45, 80, .025);
    transition: .2s;
}

.ai-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(31, 45, 80, .07);
}

.ai-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.ai-stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
}

.ai-stat-total .ai-stat-icon {
    color: #6653db;
    background: #efedff;
}

.ai-stat-plan .ai-stat-icon {
    color: #dc9735;
    background: #fff3df;
}

.ai-stat-running .ai-stat-icon {
    color: #209a65;
    background: #e5f8ed;
}

.ai-stat-finished .ai-stat-icon {
    color: #3982db;
    background: #e8f2ff;
}

.ai-stat-number {
    font-size: 27px;
    font-weight: 850;
    margin-top: 16px;
    color: #283550;
    line-height: 1;
}

.ai-stat-label {
    color: #929caf;
    font-size: 11px;
    font-weight: 650;
    margin-top: 8px;
}

.ai-stat-decoration {
    position: absolute;
    right: -19px;
    bottom: -28px;
    font-size: 82px;
    opacity: .045;
}

/* TABLE CARD */
.ai-table-card {
    background: white;
    border: 1px solid #edf0f6;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(31, 45, 80, .025);
}

.ai-table-heading {
    padding: 21px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #edf0f6;
}

.ai-table-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ai-table-title-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    color: #6955dc;
    background: #efedff;
    font-size: 16px;
}

.ai-table-title h2 {
    font-size: 14px;
    font-weight: 800;
    color: #293650;
    margin: 0;
}

.ai-table-title p {
    font-size: 10px;
    color: #9aa4b5;
    margin: 5px 0 0;
}

.ai-tools {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.ai-search {
    position: relative;
    width: 230px;
}

.ai-search i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #a0a9b8;
    font-size: 12px;
}

.ai-search input {
    width: 100%;
    height: 40px;
    padding: 0 12px 0 35px;
    border: 1px solid #e7eaf1;
    border-radius: 9px;
    outline: none;
    font-size: 11px;
    color: #44516a;
    background: #fafbfe;
}

.ai-search input:focus {
    border-color: #8275e9;
    box-shadow: 0 0 0 3px rgba(110, 91, 219, .08);
}

.ai-filter {
    height: 40px;
    padding: 0 12px;
    border: 1px solid #e7eaf1;
    border-radius: 9px;
    background: #fafbfe;
    color: #65718a;
    font-size: 11px;
    outline: none;
}

/* TABLE */
.ai-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.ai-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

.ai-table thead {
    background: #f8f9fd;
}

.ai-table th {
    text-align: left;
    padding: 14px 15px;
    color: #929caf;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

.ai-table td {
    padding: 15px;
    border-top: 1px solid #f0f2f7;
    font-size: 11px;
    color: #64718a;
    vertical-align: middle;
}

.ai-table tbody tr {
    transition: .18s;
}

.ai-table tbody tr:hover {
    background: #fafaff;
}

.ai-number {
    color: #a2aabd !important;
    font-weight: 750;
}

.ai-agenda-name {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 180px;
}

.ai-agenda-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6654d9;
    background: #efedff;
    flex-shrink: 0;
}

.ai-agenda-name strong {
    display: block;
    font-size: 11px;
    color: #34415b;
    font-weight: 800;
    max-width: 190px;
}

.ai-agenda-name small {
    display: block;
    color: #a0a9b8;
    font-size: 9px;
    margin-top: 5px;
}

.ai-category {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 7px;
    background: #f0efff;
    color: #705bd9;
    font-size: 10px;
    font-weight: 750;
}

.ai-location,
.ai-date,
.ai-duration {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.ai-location i,
.ai-date i,
.ai-duration i {
    color: #929be0;
}

.ai-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.ai-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.ai-status.planned {
    background: #fff5df;
    color: #c28a25;
}

.ai-status.running {
    background: #e5f8ed;
    color: #20975b;
}

.ai-status.finished {
    background: #eaf1ff;
    color: #4567d8;
}

.ai-status.cancelled {
    background: #ffeded;
    color: #d44f4f;
}

/* ACTIONS */
.ai-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.ai-action {
    width: 31px;
    height: 31px;
    border: none;
    border-radius: 8px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    cursor: pointer;
    font-size: 11px;
    transition: .2s;
}

.ai-action:hover {
    transform: translateY(-2px);
}

.ai-view {
    color: #3982db;
    background: #eaf3ff;
}

.ai-edit {
    color: #8a64cf;
    background: #f2edff;
}

.ai-delete {
    color: #dc5b5b;
    background: #fff0f0;
}

.ai-delete-form {
    display: inline;
    margin: 0;
}

.ai-empty {
    text-align: center;
    padding: 55px 20px !important;
}

.ai-empty-icon {
    width: 62px;
    height: 62px;
    border-radius: 18px;
    background: #f0efff;
    color: #705bd9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 23px;
}

.ai-empty strong {
    display: block;
    color: #45516b;
    font-size: 13px;
    margin-bottom: 6px;
}

.ai-empty span {
    color: #a0a9b8;
    font-size: 11px;
}

.ai-no-result {
    display: none;
    padding: 28px;
    text-align: center;
    font-size: 12px;
    color: #98a2b4;
}

/* FOOTER */
.ai-table-footer {
    padding: 15px 22px;
    border-top: 1px solid #edf0f6;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    color: #9aa4b5;
    font-size: 10px;
}

@media(max-width: 900px) {
    .ai-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .ai-header h1 {
        font-size: 21px;
    }

    .ai-add-btn {
        width: 100%;
    }

    .ai-table-heading {
        padding: 17px;
    }

    .ai-tools {
        width: 100%;
    }

    .ai-search {
        width: 100%;
        flex: 1;
    }

    .ai-filter {
        width: 100%;
    }

    .ai-stat {
        padding: 15px;
    }

    .ai-stat-number {
        font-size: 23px;
    }
}
</style>

<div class="agenda-index">

    <!-- HEADER -->
    <div class="ai-header">
        <div>
            <h1>Manajemen Agenda</h1>
            <p>Kelola dan pantau seluruh kegiatan organisasi OSIS.</p>
        </div>

        <a href="<?= h(linkTo($routeAgenda . '&action=create')) ?>"
           class="ai-add-btn">
            <i class="fa-solid fa-plus"></i>
            Tambah Agenda
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <?php if ($pesan): ?>
        <div class="ai-alert <?= h($pesan['type']) ?>">
            <i class="fa-solid <?= $pesan['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= h($pesan['message']) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="ai-stats">

        <div class="ai-stat ai-stat-total">
            <div class="ai-stat-top">
                <div class="ai-stat-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <i class="fa-solid fa-chart-column ai-stat-decoration"></i>
            </div>
            <div class="ai-stat-number"><?= $totalAgenda ?></div>
            <div class="ai-stat-label">Total Agenda</div>
        </div>

        <div class="ai-stat ai-stat-plan">
            <div class="ai-stat-top">
                <div class="ai-stat-icon">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <i class="fa-solid fa-clock ai-stat-decoration"></i>
            </div>
            <div class="ai-stat-number"><?= $totalDirencanakan ?></div>
            <div class="ai-stat-label">Direncanakan</div>
        </div>

        <div class="ai-stat ai-stat-running">
            <div class="ai-stat-top">
                <div class="ai-stat-icon">
                    <i class="fa-solid fa-spinner"></i>
                </div>
                <i class="fa-solid fa-bolt ai-stat-decoration"></i>
            </div>
            <div class="ai-stat-number"><?= $totalBerlangsung ?></div>
            <div class="ai-stat-label">Sedang Berlangsung</div>
        </div>

        <div class="ai-stat ai-stat-finished">
            <div class="ai-stat-top">
                <div class="ai-stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <i class="fa-solid fa-award ai-stat-decoration"></i>
            </div>
            <div class="ai-stat-number"><?= $totalSelesai ?></div>
            <div class="ai-stat-label">Selesai</div>
        </div>

    </div>

    <!-- TABEL AGENDA -->
    <div class="ai-table-card">

        <div class="ai-table-heading">

            <div class="ai-table-title">
                <div class="ai-table-title-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h2>Daftar Agenda</h2>
                    <p>Data seluruh kegiatan OSIS yang tersimpan.</p>
                </div>
            </div>

            <div class="ai-tools">

                <div class="ai-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="search"
                        id="cariAgenda"
                        placeholder="Cari nama, kategori, lokasi..."
                    >
                </div>

                <select id="filterStatus" class="ai-filter">
                    <option value="">Semua Status</option>
                    <option value="direncanakan">Direncanakan</option>
                    <option value="berlangsung">Berlangsung</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>

            </div>

        </div>

        <div class="ai-table-wrap">

            <table class="ai-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Agenda</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelAgenda">

                    <?php if (!empty($agenda)): ?>

                        <?php foreach ($agenda as $i => $item): ?>

                            <?php
                            $statusItem = $item['status'] ?? 'direncanakan';

                            $statusClass = [
                                'direncanakan' => 'planned',
                                'berlangsung' => 'running',
                                'selesai' => 'finished',
                                'dibatalkan' => 'cancelled'
                            ][$statusItem] ?? 'planned';

                            $statusLabel = [
                                'direncanakan' => 'Direncanakan',
                                'berlangsung' => 'Berlangsung',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan'
                            ][$statusItem] ?? ucfirst($statusItem);
                            ?>

                            <tr class="agenda-row"
                                data-status="<?= h($statusItem) ?>">

                                <td class="ai-number">
                                    <?= $i + 1 ?>
                                </td>

                                <td>
                                    <div class="ai-agenda-name">
                                        <div class="ai-agenda-icon">
                                            <i class="fa-solid fa-calendar-check"></i>
                                        </div>

                                        <div>
                                            <strong><?= h($item['namaagenda']) ?></strong>
                                            <small>
                                                ID Agenda #<?= h($item['idagenda']) ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="ai-category">
                                        <i class="fa-solid fa-tag"></i>
                                        <?= h($item['namakategori'] ?? '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="ai-location">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <?= h($item['namalokasi'] ?? '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="ai-date">
                                        <i class="fa-regular fa-calendar"></i>

                                        <?= !empty($item['tanggalmulai'])
                                            ? date('d M Y', strtotime($item['tanggalmulai']))
                                            : '-' ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="ai-duration">
                                        <i class="fa-regular fa-clock"></i>
                                        <?= h($item['durasi'] ?: '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="ai-status <?= h($statusClass) ?>">
                                        <?= h($statusLabel) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="ai-actions">

                                        <!-- LIHAT -->
                                        <a
                                            href="<?= h(linkTo($routeAgenda . '&action=show&id=' . $item['idagenda'])) ?>"
                                            class="ai-action ai-view"
                                            title="Detail Agenda">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <!-- EDIT -->
                                        <a
                                            href="<?= h(linkTo($routeAgenda . '&action=edit&id=' . $item['idagenda'])) ?>"
                                            class="ai-action ai-edit"
                                            title="Edit Agenda">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <!-- HAPUS -->
                                        <form
                                            action="<?= h(linkTo($routeAgenda . '&action=delete')) ?>"
                                            method="POST"
                                            class="ai-delete-form"
                                            onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">

                                            <input
                                                type="hidden"
                                                name="_token"
                                                value="<?= h(Auth::token()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="idagenda"
                                                value="<?= h($item['idagenda']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="ai-action ai-delete"
                                                title="Hapus Agenda">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="ai-empty">
                                <div class="ai-empty-icon">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                </div>
                                <strong>Belum Ada Agenda</strong>
                                <span>Silakan tambahkan agenda kegiatan OSIS.</span>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div id="agendaTidakDitemukan" class="ai-no-result">
            <i class="fa-solid fa-magnifying-glass"></i>
            Agenda yang kamu cari tidak ditemukan.
        </div>

        <div class="ai-table-footer">
            <span>
                <i class="fa-solid fa-database"></i>
                Total <?= $totalAgenda ?> agenda tersimpan
            </span>

            <span>
                OSIS SMART · Manajemen Kegiatan
            </span>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('cariAgenda');
    const filter = document.getElementById('filterStatus');
    const rows = document.querySelectorAll('.agenda-row');
    const pesan = document.getElementById('agendaTidakDitemukan');

    function filterAgenda() {
        const keyword = input.value.toLowerCase().trim();
        const status = filter.value;

        let ditemukan = 0;

        rows.forEach(function (row) {
            const cocokTeks = row.textContent.toLowerCase().includes(keyword);
            const cocokStatus = status === '' || row.dataset.status === status;

            const tampil = cocokTeks && cocokStatus;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                ditemukan++;
            }
        });

        pesan.style.display =
            rows.length > 0 && ditemukan === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', filterAgenda);
    filter.addEventListener('change', filterAgenda);

});
</script>
