
<?php
$user = $user ?? [];
$notice = getNotice();

$nama = $user['namauser'] ?? '';
$username = $user['username'] ?? '';
$nohp = $user['nohp'] ?? '';
$role = $user['role'] ?? 'user';
$foto = $user['foto'] ?? '';

$inisial = strtoupper(substr($nama ?: 'U', 0, 1));

$roleLabel = [
    'admin' => 'Administrator',
    'petugas' => 'Petugas',
    'user' => 'Pengguna'
];
?>

<style>
/* ======================================
   PROFIL OSIS SMART
====================================== */

.profile-page {
    width: 100%;
    color: #1e293b;
    padding-bottom: 35px;
}

.profile-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 35px;
    border-radius: 24px;
    color: white;
    background: linear-gradient(125deg, #4f46e5, #7c3aed, #9333ea);
    box-shadow: 0 15px 35px rgba(79, 70, 229, .22);
    margin-bottom: 25px;
}

.profile-hero::before,
.profile-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
}

.profile-hero::before {
    width: 230px;
    height: 230px;
    right: 80px;
    top: -130px;
}

.profile-hero::after {
    width: 180px;
    height: 180px;
    right: -35px;
    bottom: -100px;
}

.profile-hero-content {
    position: relative;
    z-index: 1;
}

.profile-subtitle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    opacity: .85;
    margin-bottom: 10px;
}

.profile-hero h1 {
    margin: 0 0 9px;
    font-size: 30px;
    font-weight: 850;
    color: #fff;
}

.profile-hero p {
    margin: 0;
    color: rgba(255,255,255,.83);
    font-size: 14px;
}

.profile-hero-icon {
    position: relative;
    z-index: 1;
    width: 85px;
    height: 85px;
    display: grid;
    place-items: center;
    border-radius: 24px;
    background: rgba(255,255,255,.17);
    border: 1px solid rgba(255,255,255,.25);
    font-size: 38px;
    flex-shrink: 0;
}

/* LAYOUT */

.profile-layout {
    display: grid;
    grid-template-columns: 330px minmax(0, 1fr);
    gap: 23px;
    align-items: start;
}

.profile-card,
.profile-form-card {
    background: #fff;
    border: 1px solid #e9edf5;
    border-radius: 21px;
    box-shadow: 0 8px 25px rgba(15,23,42,.045);
}

.profile-card {
    overflow: hidden;
}

.profile-card-cover {
    height: 115px;
    background: linear-gradient(120deg, #818cf8, #a78bfa, #c084fc);
}

.profile-card-body {
    padding: 0 25px 27px;
    text-align: center;
}

.profile-avatar {
    width: 108px;
    height: 108px;
    margin: -54px auto 15px;
    position: relative;
    display: grid;
    place-items: center;
    overflow: hidden;
    border-radius: 28px;
    border: 6px solid #fff;
    background: linear-gradient(135deg, #4f46e5, #9333ea);
    color: #fff;
    font-size: 42px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(79,70,229,.2);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-name {
    font-size: 20px;
    font-weight: 850;
    color: #172554;
    margin: 0 0 6px;
    overflow-wrap: anywhere;
}

.profile-username {
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 15px;
}

.profile-role {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 15px;
    border-radius: 30px;
    background: #ede9fe;
    color: #6d28d9;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
}

/* FOTO PROFIL */

.profile-photo-action {
    margin-top: 17px;
}

.profile-photo-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 10px;
    color: #6d28d9;
    background: #f3e8ff;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.profile-photo-label:hover {
    color: #fff;
    background: linear-gradient(120deg, #4f46e5, #9333ea);
    transform: translateY(-2px);
}

.profile-photo-hint {
    color: #94a3b8;
    font-size: 10px;
    margin-top: 8px;
}

.profile-divider {
    height: 1px;
    background: #edf0f5;
    margin: 23px 0;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 13px;
    text-align: left;
    margin-bottom: 19px;
}

.profile-info:last-child {
    margin-bottom: 0;
}

.profile-info-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 13px;
    font-size: 17px;
}

.profile-info-icon.purple {
    background: #ede9fe;
    color: #7c3aed;
}

.profile-info-icon.blue {
    background: #dbeafe;
    color: #2563eb;
}

.profile-info-icon.green {
    background: #dcfce7;
    color: #16a34a;
}

.profile-info-label {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 4px;
}

.profile-info-value {
    display: block;
    color: #334155;
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

/* FORM */

.profile-form-card {
    padding: 28px;
}

.profile-form-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 27px;
    padding-bottom: 21px;
    border-bottom: 1px solid #edf0f5;
}

.profile-form-heading-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: linear-gradient(135deg, #ede9fe, #dbeafe);
    color: #6d28d9;
    font-size: 20px;
}

.profile-form-heading h2 {
    margin: 0 0 5px;
    color: #172554;
    font-size: 19px;
    font-weight: 850;
}

.profile-form-heading p {
    margin: 0;
    color: #94a3b8;
    font-size: 12px;
}

.profile-section-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #475569;
    font-size: 13px;
    font-weight: 850;
    margin: 24px 0 17px;
}

.profile-section-title i {
    color: #7c3aed;
}

.profile-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.profile-field {
    margin-bottom: 3px;
}

.profile-field.full {
    grid-column: 1 / -1;
}

.profile-field label {
    display: block;
    margin-bottom: 8px;
    color: #475569;
    font-size: 12px;
    font-weight: 800;
}

.profile-field label i {
    color: #8b5cf6;
    margin-right: 5px;
}

.profile-input-wrap {
    position: relative;
}

.profile-input-wrap > i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #a78bfa;
    font-size: 14px;
}

.profile-input {
    width: 100%;
    height: 47px;
    padding: 0 15px 0 42px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #f8fafc;
    outline: none;
    color: #334155;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
    box-sizing: border-box;
}

.profile-input:focus {
    border-color: #8b5cf6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(139,92,246,.1);
}

.profile-input::placeholder {
    color: #b6c0d0;
    font-weight: 400;
}

.profile-password-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px 16px;
    border-radius: 12px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
    font-size: 11px;
    line-height: 1.6;
    margin-top: 19px;
}

.profile-password-note i {
    margin-top: 2px;
    font-size: 15px;
}

.profile-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 11px;
    margin-top: 27px;
    padding-top: 22px;
    border-top: 1px solid #edf0f5;
}

.profile-btn {
    min-height: 44px;
    padding: 0 20px;
    border: 0;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.profile-btn-save {
    color: #fff;
    background: linear-gradient(120deg, #4f46e5, #9333ea);
    box-shadow: 0 6px 15px rgba(109,40,217,.2);
}

.profile-btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 20px rgba(109,40,217,.3);
}

.profile-btn-reset {
    color: #64748b;
    background: #f1f5f9;
}

.profile-btn-reset:hover {
    background: #e2e8f0;
}

/* NOTICE */

.profile-notice {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 17px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 700;
}

.profile-notice.success {
    color: #15803d;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.profile-notice.error {
    color: #b91c1c;
    background: #fee2e2;
    border: 1px solid #fecaca;
}

/* RESPONSIVE */

@media (max-width: 1000px) {
    .profile-layout {
        grid-template-columns: 280px minmax(0, 1fr);
    }

    .profile-form-card {
        padding: 22px;
    }
}

@media (max-width: 760px) {
    .profile-hero {
        padding: 27px 23px;
    }

    .profile-hero h1 {
        font-size: 24px;
    }

    .profile-hero-icon {
        width: 65px;
        height: 65px;
        font-size: 28px;
    }

    .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-card {
        max-width: none;
    }
}

@media (max-width: 520px) {
    .profile-hero {
        padding: 23px 19px;
    }

    .profile-hero-icon {
        display: none;
    }

    .profile-form-grid {
        grid-template-columns: 1fr;
    }

    .profile-field.full {
        grid-column: auto;
    }

    .profile-form-card {
        padding: 19px;
    }

    .profile-form-actions {
        flex-direction: column-reverse;
    }

    .profile-btn {
        width: 100%;
    }
}
</style>

<div class="profile-page">

    <!-- HEADER -->
    <div class="profile-hero">
        <div class="profile-hero-content">
            <span class="profile-subtitle">
                <i class="fa-solid fa-user-circle"></i>
                PENGATURAN AKUN
            </span>

            <h1>Profil Saya</h1>

            <p>
                Kelola informasi pribadi dan keamanan akun OSIS SMART Anda.
            </p>
        </div>

        <div class="profile-hero-icon">
            <i class="fa-solid fa-id-card"></i>
        </div>
    </div>

    <!-- NOTIFICATION -->
    <?php if ($notice): ?>
        <div class="profile-notice <?= h($notice['type'] ?? 'success') ?>">
            <i class="fa-solid fa-circle-info"></i>
            <?= h($notice['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="profile-layout">

        <!-- KARTU IDENTITAS -->
        <div class="profile-card">

            <div class="profile-card-cover"></div>

            <div class="profile-card-body">

                <div class="profile-avatar" id="profileAvatar">

                    <?php if ($foto): ?>
                        <img
                            id="previewFoto"
                            src="<?= h($foto) ?>"
                            alt="Foto Profil"
                            onerror="this.style.display='none';document.getElementById('inisialFoto').style.display='block';"
                        >

                        <span id="inisialFoto" style="display:none;">
                            <?= h($inisial) ?>
                        </span>
                    <?php else: ?>
                        <img
                            id="previewFoto"
                            src=""
                            alt="Preview Foto"
                            style="display:none;"
                        >

                        <span id="inisialFoto">
                            <?= h($inisial) ?>
                        </span>
                    <?php endif; ?>

                </div>

                <h2 class="profile-name">
                    <?= h($nama) ?>
                </h2>

                <div class="profile-username">
                    @<?= h($username) ?>
                </div>

                <span class="profile-role">
                    <i class="fa-solid fa-shield-halved"></i>
                    <?= h($roleLabel[$role] ?? ucfirst($role)) ?>
                </span>

                <div class="profile-photo-action">
                    <label for="inputFoto" class="profile-photo-label">
                        <i class="fa-solid fa-camera"></i>
                        Pilih / Ganti Foto
                    </label>

                    <div class="profile-photo-hint">
                        JPG, PNG, WEBP · Maksimal 2 MB
                    </div>
                </div>

                <div class="profile-divider"></div>

                <div class="profile-info">
                    <div class="profile-info-icon purple">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <span class="profile-info-label">Nama Lengkap</span>
                        <span class="profile-info-value">
                            <?= h($nama ?: '-') ?>
                        </span>
                    </div>
                </div>

                <div class="profile-info">
                    <div class="profile-info-icon blue">
                        <i class="fa-solid fa-at"></i>
                    </div>

                    <div>
                        <span class="profile-info-label">Username</span>
                        <span class="profile-info-value">
                            <?= h($username ?: '-') ?>
                        </span>
                    </div>
                </div>

                <div class="profile-info">
                    <div class="profile-info-icon green">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div>
                        <span class="profile-info-label">Nomor HP</span>
                        <span class="profile-info-value">
                            <?= h($nohp ?: 'Belum diisi') ?>
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <!-- FORM EDIT PROFIL -->
        <div class="profile-form-card">

            <div class="profile-form-heading">
                <div class="profile-form-heading-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </div>

                <div>
                    <h2>Edit Informasi Profil</h2>
                    <p>Perbarui informasi akun Anda di bawah ini.</p>
                </div>
            </div>

            <form
                id="formProfil"
                action="<?= linkTo('profil') ?>&action=update"
                method="POST"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="_token"
                    value="<?= h(Auth::token()) ?>"
                >

                <!-- INPUT FOTO -->
                <input
                    type="file"
                    name="foto"
                    id="inputFoto"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >

                <div class="profile-section-title">
                    <i class="fa-solid fa-address-card"></i>
                    INFORMASI PRIBADI
                </div>

                <div class="profile-form-grid">

                    <div class="profile-field">
                        <label>
                            <i class="fa-solid fa-user"></i>
                            Nama Lengkap
                        </label>

                        <div class="profile-input-wrap">
                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="namauser"
                                class="profile-input"
                                placeholder="Masukkan nama lengkap"
                                value="<?= h($nama) ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="profile-field">
                        <label>
                            <i class="fa-solid fa-at"></i>
                            Username
                        </label>

                        <div class="profile-input-wrap">
                            <i class="fa-solid fa-at"></i>

                            <input
                                type="text"
                                name="username"
                                class="profile-input"
                                placeholder="Masukkan username"
                                value="<?= h($username) ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="profile-field full">
                        <label>
                            <i class="fa-solid fa-phone"></i>
                            Nomor Handphone
                        </label>

                        <div class="profile-input-wrap">
                            <i class="fa-solid fa-mobile-screen-button"></i>

                            <input
                                type="tel"
                                name="nohp"
                                class="profile-input"
                                placeholder="Masukkan nomor handphone"
                                value="<?= h($nohp) ?>"
                            >
                        </div>
                    </div>

                </div>

                <div class="profile-section-title">
                    <i class="fa-solid fa-lock"></i>
                    KEAMANAN AKUN
                </div>

                <div class="profile-form-grid">

                    <div class="profile-field">
                        <label>
                            <i class="fa-solid fa-key"></i>
                            Password Baru
                        </label>

                        <div class="profile-input-wrap">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                name="password"
                                class="profile-input"
                                placeholder="Kosongkan jika tidak diubah"
                                minlength="8"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                    <div class="profile-field">
                        <label>
                            <i class="fa-solid fa-shield"></i>
                            Konfirmasi Password
                        </label>

                        <div class="profile-input-wrap">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                name="konfirmasi_password"
                                class="profile-input"
                                placeholder="Ulangi password baru"
                                minlength="8"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                </div>

                <div class="profile-password-note">
                    <i class="fa-solid fa-circle-info"></i>

                    <span>
                        Password baru minimal 8 karakter.
                        Jika tidak ingin mengganti password, biarkan kedua
                        kolom password tetap kosong.
                    </span>
                </div>

                <div class="profile-form-actions">

                    <button
                        type="reset"
                        class="profile-btn profile-btn-reset"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </button>

                    <button
                        type="submit"
                        class="profile-btn profile-btn-save"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('inputFoto');
    const previewFoto = document.getElementById('previewFoto');
    const inisialFoto = document.getElementById('inisialFoto');
    const formProfil = document.getElementById('formProfil');

    if (!inputFoto || !previewFoto) {
        return;
    }

    // PREVIEW FOTO
    inputFoto.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        // Validasi ukuran maksimal 2 MB.
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB!');
            this.value = '';
            return;
        }

        // Validasi format gambar.
        const formatDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!formatDiizinkan.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP!');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewFoto.src = event.target.result;
            previewFoto.style.display = 'block';

            if (inisialFoto) {
                inisialFoto.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });

    // CEGAH FORM JIKA FILE TIDAK VALID
    formProfil.addEventListener('submit', function (event) {

        const file = inputFoto.files[0];

        if (!file) {
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            event.preventDefault();
            alert('Ukuran foto maksimal 2 MB!');
            return;
        }

        const formatDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!formatDiizinkan.includes(file.type)) {
            event.preventDefault();
            alert('Format foto harus JPG, PNG, atau WEBP!');
        }
    });

});
</script>
