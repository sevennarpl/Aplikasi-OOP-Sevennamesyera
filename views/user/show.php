
<style>
.user-detail-page{padding:24px;color:#1e293b}
.user-detail-card{max-width:700px;background:#fff;padding:28px;border-radius:16px;box-shadow:0 5px 25px #0f172a0d}
.user-detail-heading{margin-bottom:25px}
.user-detail-heading h2{margin:0 0 7px;font-size:25px}
.user-detail-heading p{margin:0;color:#64748b}
.user-detail-avatar{width:85px;height:85px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#dbeafe;color:#2563eb;font-size:34px;font-weight:800;margin-bottom:20px}
.user-detail-row{display:flex;justify-content:space-between;gap:15px;padding:16px 0;border-bottom:1px solid #f1f5f9}
.user-detail-row span:first-child{color:#64748b}
.user-detail-row strong{text-align:right}
.user-role{padding:6px 12px;border-radius:20px;font-size:12px}
.role-admin{background:#ede9fe;color:#6d28d9}
.role-petugas{background:#dcfce7;color:#15803d}
.user-detail-actions{display:flex;gap:12px;margin-top:25px}
.user-btn{padding:12px 18px;border-radius:9px;text-decoration:none;font-weight:700}
.user-btn-primary{background:#2563eb;color:white}
.user-btn-secondary{background:#f1f5f9;color:#475569}
@media(max-width:500px){.user-detail-page{padding:15px}.user-detail-card{padding:20px}.user-detail-row{flex-direction:column}.user-detail-row strong{text-align:left}}
</style>

<div class="user-detail-page">
    <div class="user-detail-card">
        <div class="user-detail-heading">
            <h2><i class="fa-solid fa-id-card"></i> Detail User</h2>
            <p>Informasi lengkap akun pengguna.</p>
        </div>

        <div class="user-detail-avatar">
            <?= h(strtoupper(substr($user['namauser'] ?? 'U', 0, 1))) ?>
        </div>

        <div class="user-detail-row">
            <span>ID User</span>
            <strong><?= h($user['iduser']) ?></strong>
        </div>

        <div class="user-detail-row">
            <span>Nama Lengkap</span>
            <strong><?= h($user['namauser']) ?></strong>
        </div>

        <div class="user-detail-row">
            <span>Username</span>
            <strong><?= h($user['username']) ?></strong>
        </div>

        <div class="user-detail-row">
            <span>Nomor HP</span>
            <strong><?= h($user['nohp'] ?: '-') ?></strong>
        </div>

        <div class="user-detail-row">
            <span>Role</span>
            <strong>
                <span class="user-role <?= $user['role'] === 'admin' ? 'role-admin' : 'role-petugas' ?>">
                    <?= h(ucfirst($user['role'])) ?>
                </span>
            </strong>
        </div>

        <div class="user-detail-actions">
            <a href="<?= h(linkTo('user&action=edit&id=' . $user['iduser'])) ?>" class="user-btn user-btn-primary">
                <i class="fa-solid fa-pen"></i> Edit User
            </a>

            <a href="<?= h(linkTo('user')) ?>" class="user-btn user-btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
