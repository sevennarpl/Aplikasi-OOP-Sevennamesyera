
<?php
$notice = getNotice();
$kategori = $kategori ?? [];
?>

<style>
.kategori-page{padding:25px;color:#1e293b}
.kategori-heading{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px;flex-wrap:wrap}
.kategori-heading h2{font-size:26px;margin:0 0 7px;font-weight:800}
.kategori-heading p{margin:0;color:#64748b}
.kategori-add{background:#2563eb;color:white;padding:12px 18px;border-radius:10px;text-decoration:none;font-weight:700}
.kategori-add:hover{background:#1d4ed8}
.kategori-card{background:white;padding:22px;border-radius:16px;box-shadow:0 5px 25px #0f172a0c}
.kategori-toolbar{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px;flex-wrap:wrap}
.kategori-search{padding:11px 14px;border:1px solid #e2e8f0;border-radius:9px;width:260px;max-width:100%}
.kategori-table-wrap{overflow-x:auto}
.kategori-table{width:100%;border-collapse:collapse;min-width:550px}
.kategori-table th{background:#f8fafc;color:#64748b;text-align:left;padding:14px;font-size:12px}
.kategori-table td{padding:15px 14px;border-bottom:1px solid #f1f5f9;font-size:14px}
.kategori-icon{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;background:#eff6ff;color:#2563eb;border-radius:10px;margin-right:10px}
.kategori-action{display:inline-block;padding:8px 10px;border-radius:7px;text-decoration:none;font-size:12px;font-weight:700;margin:2px}
.kategori-detail{background:#eff6ff;color:#2563eb}
.kategori-edit{background:#fef3c7;color:#b45309}
.kategori-delete{background:#fee2e2;color:#dc2626;border:0;cursor:pointer}
.kategori-alert{padding:13px 16px;border-radius:9px;margin-bottom:18px}
.kategori-empty{text-align:center;padding:35px!important;color:#94a3b8}
@media(max-width:600px){.kategori-page{padding:15px}.kategori-card{padding:15px}}
</style>

<div class="kategori-page">

    <div class="kategori-heading">
        <div>
            <h2><i class="fa-solid fa-layer-group"></i> Kelola Kategori</h2>
            <p>Kelola kategori kegiatan OSIS SMART.</p>
        </div>

        <a href="<?= h(linkTo('kategori&action=create')) ?>" class="kategori-add">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <?php if ($notice): ?>
        <div class="kategori-alert" style="background:#eff6ff;color:#1d4ed8">
            <?= h($notice['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="kategori-card">
        <div class="kategori-toolbar">
            <h3>Daftar Kategori (<?= count($kategori) ?>)</h3>

            <input type="text" id="searchKategori"
                   class="kategori-search"
                   placeholder="Cari kategori...">
        </div>

        <div class="kategori-table-wrap">
            <table class="kategori-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>ID Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="kategoriTableBody">
                <?php if (empty($kategori)): ?>
                    <tr>
                        <td colspan="4" class="kategori-empty">
                            <i class="fa-solid fa-folder-open" style="font-size:35px"></i>
                            <p>Belum ada kategori.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kategori as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <span class="kategori-icon">
                                    <i class="fa-solid fa-folder"></i>
                                </span>
                                <strong><?= h($item['namakategori']) ?></strong>
                            </td>
                            <td>#<?= h($item['idkategori']) ?></td>
                            <td>
                                <a class="kategori-action kategori-detail"
                                   href="<?= h(linkTo('kategori&action=show&id=' . $item['idkategori'])) ?>"
                                   title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a class="kategori-action kategori-edit"
                                   href="<?= h(linkTo('kategori&action=edit&id=' . $item['idkategori'])) ?>"
                                   title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form method="POST"
                                      action="<?= h(linkTo('kategori&action=delete')) ?>"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    <input type="hidden" name="_token"
                                           value="<?= h(Auth::token()) ?>">

                                    <input type="hidden" name="idkategori"
                                           value="<?= h($item['idkategori']) ?>">

                                    <button type="submit"
                                            class="kategori-action kategori-delete"
                                            title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchKategori').addEventListener('input', function () {
    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#kategoriTableBody tr').forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
