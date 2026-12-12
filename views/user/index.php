
<?php
$notice = getNotice();
$users = $users ?? [];
?>

<style>
.user-page{padding:25px;color:#1e293b}
.user-heading{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px;flex-wrap:wrap}
.user-heading h2{font-size:26px;margin:0 0 7px;font-weight:800}
.user-heading p{margin:0;color:#64748b}
.user-add{background:#2563eb;color:white;padding:12px 18px;border-radius:10px;text-decoration:none;font-weight:700}
.user-add:hover{background:#1d4ed8}
.user-card{background:white;padding:22px;border-radius:16px;box-shadow:0 5px 25px #0f172a0c}
.user-toolbar{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px;flex-wrap:wrap}
.user-search{padding:11px 14px;border:1px solid #e2e8f0;border-radius:9px;width:260px;max-width:100%}
.user-table-wrap{overflow-x:auto}
.user-table{width:100%;border-collapse:collapse;min-width:750px}
.user-table th{background:#f8fafc;color:#64748b;text-align:left;padding:14px;font-size:12px}
.user-table td{padding:15px 14px;border-bottom:1px solid #f1f5f9;font-size:14px}

.user-name{
    display:flex;
    align-items:center;
    gap:11px;
    min-width:180px;
}

.user-avatar{
    width:43px;
    height:43px;
    min-width:43px;
    border-radius:50%;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    background:#dbeafe;
    color:#2563eb;
    font-weight:800;
    font-size:15px;
    border:2px solid #e8efff;
}

.user-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    display:block;
}

.user-avatar-fallback{
    display:flex;
    align-items:center;
    justify-content:center;
    width:100%;
    height:100%;
}

.user-name strong{
    font-size:13px;
    color:#334155;
}

.user-role{padding:6px 11px;border-radius:20px;font-size:12px;font-weight:700}
.role-admin{background:#ede9fe;color:#6d28d9}
.role-petugas{background:#dcfce7;color:#15803d}
.user-action{display:inline-block;padding:7px 10px;border-radius:7px;text-decoration:none;font-size:12px;font-weight:700;margin:2px}
.action-detail{background:#eff6ff;color:#2563eb}
.action-edit{background:#fef3c7;color:#b45309}
.action-delete{background:#fee2e2;color:#dc2626;border:0;cursor:pointer}
.user-alert{padding:13px 16px;border-radius:9px;background:#eff6ff;color:#1d4ed8;margin-bottom:18px}
.user-empty{text-align:center;padding:35px!important;color:#94a3b8}

@media(max-width:600px){
    .user-page{padding:15px}
    .user-card{padding:15px}
}
</style>

<div class="user-page">

    <div class="user-heading">
        <div>
            <h2><i class="fa-solid fa-users"></i> Kelola User</h2>
            <p>Kelola akun admin dan petugas OSIS SMART.</p>
        </div>

        <a href="<?= h(linkTo('user&action=create')) ?>" class="user-add">
            <i class="fa-solid fa-user-plus"></i> Tambah User
        </a>
    </div>

    <?php if ($notice): ?>
        <div class="user-alert">
            <?= h($notice['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="user-card">

        <div class="user-toolbar">
            <h3>Daftar Akun (<?= count($users) ?>)</h3>

            <input
                type="text"
                id="searchUser"
                class="user-search"
                placeholder="Cari nama atau username..."
            >
        </div>

        <div class="user-table-wrap">

            <table class="user-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Username</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="userTableBody">

                <?php if (empty($users)): ?>

                    <tr>
                        <td colspan="6" class="user-empty">
                            <i class="fa-solid fa-users" style="font-size:35px"></i>
                            <p>Belum ada akun user.</p>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($users as $i => $item): ?>

                        <?php
                        $nama = $item['namauser'] ?? 'User';
                        $foto = trim($item['foto'] ?? '');
                        $inisial = strtoupper(substr($nama, 0, 1));
                        $role = strtolower($item['role'] ?? 'petugas');
                        ?>

                        <tr>

                            <td><?= $i + 1 ?></td>

                            <td>
                                <div class="user-name">

                                    <div class="user-avatar">

                                        <?php if ($foto !== ''): ?>

                                            <img
                                                src="<?= h($foto) ?>"
                                                alt="Foto <?= h($nama) ?>"
                                                onerror="
                                                    this.style.display='none';
                                                    this.nextElementSibling.style.display='flex';
                                                "
                                            >

                                            <span
                                                class="user-avatar-fallback"
                                                style="display:none"
                                            >
                                                <?= h($inisial) ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="user-avatar-fallback">
                                                <?= h($inisial) ?>
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                    <strong><?= h($nama) ?></strong>

                                </div>
                            </td>

                            <td><?= h($item['username'] ?? '-') ?></td>

                            <td><?= h($item['nohp'] ?: '-') ?></td>

                            <td>
                                <span class="user-role <?= $role === 'admin' ? 'role-admin' : 'role-petugas' ?>">
                                    <?= h(ucfirst($role)) ?>
                                </span>
                            </td>

                            <td>

                                <a
                                    class="user-action action-detail"
                                    href="<?= h(linkTo('user&action=show&id=' . $item['iduser'])) ?>"
                                    title="Detail"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a
                                    class="user-action action-edit"
                                    href="<?= h(linkTo('user&action=edit&id=' . $item['iduser'])) ?>"
                                    title="Edit"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form
                                    action="<?= h(linkTo('user&action=delete')) ?>"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                                >

                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="<?= h(Auth::token()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="iduser"
                                        value="<?= h($item['iduser']) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="user-action action-delete"
                                        title="Hapus"
                                    >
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
document.getElementById('searchUser').addEventListener('input', function () {

    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#userTableBody tr').forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });

});
</script>
