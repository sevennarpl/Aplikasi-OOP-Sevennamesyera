
<?php $notice = getNotice(); ?>

<style>
.user-form-page{padding:24px;color:#1e293b}
.user-form-card{max-width:750px;background:white;padding:28px;border-radius:16px;box-shadow:0 5px 25px #0f172a0d}
.user-form-card h2{margin:0 0 7px}
.user-muted{color:#64748b;margin-bottom:25px}
.user-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.user-field{display:flex;flex-direction:column;gap:8px}
.user-field.full{grid-column:1/-1}
.user-field label{font-weight:700;font-size:14px}
.user-field input,.user-field select{padding:12px;border:1px solid #e2e8f0;border-radius:9px;width:100%;box-sizing:border-box}
.user-buttons{display:flex;gap:12px;margin-top:25px}
.user-btn{padding:12px 18px;border:0;border-radius:9px;text-decoration:none;font-weight:700;cursor:pointer}
.user-primary{background:#2563eb;color:white}
.user-secondary{background:#f1f5f9;color:#475569}
.user-alert{padding:12px;background:#eff6ff;color:#1d4ed8;border-radius:9px;margin-bottom:18px}
@media(max-width:600px){.user-form-grid{grid-template-columns:1fr}.user-field.full{grid-column:auto}.user-form-page{padding:15px}}
</style>

<div class="user-form-page">
    <div class="user-form-card">
        <h2><i class="fa-solid fa-user-pen"></i> Edit User</h2>
        <p class="user-muted">Perbarui informasi akun pengguna.</p>

        <?php if ($notice): ?>
            <div class="user-alert"><?= h($notice['message'] ?? '') ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= h(linkTo('user&action=update')) ?>">
            <input type="hidden" name="_token" value="<?= h(Auth::token()) ?>">
            <input type="hidden" name="iduser" value="<?= h($user['iduser']) ?>">

            <div class="user-form-grid">
                <div class="user-field full">
                    <label>Nama Lengkap</label>
                    <input type="text" name="namauser" required value="<?= h($user['namauser']) ?>">
                </div>

                <div class="user-field">
                    <label>Username</label>
                    <input type="text" name="username" required value="<?= h($user['username']) ?>">
                </div>

                <div class="user-field">
                    <label>Nomor HP</label>
                    <input type="text" name="nohp" value="<?= h($user['nohp']) ?>">
                </div>

                <div class="user-field full">
                    <label>Password Baru</label>
                    <input type="password" name="password" minlength="6"
                           placeholder="Kosongkan jika tidak ingin mengganti password">
                </div>

                <div class="user-field full">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="petugas" <?= $user['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                    </select>
                </div>
            </div>

            <div class="user-buttons">
                <button type="submit" class="user-btn user-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <a href="<?= h(linkTo('user')) ?>" class="user-btn user-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
