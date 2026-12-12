
<?php
$notice = getNotice();
?>

<style>
.lokasi-page {
    width: 100%;
    color: #1e293b;
}

.lokasi-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.lokasi-header h2 {
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 700;
}

.lokasi-header p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
}

.btn-lokasi {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.btn-primary-lokasi {
    background: #2563eb;
    color: white;
}

.btn-primary-lokasi:hover {
    background: #1d4ed8;
    color: white;
}

.lokasi-alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}

.lokasi-alert.success {
    background: #dcfce7;
    color: #166534;
}

.lokasi-alert.error {
    background: #fee2e2;
    color: #991b1b;
}

.lokasi-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
}

.lokasi-card-header {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #e2e8f0;
}

.lokasi-card-header h3 {
    margin: 0;
    font-size: 17px;
}

.lokasi-search {
    width: 260px;
    max-width: 100%;
    padding: 10px 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
}

.lokasi-search:focus {
    border-color: #2563eb;
}

.lokasi-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.lokasi-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.lokasi-table th,
.lokasi-table td {
    padding: 15px 20px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
}

.lokasi-table th {
    background: #f8fafc;
    color: #64748b;
    font-size: 12px;
    text-transform: uppercase;
}

.lokasi-table tbody tr:hover {
    background: #f8fafc;
}

.lokasi-number {
    color: #64748b;
    width: 60px;
}

.lokasi-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.lokasi-action {
    padding: 7px 10px;
    border-radius: 6px;
    border: none;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.action-detail {
    background: #e0f2fe;
    color: #0369a1;
}

.action-edit {
    background: #fef3c7;
    color: #92400e;
}

.action-delete {
    background: #fee2e2;
    color: #b91c1c;
}

.lokasi-empty {
    text-align: center !important;
    padding: 35px !important;
    color: #94a3b8;
}

@media (max-width: 600px) {
    .lokasi-header {
        align-items: flex-start;
    }

    .lokasi-search {
        width: 100%;
    }
}
</style>

<div class="lokasi-page">

    <div class="lokasi-header">
        <div>
            <h2>Kelola Lokasi</h2>
            <p>Kelola daftar lokasi untuk kegiatan OSIS.</p>
        </div>

        <a href="<?= h(linkTo('lokasi&action=create')) ?>"
           class="btn-lokasi btn-primary-lokasi">
            + Tambah Lokasi
        </a>
    </div>

    <?php if ($notice): ?>
        <div class="lokasi-alert <?= h($notice['type']) ?>">
            <?= h($notice['message']) ?>
        </div>
    <?php endif; ?>

    <div class="lokasi-card">

        <div class="lokasi-card-header">
            <h3>Daftar Lokasi</h3>

            <input
                type="text"
                id="searchLokasi"
                class="lokasi-search"
                placeholder="Cari nama lokasi..."
            >
        </div>

        <div class="lokasi-table-wrapper">
            <table class="lokasi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="lokasiTableBody">
                    <?php if (!empty($lokasi)): ?>
                        <?php foreach ($lokasi as $index => $item): ?>
                            <tr>
                                <td class="lokasi-number">
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= h($item['namalokasi']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <div class="lokasi-actions">

                                        <a
                                            href="<?= h(linkTo('lokasi&action=show&id=' . $item['idlokasi'])) ?>"
                                            class="lokasi-action action-detail">
                                            Detail
                                        </a>

                                        <a
                                            href="<?= h(linkTo('lokasi&action=edit&id=' . $item['idlokasi'])) ?>"
                                            class="lokasi-action action-edit">
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="<?= h(linkTo('lokasi&action=delete')) ?>"
                                            onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">

                                            <input
                                                type="hidden"
                                                name="_token"
                                                value="<?= h(Auth::token()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="idlokasi"
                                                value="<?= h($item['idlokasi']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="lokasi-action action-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="lokasi-empty">
                                Belum ada data lokasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchLokasi').addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('#lokasiTableBody tr');

    rows.forEach(function (row) {
        const nama = row.cells[1]?.textContent.toLowerCase() || '';
        row.style.display = nama.includes(keyword) ? '' : 'none';
    });
});
</script>
